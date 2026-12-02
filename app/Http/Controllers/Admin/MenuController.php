<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Menus', ['menus' => Menu::orderBy('key')->get()->map(fn (Menu $m) => [
            'id' => $m->id, 'key' => $m->key, 'label' => $m->label, 'items' => $this->editableTree($m),
        ])]);
    }

    public function update(Request $request, Menu $menu, AuditLogger $audit): RedirectResponse
    {
        $request->validate([
            'items' => ['present', 'array', 'max:40'],
            'items.*.label' => ['required', 'string', 'max:120'],
            'items.*.url' => ['required', 'string', 'max:500', 'regex:#^(/(?!/)|https?://|\#$)#'],
            'items.*.children' => ['array', 'max:40'],
            'items.*.children.*.label' => ['required', 'string', 'max:120'],
            'items.*.children.*.url' => ['required', 'string', 'max:500', 'regex:#^(/(?!/)|https?://|\#$)#'],
            'items.*.children.*.children' => ['array', 'max:40'],
            'items.*.children.*.children.*.label' => ['required', 'string', 'max:120'],
            'items.*.children.*.children.*.url' => ['required', 'string', 'max:500', 'regex:#^(/(?!/)|https?://)#'],
        ]);
        $old = $menu->tree();
        DB::transaction(function () use ($menu, $request) {
            $menu->items()->delete();
            $save = function (array $items, ?int $parent) use (&$save, $menu) {
                foreach (array_values($items) as $pos => $i) {
                    $row = $menu->items()->create(['parent_id' => $parent, 'label' => $i['label'], 'url' => $i['url'], 'new_tab' => (bool) ($i['newTab'] ?? false), 'position' => $pos, 'is_visible' => (bool) ($i['visible'] ?? true)]);
                    $save($i['children'] ?? [], $row->id);
                }
            };
            $save($request->input('items'), null);
        });
        Cache::forget('menu:'.$menu->key);
        $audit->log('menus.updated', $menu, ['items' => $old], ['items' => $menu->tree()]);

        return back()->with('success', 'Menu saved.');
    }

    private function editableTree(Menu $menu): array
    {
        $items = $menu->items()->get();
        $build = function (?int $p) use (&$build, $items): array {
            return $items->where('parent_id', $p)->values()->map(fn ($i) => [
                'label' => $i->label, 'url' => $i->url, 'newTab' => $i->new_tab, 'visible' => $i->is_visible, 'children' => $build($i->id),
            ])->all();
        };

        return $build(null);
    }
}
