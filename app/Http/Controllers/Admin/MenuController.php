<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Menu;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        return view('admin.menus.index', [
            'menus' => Menu::with('category')
                ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
                ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))
                ->ordered()
                ->paginate(20)
                ->withQueryString(),
            'categories' => Category::ordered()->get(),
            'search' => $search,
            'incomplete' => Menu::whereNotNull('admin_note')->where('admin_note', '!=', '')->count(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Menu(['is_available' => true, 'is_published' => true]));
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $this->save($request, new Menu);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return $this->form($menu);
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $this->save($request, $menu);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    private function form(Menu $menu): View
    {
        return view('admin.menus.form', [
            'menu' => $menu,
            'categories' => Category::ordered()->get(),
        ]);
    }

    private function save(MenuRequest $request, Menu $menu): void
    {
        $data = $request->safe()->except(['image', 'library_image']);
        // A photo picked from the gallery is shared with it, not copied.
        $data['image'] = $this->images->fromRequestOrLibrary($request, 'image', $menu->image, 'menus', 1400, 'library_image');

        $menu->fill($data)->save();
    }
}
