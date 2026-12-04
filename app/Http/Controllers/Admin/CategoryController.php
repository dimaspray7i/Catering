<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('menus')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['is_active' => true, 'sort_order' => Category::max('sort_order') + 1])]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $this->save($request, new Category);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $this->save($request, $category);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->menus()->exists()) {
            return back()->with('error', 'Kategori masih memiliki menu. Pindahkan atau hapus menu di kategori ini terlebih dahulu.');
        }

        // Menus deleted earlier are only soft-deleted; remove them permanently so the foreign key allows deletion.
        $category->menus()->onlyTrashed()->get()->each(function ($menu) {
            $this->images->delete($menu->image);
            $menu->forceDelete();
        });

        $this->images->delete($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function save(CategoryRequest $request, Category $category): void
    {
        $data = $request->safe()->except(['image', 'library_image']);
        $data['image'] = $this->images->fromRequestOrLibrary($request, 'image', $category->image, 'categories', 1200, 'library_image');

        $category->fill($data)->save();
    }
}
