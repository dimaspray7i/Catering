<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

/*
| Public website
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/paket-catering', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket-catering/{package}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/paket-catering/{package}/pesan', [PackageController::class, 'order'])->name('packages.order');
Route::get('/menu', [MenuController::class, 'index'])->name('menus.index');
Route::get('/menu/kategori/{category}', [MenuController::class, 'category'])->name('menus.category');
Route::get('/menu/{menu}', [MenuController::class, 'show'])->name('menus.show');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

/*
| Admin panel
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('packages', Admin\PackageController::class)->except('show');
        Route::resource('menus', Admin\MenuController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('galleries', Admin\GalleryController::class)->except('show');
        Route::resource('certificates', Admin\CertificateController::class)->except('show');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
        Route::resource('promotions', Admin\PromotionController::class)->except('show');
        Route::resource('faqs', Admin\FaqController::class)->except('show');
        Route::resource('ongkir', Admin\DeliveryPolicyController::class)->except('show')->names('delivery-policies')->parameters(['ongkir' => 'deliveryPolicy']);

        Route::get('konten/{group?}', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('konten/{group}', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('akun', [Admin\AccountController::class, 'edit'])->name('account.edit');
        Route::put('akun', [Admin\AccountController::class, 'update'])->name('account.update');
    });
});
