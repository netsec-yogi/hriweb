<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Tender;
use App\Support\Seo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TenderController extends Controller
{
    public function index(Request $request): Response
    {
        $archive = $request->query('show') === 'archive';
        $tenders = Tender::live()->where('is_archived', $archive)->orderByDesc('submission_deadline')->paginate(25)->withQueryString()
            ->through(fn ($t) => ['id' => $t->id, 'ref' => $t->reference_no, 'category' => $t->category, 'description' => $t->description, 'file' => $t->file_path,
                'deadline' => $t->submission_deadline?->toIso8601String(), 'extended' => $t->extended_deadline?->toIso8601String(), 'opening' => $t->opening_at?->toIso8601String()]);

        return Inertia::render('Site/Tenders', ['tenders' => $tenders, 'archive' => $archive,
            'seo' => Seo::make('Tenders', 'Current and archived tenders of the Harish-Chandra Research Institute.', '/tenders/', [], [['label' => 'Home', 'url' => '/'], ['label' => 'Tenders']])]);
    }
}
