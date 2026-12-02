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
        return view('admin.galleries.index', ['galleries' => Gallery::ordered()->paginate(24)]);
    }

    public function create(): View
    {
        return $this->form(new Gallery(['is_published' => true]));
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $this->save($request, new Gallery);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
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
        $this->images->delete($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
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
        $data = $request->safe()->except('image');
        // Image is required on create; on update it is optional and cannot be removed.
        $data['image'] = $request->hasFile('image')
            ? $this->images->replace($gallery->image, $request->file('image'), 'galleries')
            : $gallery->image;

        $gallery->fill($data)->save();
    }
}
