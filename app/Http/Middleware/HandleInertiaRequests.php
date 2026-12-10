<?php

namespace App\Http\Middleware;

use App\Cms\ResourceRegistry;
use App\Models\Menu;
use App\Support\ComplianceDisplay;
use App\Support\Emblem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        $isAdmin = $request->is(config('hri.admin_prefix'), config('hri.admin_prefix').'/*');
        $user = $request->user();

        return [
            ...parent::share($request),
            'flash' => fn () => ['success' => $request->session()->get('success'), 'error' => $request->session()->get('error'), 'status' => $request->session()->get('status')],
            'site' => [
                'name' => 'Harish-Chandra Research Institute',
                'locale' => str_contains('/'.$request->path().'/', '/hi/') ? 'hi' : 'en',
                'contact' => config('hri.contact'),
                'emblem' => fn () => ($e = Emblem::current()) ? ['url' => $e['url'], 'alt' => $e['alt'], 'width' => $e['width'], 'height' => $e['height']] : null,
            ],
            'menus' => $isAdmin ? null : fn () => Cache::remember('menus:public', 600, fn () => Menu::whereIn('key', ['primary', 'primary_hi', 'footer', 'quick'])->get()
                ->mapWithKeys(fn (Menu $m) => [$m->key => $m->tree()])->all()),
            // Footer "Standards & Compliance" statement, driven entirely by published register entries.
            'compliance' => $isAdmin ? null : fn () => ComplianceDisplay::footer(),
            'admin' => $isAdmin && $user ? [
                'prefix' => '/'.config('hri.admin_prefix'),
                'user' => ['name' => $user->name, 'email' => $user->email, 'roles' => $user->getRoleNames()],
                'nav' => $this->adminNav($user),
            ] : null,
        ];
    }

    private function adminNav($user): array
    {
        $p = '/'.config('hri.admin_prefix');
        $content = collect(ResourceRegistry::all())->filter(fn ($d) => $user->can(ResourceRegistry::permission($d, 'view')))
            ->map(fn ($d, $k) => ['label' => $d['label'], 'url' => "$p/content/$k"])->values()->all();

        return array_values(array_filter([
            ['label' => 'Dashboard', 'url' => $p],
            ...$content,
            $user->can('media.manage') ? ['label' => 'Media library', 'url' => "$p/media"] : null,
            $user->can('documents.manage') ? ['label' => 'Documents', 'url' => "$p/documents"] : null,
            $user->can('menus.manage') ? ['label' => 'Navigation menus', 'url' => "$p/menus"] : null,
            $user->can('branding.manage') ? ['label' => 'Official emblem', 'url' => "$p/branding"] : null,
            $user->can('compliance.view') ? ['label' => 'Compliance & certifications', 'url' => "$p/compliance"] : null,
            $user->can('users.manage') ? ['label' => 'Users & roles', 'url' => "$p/users"] : null,
            $user->can('security.manage') ? ['label' => 'Security centre', 'url' => "$p/security"] : null,
            $user->can('audit.view') ? ['label' => 'Audit log', 'url' => "$p/audit"] : null,
        ]));
    }
}
