<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\SettingService;
use App\Support\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::create(['name' => 'Admin', 'email' => 'admin@test.local', 'password' => 'secret123']);
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_public_pages_render_without_content(): void
    {
        foreach (['/', '/paket-catering', '/menu', '/tentang-kami', '/kontak', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_area_requires_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $user = User::create(['name' => 'User', 'email' => 'user@test.local', 'password' => 'secret123']);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->admin();
        $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'secret123'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk();
    }

    public function test_admin_can_manage_catalog_and_public_site_shows_it(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->admin());

        $this->post('/admin/categories', ['name' => 'Gain Muscle', 'is_active' => '1', 'image' => UploadedFile::fake()->image('cat.jpg', 1200, 900)])
            ->assertRedirect('/admin/categories');
        $category = Category::firstOrFail();
        $this->assertSame('gain-muscle', $category->slug);
        Storage::disk('uploads')->assertExists($category->image);
        $this->assertStringEndsWith('.webp', $category->image);

        $this->post('/admin/menus', [
            'category_id' => $category->id, 'name' => 'Chicken Rice Bowl', 'price' => 45000, 'protein' => 32.5,
            'ingredients' => 'Dada ayam, nasi merah', 'is_published' => '1', 'is_available' => '1', 'is_featured' => '1',
            'image' => UploadedFile::fake()->image('menu.png', 800, 800),
        ])->assertRedirect('/admin/menus');
        $menu = Menu::firstOrFail();

        $this->post('/admin/packages', [
            'name' => 'Paket A', 'price' => 45000, 'price_unit' => 'meal', 'duration' => '5 hari',
            'protein_options' => "Ayam
Sapi (1x per minggu)", 'vegetable_info' => 'Sayuran organik', 'carb_info' => 'Pilihan karbohidrat yang beragam',
            'fruit_info' => 'Buah', 'delivery_info' => 'Gratis ongkir di bawah 7 km',
            'items_text' => "Makan siang\nMakan malam", 'advantages' => 'Gratis ongkir', 'nutrition_info' => 'Sekitar 1500 kkal/hari',
            'menu_ids' => [$menu->id], 'is_published' => '1',
        ])->assertRedirect('/admin/packages');
        $this->post('/admin/packages', ['name' => 'Paket B', 'is_published' => '1'])->assertSessionHasNoErrors();

        $package = Package::where('slug', 'paket-a')->firstOrFail();
        $this->assertCount(2, $package->items);
        $this->assertTrue($package->menus->contains($menu));

        $this->put('/admin/konten/contact', ['whatsapp_number' => '0812-3456-7890', 'city' => 'Medan'])->assertRedirect();
        $this->assertSame('6281234567890', app(WhatsApp::class)->number());

        $this->get('/')->assertOk()->assertSee('Paket A')->assertSee('Chicken Rice Bowl')->assertSee('Konfirmasi pesanan')->assertSee('Gain Muscle')->assertSee('wa.me/6281234567890', false);
        $this->get('/paket-catering')->assertOk()->assertSee('Bandingkan paket secara lengkap')->assertSee('Rp45.000')->assertSee('Sekitar 1500 kkal/hari')
            ->assertSee('Pilihan Protein')->assertSee('Sapi (1x per minggu)')->assertSee('Sayuran organik')->assertSee('Gratis ongkir di bawah 7 km')
            ->assertSee('Informasi Pengiriman &amp; Gratis Ongkir', false)->assertSee('Rp8.000 per hari');
        // Package cards link straight to WhatsApp; the detail page uses the order form below.
        $this->get('/paket-catering')->assertSee(rawurlencode('Paket: Paket A'), false)->assertSee(rawurlencode('Harga: Rp45.000 / meal'), false);
        $this->get('/paket-catering/paket-a')->assertOk()->assertSee('Makan siang')
            ->assertSee(route('packages.order', 'paket-a'))->assertSee('Gratis ongkir sekota Medan');
        // The order form passes only admin-defined options to WhatsApp; shipping costs are never calculated.
        $location = $this->get('/paket-catering/paket-a/pesan?durasi=Monthly&meal=2+meal&jumlah=2&area=Medan+Johor')->assertRedirect()->headers->get('Location');
        foreach (['Paket: Paket A', 'Harga: Rp45.000 / meal', 'Durasi: Monthly', 'Jumlah meal: 2 meal', 'Jumlah pesanan: 2 paket', 'Area pengiriman saya: Medan Johor', 'gratis ongkir?', 'konsultasi'] as $part) {
            $this->assertStringContainsString(rawurlencode($part), $location);
        }
        $location = $this->get('/paket-catering/paket-a/pesan?durasi=Tahunan&jumlah=0')->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/6281234567890', $location);
        $this->assertStringNotContainsString('Durasi', $location);
        $this->assertStringNotContainsString('Jumlah', $location);
        // A package without a price must not send a price line to WhatsApp.
        $this->get('/paket-catering')->assertSee(rawurlencode("Paket: Paket B\n\nArea pengiriman saya: "), false);
        $this->get('/paket-catering/paket-b')->assertOk()->assertSee('"@type":"Product"', false)->assertDontSee('contextArgs', false);
        $this->get('/menu/chicken-rice-bowl')->assertOk()->assertSee('Dada ayam, nasi merah');
        $this->get('/admin')->assertOk()->assertSee('Chicken Rice Bowl');
        $this->get('/admin/packages')->assertOk()->assertSee('Paket A');
        $this->get('/admin/packages/paket-a/edit')->assertOk()->assertSee('Sekitar 1500 kkal/hari')->assertSee('Makan siang');
        $this->get('/admin/menus')->assertOk()->assertSee('Chicken Rice Bowl');
        $this->get('/admin/menus/chicken-rice-bowl/edit')->assertOk()->assertSee('Dada ayam, nasi merah');
        $this->get('/admin/categories/gain-muscle/edit')->assertOk();
        $this->get('/menu?q=chicken')->assertOk()->assertSee('Chicken Rice Bowl');
        $this->get('/menu?q=zzz')->assertOk()->assertSee('Menu tidak ditemukan');
        $this->get('/menu/kategori/gain-muscle')->assertOk()->assertSee('Chicken Rice Bowl');
        $this->get('/menu/chicken-rice-bowl')->assertOk()->assertSee('32,5 g');
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('packages.show', $package));

        // Unpublished content is hidden from the public site.
        $this->put("/admin/packages/{$package->slug}", ['name' => 'Paket A', 'is_published' => '0'])->assertRedirect();
        $this->get('/paket-catering/paket-a')->assertNotFound();

        // A deleted package releases its slug so a new package can reuse the same URL.
        $this->delete("/admin/packages/{$package->slug}")->assertSessionHas('success');
        $this->assertSoftDeleted($package);
        $this->post('/admin/packages', ['name' => 'Paket A', 'is_published' => '1'])->assertSessionHasNoErrors();
        $this->get('/paket-catering/paket-a')->assertOk();

        // Owner package data: updates existing packages by name, creates missing ones, deletes nothing.
        $existing = Package::where('name', 'Paket A')->firstOrFail();
        $this->artisan('app:update-packages')->assertSuccessful();
        $this->artisan('app:update-packages')->assertSuccessful();
        $this->assertSame(3, Package::count());
        $this->assertSame(45000, $existing->fresh()->price);
        $this->assertContains('Salmon', $existing->fresh()->proteinList());
        $this->assertSame(35000, Package::where('name', 'Paket B')->value('price'));
        $paketC = Package::where('name', 'Paket C')->firstOrFail();
        $this->assertSame([25000, 'meal', false], [$paketC->price, $paketC->price_unit, $paketC->is_highlighted]);
        $this->get('/paket-catering')->assertSee('Rp25.000')->assertSee('Sayuran non-organik dengan kualitas tetap dijaga')->assertDontSee('Paling Diminati');
        $this->get('/halaman-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');

        // Category with menus cannot be deleted; after the menu is deleted it can.
        $this->delete("/admin/categories/{$category->slug}")->assertSessionHas('error');
        $this->delete("/admin/menus/{$menu->slug}")->assertSessionHas('success');
        $this->assertSoftDeleted($menu);
        $this->delete("/admin/categories/{$category->slug}")->assertSessionHas('success');
        $this->assertModelMissing($category);
    }

    public function test_admin_can_manage_content_modules(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->admin());

        $this->post('/admin/galleries', ['title' => 'Dapur', 'is_published' => '1'])->assertSessionHasErrors('image');
        $this->post('/admin/galleries', ['title' => 'Dapur', 'is_published' => '1', 'is_featured' => '1', 'image' => UploadedFile::fake()->image('g.jpg')])->assertSessionHasNoErrors();
        $this->post('/admin/certificates', ['name' => 'Sertifikat Halal', 'issued_at' => '2025-03-10', 'is_published' => '1', 'image' => UploadedFile::fake()->image('c.jpg')])->assertSessionHasNoErrors();
        $this->post('/admin/certificates', ['name' => 'Draft Legal', 'is_published' => '0', 'image' => UploadedFile::fake()->image('d.jpg')])->assertSessionHasNoErrors();
        $this->assertSame(2025, Certificate::where('name', 'Sertifikat Halal')->value('year'));

        // Editing without a new photo keeps the existing file.
        $gallery = Gallery::firstOrFail();
        $this->put("/admin/galleries/{$gallery->id}", ['title' => 'Dapur Kami', 'is_published' => '1', 'is_featured' => '1'])->assertSessionHasNoErrors();
        $this->get("/admin/galleries/{$gallery->id}/edit")->assertOk()->assertSee('Dapur Kami');
        $this->get('/admin/galleries')->assertOk()->assertSee('Unggulan');
        $this->assertSame($gallery->image, $gallery->fresh()->image);
        Storage::disk('uploads')->assertExists($gallery->image);
        $this->get('/')->assertSee('Dapur Kami');

        $this->put('/admin/konten/home', ['hero_title' => 'Judul Uji', 'hero_cta_primary' => 'Pilih Paket Uji', 'services' => 'Layanan Uji'])->assertRedirect();
        $this->get('/')->assertSee('Judul <em>Uji</em>', false)->assertSee('Pilih Paket Uji')->assertSee('Layanan Uji');

        // Promo: only active promos inside their period are public.
        $this->post('/admin/promotions', ['title' => 'Promo Batch Uji', 'ends_at' => now()->addWeek()->toDateString(), 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->post('/admin/promotions', ['title' => 'Promo Lama', 'starts_at' => now()->subMonth()->toDateString(), 'ends_at' => now()->subDay()->toDateString(), 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->post('/admin/promotions', ['title' => 'Promo Salah', 'starts_at' => '2026-05-10', 'ends_at' => '2026-05-01'])->assertSessionHasErrors('ends_at');
        $this->get('/admin/promotions')->assertOk()->assertSee('Berakhir');
        $this->get('/admin/promotions/'.\App\Models\Promotion::first()->id.'/edit')->assertOk();
        $this->put('/admin/konten/contact', ['whatsapp_number' => '081234567890'])->assertRedirect();
        $this->get('/')->assertSee('Promo Batch Uji')->assertDontSee('Promo Lama')->assertSee(rawurlencode('promo: Promo Batch Uji'), false);

        // FAQ: published entries appear as accordion + FAQPage schema on home and contact.
        $this->post('/admin/faqs', ['question' => 'Bagaimana cara pesan?', 'answer' => 'Hubungi kami via WhatsApp.', 'is_published' => '1'])->assertSessionHasNoErrors();
        $this->post('/admin/faqs', ['question' => 'Pertanyaan draft', 'answer' => 'x', 'is_published' => '0'])->assertSessionHasNoErrors();
        $this->get('/admin/faqs')->assertOk()->assertSee('Pertanyaan draft');
        $this->get('/')->assertSee('Bagaimana cara pesan?')->assertSee('"@type":"FAQPage"', false)->assertDontSee('Pertanyaan draft');
        $this->get('/kontak')->assertOk()->assertSee('Bagaimana cara pesan?');
        $this->delete('/admin/faqs/'.\App\Models\Faq::first()->id)->assertSessionHas('success');

        // Announcement bar can be switched on and off.
        $this->put('/admin/konten/announcement', ['announcement_enabled' => '1', 'announcement_text' => 'Open order batch uji'])->assertRedirect();
        $this->get('/menu')->assertSee('Open order batch uji');
        $this->put('/admin/konten/announcement', ['announcement_text' => 'Open order batch uji'])->assertRedirect();
        $this->get('/menu')->assertDontSee('Open order batch uji');
        $this->post('/admin/testimonials', ['name' => 'Budi', 'content' => 'Enak dan sehat.', 'rating' => 5, 'is_published' => '1'])->assertSessionHasNoErrors();
        $this->post('/admin/menus', ['name' => 'X'])->assertSessionHasErrors('category_id');
        $this->post('/admin/galleries', ['title' => 'Bad', 'image' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php')])->assertSessionHasErrors('image');

        $this->put('/admin/konten/about', ['vision' => 'Visi uji', 'mission' => "Misi satu\nMisi dua"])->assertRedirect();
        $this->put('/admin/konten/brand', ['color_primary' => 'red;}</style>'])->assertSessionHasErrors('color_primary');
        $this->put('/admin/konten/contact', ['instagram_url' => 'javascript:alert(1)'])->assertSessionHasErrors('instagram_url');

        $this->get('/galeri')->assertOk()->assertSee('Dapur Kami');
        $this->get('/tentang-kami')->assertOk()->assertSee('Visi uji')->assertSee('Misi dua')->assertSee('Sertifikat Halal')
            ->assertSee('Terbit 10 Maret 2025')->assertSee('Dapur Kami')->assertDontSee('Draft Legal');
        $this->get('/')->assertSee('Enak dan sehat.');

        $gallery = Gallery::firstOrFail();
        $path = $gallery->image;
        $this->delete("/admin/galleries/{$gallery->id}")->assertSessionHas('success');
        Storage::disk('uploads')->assertMissing($path);

        $this->assertSame(2, Certificate::count());
        $this->assertSame(1, Testimonial::count());
        $this->assertSame('Visi uji', app(SettingService::class)->get('vision'));

        foreach (['packages', 'menus', 'categories', 'galleries', 'certificates', 'testimonials'] as $module) {
            $this->get("/admin/{$module}")->assertOk();
            $this->get("/admin/{$module}/create")->assertOk();
        }
        foreach (array_keys(config('site.groups')) as $group) {
            $this->get("/admin/konten/{$group}")->assertOk();
        }
        $this->get('/admin/akun')->assertOk();
        $this->get('/admin/certificates/'.Certificate::first()->id.'/edit')->assertOk()->assertSee('2025-03-10');
        $this->get('/admin/testimonials/'.Testimonial::first()->id.'/edit')->assertOk()->assertSee('Budi');
    }
}
