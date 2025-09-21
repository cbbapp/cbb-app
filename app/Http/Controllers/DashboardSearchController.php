<?php

namespace App\Http\Controllers;

use App\Services\DashboardSearch;
use Illuminate\Http\Request;

class DashboardSearchController extends Controller
{
    public function __construct(private readonly DashboardSearch $search)
    {
    }

    public function __invoke(Request $request)
    {
        $term = trim((string) $request->query('q', ''));

        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $results = $this->search->run($request->user(), $term);

        return response()->json($results->toArray());
    }
}