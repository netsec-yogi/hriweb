<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\SearchService;
use App\Support\Seo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    public function __invoke(Request $request, SearchService $search): Response
    {
        $q = (string) $request->query('q', '');
        $type = array_key_exists((string) $request->query('type'), SearchService::TYPES) ? $request->query('type') : null;

        return Inertia::render('Site/Search', [
            'q' => $q, 'type' => $type, 'types' => SearchService::TYPES,
            'results' => $search->search($q, $type),
            'seo' => Seo::make($q ? "Search: $q" : 'Search', null, '/search', [], [['label' => 'Home', 'url' => '/'], ['label' => 'Search']], noindex: true),
        ]);
    }
}
