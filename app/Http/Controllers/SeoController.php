<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Package;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('packages.index'), 'priority' => '0.9'],
            ['loc' => route('menus.index'), 'priority' => '0.8'],
            ['loc' => route('about'), 'priority' => '0.6'],
            ['loc' => route('gallery'), 'priority' => '0.5'],
            ['loc' => route('contact'), 'priority' => '0.7'],
        ]);

        Package::published()->ordered()->get(['slug', 'updated_at'])->each(fn ($p) => $urls->push([
            'loc' => route('packages.show', $p), 'lastmod' => $p->updated_at, 'priority' => '0.9',
        ]));

        Category::active()->ordered()->get(['slug', 'updated_at'])->each(fn ($c) => $urls->push([
            'loc' => route('menus.category', $c), 'lastmod' => $c->updated_at, 'priority' => '0.7',
        ]));

        Menu::visible()->ordered()->get(['slug', 'updated_at'])->each(fn ($m) => $urls->push([
            'loc' => route('menus.show', $m), 'lastmod' => $m->updated_at, 'priority' => '0.6',
        ]));

        return response()->view('seo.sitemap', ['urls' => $urls], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /paket-catering/*/pesan', 'Allow: /', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
