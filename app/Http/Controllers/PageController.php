<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Faq;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'certificates' => Certificate::published()->ordered()->get(),
            'galleries' => Gallery::published()->ordered()->take(8)->get(),
            'galleryTotal' => Gallery::published()->count(),
        ]);
    }

    public function gallery(Request $request): View
    {
        $categories = Gallery::published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        $active = $categories->contains($request->query('kategori')) ? $request->query('kategori') : null;

        return view('pages.gallery', [
            'categories' => $categories,
            'activeCategory' => $active,
            'galleries' => Gallery::published()->when($active, fn ($q) => $q->where('category', $active))
                ->ordered()->paginate(24)->withQueryString(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['faqs' => Faq::published()->ordered()->get()]);
    }
}
