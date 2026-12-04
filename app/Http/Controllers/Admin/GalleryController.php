<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(): View
    {
        $galleries = Gallery::ordered()->paginate(24);

        return view('admin.galleries.index', [
            'galleries' => $galleries,
            // Menus that reuse a gallery photo (one query for the whole page).
            'usedBy' => \App\Models\Menu::whereIn('image', $galleries->pluck('image'))->orderBy('name')->get(['name', 'image'])->groupBy('image'),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Gallery(['is_published' => true]));
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $files = $request->file('images') ?: [];
        if (! $files) {
            $this->save($request, new Gallery);

            return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
        }

        // Several photos: one gallery item per file, sharing the title (numbered), category and settings.
        $data = $request->safe()->except(['image', 'images']);
        $order = (int) ($data['sort_order'] ?? 0);
        foreach (array_values($files) as $i => $file) {
            Gallery::create([
                ...$data,
                'title' => count($files) > 1 ? mb_substr($data['title'], 0, 140).' '.($i + 1) : $data['title'],
                'sort_order' => $order + $i,
                'image' => $this->images->replace(null, $file, 'galleries'),
            ]);
        }

        return redirect()->route('admin.galleries.index')->with('success', count($files).' foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return $this->form($gallery);
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $this->save($request, $gallery);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $shared = $this->images->references($gallery->image) > 1;
        $this->images->delete($gallery->image);
        $gallery->delete();

        return back()->with('success', $shared
            ? 'Foto dihapus dari galeri. File fotonya tetap disimpan karena masih dipakai di menu atau bagian lain website.'
            : 'Foto galeri berhasil dihapus.');
    }

    private function form(Gallery $gallery): View
    {
        return view('admin.galleries.form', [
            'gallery' => $gallery,
            'categoryOptions' => Gallery::whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    private function save(GalleryRequest $request, Gallery $gallery): void
    {
        $data = $request->safe()->except(['image', 'images']);
        // Image is required on create; on update it is optional and cannot be removed.
        $data['image'] = $request->hasFile('image')
            ? $this->images->replace($gallery->image, $request->file('image'), 'galleries')
            : $gallery->image;

        $gallery->fill($data)->save();
    }
}
