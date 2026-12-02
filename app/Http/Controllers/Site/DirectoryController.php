<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Support\Seo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Telephone directory (legacy /tele-directory/): office numbers only, never residential numbers. */
class DirectoryController extends Controller
{
    public function index(Request $request): Response
    {
        $q = trim((string) $request->query('q'));
        $people = Person::public()->whereNotNull('phone_office')
            ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('first_name', 'like', '%'.addcslashes($q, '%_').'%')->orWhere('last_name', 'like', '%'.addcslashes($q, '%_').'%')))
            ->orderBy('first_name')->limit(1000)->get(['slug', 'first_name', 'middle_name', 'last_name', 'phone_office', 'phone_office2', 'room_no'])
            ->map(fn ($p) => ['name' => $p->full_name, 'phone' => $p->phone_office, 'phone2' => $p->phone_office2, 'room' => $p->room_no]);

        return Inertia::render('Site/Directory', ['people' => $people, 'q' => $q,
            'seo' => Seo::make('Telephone Directory', 'Office telephone numbers at HRI.', '/tele-directory/', [], [['label' => 'Home', 'url' => '/'], ['label' => 'Telephone Directory']])]);
    }
}
