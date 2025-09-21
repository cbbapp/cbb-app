<?php

namespace App\Services;

use App\Models\Atleta;
use App\Models\Clube;
use App\Models\Federacao;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;

class DashboardSearch
{
    private const TYPE_LABELS = [
        'athlete' => 'Atleta',
        'club' => 'Clube',
        'federation' => 'Federacao',
    ];


    public function run(?Authenticatable $user, string $term): Collection
    {
        $term = trim($term);
        $digits = preg_replace('/\D+/', '', $term);

        $results = collect();
        $results = $results->merge($this->searchAtletas($user, $term, $digits));
        $results = $results->merge($this->searchClubes($user, $term, $digits));
        $results = $results->merge($this->searchFederacoes($user, $term, $digits));

        return $results->take(20)->values();
    }

    private function searchAtletas(?Authenticatable $user, string $term, string $digits): Collection
    {
        $query = Atleta::query()->with(['clube:id,nome,federacao_id', 'clube.federacao:id,nome,sigla']);

        if ($user?->hasRole('federacao')) {
            if (! $user->federacao_id) {
                return collect();
            }

            $query->whereHas('clube', fn ($q) => $q->where('federacao_id', $user->federacao_id));
        } elseif ($user?->hasRole('clube')) {
            if (! $user->clube_id) {
                return collect();
            }

            $query->where('clube_id', $user->clube_id);
        }

        $query->where(function ($q) use ($term, $digits) {
            $q->where('nome', 'like', "%{$term}%");

            if ($digits !== '') {
                $q->orWhere('cpf', 'like', "%{$digits}%");
            }
        });

        $route = $user ? 'athlete.show' : 'public.athlete.show';

        return $query->orderBy('nome')->limit(10)->get()->map(function (Atleta $atleta) use ($route) {
            $clube = $atleta->clube;
            $federacao = optional($clube)->federacao;

            return [
                'type' => 'athlete',
                'type_label' => self::TYPE_LABELS['athlete'],
                'id' => $atleta->id,
                'label' => $this->utf8($atleta->nome),
                'sublabel' => $this->makeSublabel([
                    optional($clube)->nome,
                    $federacao?->sigla ?? $federacao?->nome,
                    $this->statusLabel($atleta->situacao),
                ]),
                'url' => route($route, $atleta),
            ];
        });
    }

    private function searchClubes(?Authenticatable $user, string $term, string $digits): Collection
    {
        $query = Clube::query()->with('federacao:id,nome,sigla,cnpj');

        if ($user?->hasRole('federacao')) {
            if (! $user->federacao_id) {
                return collect();
            }

            $query->where('federacao_id', $user->federacao_id);
        } elseif ($user?->hasRole('clube')) {
            if (! $user->clube_id) {
                return collect();
            }

            $query->where('id', $user->clube_id);
        }

        $query->where(function ($q) use ($term, $digits) {
            $q->where('nome', 'like', "%{$term}%");

            if ($digits !== '') {
                $q->orWhere('cnpj', 'like', "%{$digits}%");
            }
        });

        $route = $user ? 'club.show' : 'public.club.show';

        return $query->orderBy('nome')->limit(10)->get()->map(function (Clube $clube) use ($route) {
            $federacao = $clube->federacao;

            return [
                'type' => 'club',
                'type_label' => self::TYPE_LABELS['club'],
                'id' => $clube->id,
                'label' => $this->utf8($clube->nome),
                'sublabel' => $this->makeSublabel([
                    $this->formatCnpj($clube->cnpj),
                    $federacao?->sigla ?? $federacao?->nome,
                    $this->statusLabel($clube->situacao),
                ]),
                'url' => route($route, $clube),
            ];
        });
    }

    private function searchFederacoes(?Authenticatable $user, string $term, string $digits): Collection
    {
        $route = $user ? 'federation.show' : 'public.federation.show';

        return Federacao::query()
            ->where(function ($q) use ($term, $digits) {
                $q->where('nome', 'like', "%{$term}%")
                  ->orWhere('sigla', 'like', "%{$term}%");

                if ($digits !== '') {
                    $q->orWhere('cnpj', 'like', "%{$digits}%");
                }
            })
            ->orderBy('nome')
            ->limit(10)
            ->get()
            ->map(function (Federacao $federacao) use ($route) {
                return [
                    'type' => 'federation',
                    'type_label' => self::TYPE_LABELS['federation'],
                    'id' => $federacao->id,
                    'label' => $this->utf8($federacao->nome),
                    'sublabel' => $this->makeSublabel([
                        $this->formatCnpj($federacao->cnpj),
                        $this->statusLabel($federacao->situacao),
                    ]),
                    'url' => route($route, $federacao),
                ];
            });
    }

    private function formatCnpj(?string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        if (strlen($digits) !== 14) {
            return $value ?: null;
        }

        return substr($digits, 0, 2) . '.'
            . substr($digits, 2, 3) . '.'
            . substr($digits, 5, 3) . '/'
            . substr($digits, 8, 4) . '-'
            . substr($digits, 12, 2);
    }

    private function statusLabel(?string $value): string
    {
        return match ($value) {
            'irregular' => 'Situacao: Irregular',
            'apta' => 'Situacao: Apta',
            default => 'Situacao: Apto',
        };
    }

    private function makeSublabel(array $parts): ?string
    {
        $clean = [];

        foreach ($parts as $part) {
            $part = $this->utf8($part);

            if ($part !== null && $part !== '') {
                $clean[] = $part;
            }
        }

        return empty($clean) ? null : implode(' - ', $clean);
    }

    private function utf8(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $encoding = mb_detect_encoding($value, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true) ?: 'UTF-8';

        return mb_convert_encoding($value, 'UTF-8', $encoding);
    }
}
