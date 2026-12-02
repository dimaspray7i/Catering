<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        return $this->catalog($request);
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        return $this->catalog($request, $category);
    }

    public function show(Menu $menu): View
    {
        $menu->load('category');
        abort_unless($menu->is_published && $menu->category?->is_active, 404);

        return view('pages.menus.show', [
            'menu' => $menu,
            'relatedMenus' => Menu::visible()->with('category')
                ->where('category_id', $menu->category_id)
                ->whereKeyNot($menu->id)
                ->ordered()->take(4)->get(),
        ]);
    }

    private function catalog(Request $request, ?Category $category = null): View
    {
        $search = trim((string) $request->query('q', ''));

        $menus = Menu::visible()->with('category')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%')
                    ->orWhere('short_description', 'like', '%'.addcslashes($search, '%_\\').'%');
            }))
            ->orderByDesc('is_available')
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('pages.menus.index', [
            'menus' => $menus,
            'categories' => Category::active()->ordered()->get(),
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }
}
