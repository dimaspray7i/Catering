<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\Package;
use App\Models\Promotion;
use App\Models\Testimonial;
use App\Services\SettingService;
use App\Support\WhatsApp;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(SettingService $settings, WhatsApp $whatsApp): View
    {
        $stats = [
            ['label' => 'Paket Catering', 'total' => Package::count(), 'sub' => Package::published()->count().' dipublikasi', 'route' => 'admin.packages.index'],
            ['label' => 'Menu Makanan', 'total' => Menu::count(), 'sub' => Menu::where('is_available', true)->count().' tersedia', 'route' => 'admin.menus.index'],
            ['label' => 'Kategori', 'total' => Category::count(), 'sub' => Category::active()->count().' aktif', 'route' => 'admin.categories.index'],
            ['label' => 'Galeri', 'total' => Gallery::count(), 'sub' => Gallery::published()->count().' dipublikasi', 'route' => 'admin.galleries.index'],
            ['label' => 'Sertifikat', 'total' => Certificate::count(), 'sub' => Certificate::published()->count().' dipublikasi', 'route' => 'admin.certificates.index'],
            ['label' => 'Testimoni', 'total' => Testimonial::count(), 'sub' => Testimonial::published()->count().' dipublikasi', 'route' => 'admin.testimonials.index'],
            ['label' => 'Promo', 'total' => Promotion::count(), 'sub' => Promotion::running()->count().' sedang berjalan', 'route' => 'admin.promotions.index'],
            ['label' => 'FAQ', 'total' => Faq::count(), 'sub' => Faq::published()->count().' dipublikasi', 'route' => 'admin.faqs.index'],
        ];

        // Checklist of business data that still needs to be filled in by the owner.
        $checklist = [
            ['done' => $whatsApp->isConfigured(), 'label' => 'Nomor WhatsApp pemesanan', 'route' => route('admin.settings.edit', 'contact')],
            ['done' => filled($settings->get('logo')), 'label' => 'Logo brand', 'route' => route('admin.settings.edit', 'brand')],
            ['done' => filled($settings->get('hero_image')), 'label' => 'Foto utama beranda', 'route' => route('admin.settings.edit', 'home')],
            ['done' => Package::published()->exists(), 'label' => 'Paket catering dipublikasi', 'route' => route('admin.packages.index')],
            ['done' => Menu::where('is_published', true)->exists(), 'label' => 'Menu makanan dipublikasi', 'route' => route('admin.menus.index')],
            ['done' => filled($settings->get('address')), 'label' => 'Alamat bisnis', 'route' => route('admin.settings.edit', 'contact')],
            ['done' => filled($settings->get('instagram_url')), 'label' => 'Link Instagram', 'route' => route('admin.settings.edit', 'contact')],
            ['done' => filled($settings->get('about_history')), 'label' => 'Sejarah & profil perusahaan', 'route' => route('admin.settings.edit', 'about')],
            ['done' => filled($settings->get('vision')), 'label' => 'Visi & misi', 'route' => route('admin.settings.edit', 'about')],
            ['done' => Gallery::published()->exists(), 'label' => 'Foto galeri dipublikasi', 'route' => route('admin.galleries.index')],
            ['done' => Faq::published()->exists(), 'label' => 'FAQ pemesanan & pengiriman', 'route' => route('admin.faqs.index')],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'checklist' => $checklist,
            'latestMenus' => Menu::with('category')->latest()->take(5)->get(),
        ]);
    }
}
