<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\Package;
use App\Models\Promotion;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredMenus = Menu::visible()->with('category')->where('is_featured', true)->ordered()->take(6)->get();

        // Fall back to the latest menus until the admin marks some as featured.
        if ($featuredMenus->isEmpty()) {
            $featuredMenus = Menu::visible()->with('category')->ordered()->take(6)->get();
        }

        $galleries = Gallery::published()->where('is_featured', true)->ordered()->take(7)->get();
        if ($galleries->isEmpty()) {
            $galleries = Gallery::published()->ordered()->take(7)->get();
        }

        return view('pages.home', [
            'packages' => Package::published()->with('items')->ordered()->get(),
            'categories' => Category::active()->select('categories.*')->withCover()->withCount(['menus' => fn ($q) => $q->where('is_published', true)])->ordered()->get(),
            'featuredMenus' => $featuredMenus,
            'testimonials' => Testimonial::published()->ordered()->take(9)->get(),
            'featuredGalleries' => $galleries,
            'promotions' => Promotion::running()->ordered()->take(3)->get(),
            'faqs' => Faq::published()->ordered()->get(),
        ]);
    }
}
