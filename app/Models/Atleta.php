<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Atleta extends Model
{
    protected $table = 'atletas';

    public const CATEGORIAS = ['masculino', 'feminino'];

    protected $fillable = [
        'nome',
        'cpf',
        'data_nascimento',
        'clube_id',
        'categoria',
        'situacao',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'categoria'       => 'string',
    ];

    // evita expor CPF e data de nascimento em serializacoes padrao
    protected $hidden = ['cpf', 'data_nascimento'];

    /**
     * Mutator: salva CPF apenas com digitos
     */
    protected function cpf(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ? preg_replace('/\\D+/', '', $value) : null
        );
    }

    /**
     * Accessor: idade calculada em anos
     */
    protected function idade(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->data_nascimento) {
                    return null;
                }

                return Carbon::parse($this->data_nascimento)->age;
            }
        );
    }

    /**
     * Relacionamento com Clube
     */
    public function clube()
    {
        return $this->belongsTo(Clube::class);
    }

    /**
     * Historico de transferencias do atleta
     */
    public function transferencias()
    {
        return $this->hasMany(Transferencia::class, 'atleta_id')->latest();
    }
}
