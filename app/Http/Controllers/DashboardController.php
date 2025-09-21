<?php

namespace App\Http\Controllers;

use App\Services\DashboardSearch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardSearch $search)
    {
    }

    public function __invoke(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $results = collect();

        if (mb_strlen($term) >= 2) {
            $results = $this->search->run($request->user(), $term);
        }

        return view('dashboard', [
            'searchTerm' => $term,
            'searchResults' => $results,
        ]);
    }
}