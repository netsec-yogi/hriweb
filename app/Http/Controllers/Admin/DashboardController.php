<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $pending = collect([Models\Page::class => 'pages', Models\NewsItem::class => 'news', Models\Talk::class => 'talks', Models\Meeting::class => 'meetings', Models\Tender::class => 'tenders'])
            ->flatMap(fn ($key, $cls) => $cls::whereIn('status', ['submitted', 'under_review', 'approved'])->latest('updated_at')->limit(10)->get()
                ->map(fn ($m) => ['resource' => $key, 'id' => $m->id, 'title' => $m->title ?? $m->name ?? $m->reference_no, 'status' => $m->status->label(), 'updated' => $m->updated_at->diffForHumans()]))
            ->sortByDesc('updated')->values()->take(15);

        return Inertia::render('Admin/Dashboard', [
            'counts' => [
                'Pages' => Models\Page::count(), 'People' => Models\Person::count(), 'Publications' => Models\Publication::count(),
                'Talks' => Models\Talk::count(), 'News' => Models\NewsItem::count(), 'Documents' => Models\Document::count(),
            ],
            'pending' => $pending,
            'mine' => Models\Page::where('owner_id', $request->user()->id)->where('status', 'draft')->latest('updated_at')->limit(8)->get(['id', 'title', 'path']),
            'security' => $request->user()->can('security.manage') ? [
                'failed24h' => Models\LoginEvent::whereIn('outcome', ['failed', '2fa_failed'])->where('created_at', '>', now()->subDay())->count(),
                'denied24h' => Models\LoginEvent::where('outcome', 'ip_denied')->where('created_at', '>', now()->subDay())->count(),
                'locked' => Models\User::where('locked_until', '>', now())->count(),
                'unscanned' => Models\Document::whereIn('scan_status', ['pending', 'skipped'])->count(),
                'openFindings' => Models\ComplianceRecord::whereIn('status', ['open', 'in_progress'])->count(),
            ] : null,
        ]);
    }
}
