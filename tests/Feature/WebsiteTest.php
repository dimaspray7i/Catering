<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\DeliveryPolicy;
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
        foreach (['/admin/packages', '/admin/ongkir', '/admin/ongkir/create', '/admin/galleries/create'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        $this->post('/admin/ongkir', ['name' => 'x', 'fee_type' => 'free'])->assertRedirect('/admin/login');
        $this->assertSame(0, \App\Models\DeliveryPolicy::count());
        $this->flushSession();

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
            'proteins' => [['name' => 'Ayam', 'note' => ''], ['name' => 'Sapi', 'note' => '1x per minggu'], ['name' => '', 'note' => 'diabaikan']],
            'vegetable_info' => 'Sayuran organik', 'vegetable_note' => 'Dipetik segar', 'carb_info' => 'Pilihan karbohidrat yang beragam',
            'fruit_info' => 'Buah', 'delivery_info' => 'Gratis ongkir di bawah 7 km',
            'items_text' => "Makan siang\nMakan malam", 'advantages' => 'Gratis ongkir', 'nutrition_info' => 'Sekitar 1500 kkal/hari',
            'menu_ids' => [$menu->id], 'is_published' => '1',
        ])->assertRedirect('/admin/packages');
        $this->post('/admin/packages', ['name' => 'Paket B', 'is_published' => '1'])->assertSessionHasNoErrors();

        $package = Package::where('slug', 'paket-a')->firstOrFail();
        $this->assertCount(2, $package->items);
        $this->assertTrue($package->menus->contains($menu));
        // Dynamic protein rows: empty names are dropped, the special frequency is kept with its protein.
        $this->assertSame("Ayam\nSapi | 1x per minggu", $package->protein_options);
        $this->assertSame(['Ayam', 'Sapi (1x per minggu)'], $package->proteinList());
        $this->post('/admin/packages', ['name' => 'Paket X', 'proteins' => [['name' => 'Ayam | Sapi']]])->assertSessionHasErrors('proteins.0.name');

        $this->put('/admin/konten/contact', ['whatsapp_number' => '0812-3456-7890', 'city' => 'Medan'])->assertRedirect();
        $this->assertSame('6281234567890', app(WhatsApp::class)->number());

        // Shipping policies are managed in the admin panel and validated on the server.
        $paketB = Package::where('slug', 'paket-b')->firstOrFail();
        $this->post('/admin/ongkir', ['name' => 'Gratis ongkir sekota Medan', 'description' => 'Untuk paket Monthly 1 atau 2 meal.', 'purchase_types' => ['Monthly'],
            'meal_options' => ['1 meal', '2 meal'], 'fee_type' => 'free', 'is_active' => '1', 'sort_order' => 0])->assertRedirect('/admin/ongkir');
        $this->post('/admin/ongkir', ['name' => 'Lebih dari 7 km', 'distance_condition' => 'above', 'distance_km' => 7, 'fee_type' => 'fixed',
            'fee_amount' => 8000, 'fee_unit' => 'hari', 'is_active' => '1', 'sort_order' => 1])->assertSessionHasNoErrors();
        $this->post('/admin/ongkir', ['name' => 'Khusus Paket B', 'package_ids' => [$paketB->id], 'fee_type' => 'distance', 'is_active' => '1', 'sort_order' => 2])->assertSessionHasNoErrors();
        $this->post('/admin/ongkir', ['name' => 'Salah', 'fee_type' => 'fixed', 'purchase_types' => ['Tahunan'], 'distance_km' => 5])
            ->assertSessionHasErrors(['fee_amount', 'purchase_types.0', 'distance_condition']);
        $this->assertSame(3, DeliveryPolicy::count());
        $this->assertTrue(DeliveryPolicy::where('name', 'Khusus Paket B')->first()->packages->contains($paketB));
        $this->get('/admin/ongkir')->assertOk()->assertSee('Perlu konfirmasi')->assertSee('Rp8.000 / hari');
        $this->get('/admin/ongkir/'.DeliveryPolicy::first()->id.'/edit')->assertOk()->assertSee('Gratis ongkir sekota Medan');

        $this->get('/')->assertOk()->assertSee('Paket A')->assertSee('Chicken Rice Bowl')->assertSee('Konfirmasi pesanan')->assertSee('Gain Muscle')->assertSee('wa.me/6281234567890', false);
        $this->get('/paket-catering')->assertOk()->assertSee('Bandingkan paket secara lengkap')->assertSee('Rp45.000')->assertSee('Sekitar 1500 kkal/hari')
            ->assertSee('Pilihan Protein')->assertSee('Sapi (1x per minggu)')->assertSee('Sayuran organik — Dipetik segar')->assertSee('Gratis ongkir di bawah 7 km')
            ->assertSee('Informasi Pengiriman &amp; Gratis Ongkir', false)->assertSee('Rp8.000 / hari')->assertSee('Lebih dari 7 km')
            ->assertSee('Monthly')->assertSee('1 meal / 2 meal')->assertSee('Detail ketentuan dikonfirmasi saat pemesanan');
        // The "before ordering" box on a package page lists only the rules that apply to that package.
        $box = fn (string $html) => \Illuminate\Support\Str::before(\Illuminate\Support\Str::after($html, 'class="order-form__policies"'), '</ul>');
        $boxA = $box($this->get('/paket-catering/paket-a')->getContent());
        $this->assertStringContainsString('Gratis ongkir sekota Medan', $boxA);
        $this->assertStringNotContainsString('Khusus Paket B', $boxA);
        $this->assertStringContainsString('Khusus Paket B', $box($this->get('/paket-catering/paket-b')->getContent()));
        // Confirming a rule removes the "to be confirmed" note; a deactivated rule disappears from the site.
        foreach (DeliveryPolicy::all() as $policy) {
            $this->put("/admin/ongkir/{$policy->id}", ['name' => $policy->name, 'fee_type' => $policy->fee_type, 'fee_amount' => $policy->fee_amount,
                'fee_unit' => $policy->fee_unit, 'distance_condition' => $policy->distance_condition, 'distance_km' => $policy->distance_km,
                'is_confirmed' => '1', 'is_active' => $policy->name === 'Lebih dari 7 km' ? '0' : '1'])->assertSessionHasNoErrors();
        }
        $this->get('/paket-catering')->assertDontSee('Detail ketentuan dikonfirmasi saat pemesanan')->assertDontSee('Rp8.000 / hari');
        $this->get('/')->assertSee('Gratis ongkir sekota Medan');
        // Package cards link straight to WhatsApp; the detail page uses the order form below.
        $this->get('/paket-catering')->assertSee(rawurlencode('Paket: Paket A'), false)->assertSee(rawurlencode('Harga: Rp45.000 / meal'), false);
        $this->get('/paket-catering/paket-a')->assertOk()->assertSee('Makan siang')
            ->assertSee(route('packages.order', 'paket-a'))->assertSee('Gratis ongkir sekota Medan');
        // The order form passes only admin-defined options to WhatsApp; shipping costs are never calculated.
        $location = $this->get('/paket-catering/paket-a/pesan?durasi=Monthly&meal=2+meal&jumlah=2&area=Medan+Johor')->assertRedirect()->headers->get('Location');
        foreach (['Paket: Paket A', 'Harga: Rp45.000 / meal', 'Durasi: Monthly', 'Jumlah meal: 2 meal', 'Jumlah pesanan: 2 paket', 'Area pengiriman saya: Medan Johor', 'Mohon konfirmasi', 'biaya ongkirnya', 'konsultasi'] as $part) {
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

        // Package photo: upload, replace (old file removed), then delete; the public page follows each change.
        $fields = ['name' => 'Paket A', 'price' => 45000, 'price_unit' => 'meal', 'is_published' => '1'];
        $this->put("/admin/packages/{$package->slug}", $fields + ['image' => UploadedFile::fake()->image('a.jpg', 1400, 1000)])->assertSessionHasNoErrors();
        $first = $package->fresh()->image;
        Storage::disk('uploads')->assertExists($first);
        $this->get('/paket-catering/paket-a')->assertSee($package->fresh()->imageUrl());
        $this->put("/admin/packages/{$package->slug}", $fields + ['image' => UploadedFile::fake()->image('b.png', 900, 900)])->assertSessionHasNoErrors();
        $second = $package->fresh()->image;
        $this->assertNotSame($first, $second);
        Storage::disk('uploads')->assertMissing($first);
        $this->put("/admin/packages/{$package->slug}", $fields + ['remove_image' => '1'])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing($second);
        $this->assertNull($package->fresh()->image);
        $this->put("/admin/packages/{$package->slug}", $fields + ['image' => UploadedFile::fake()->create('shell.php.jpg', 20, 'text/x-php')])->assertSessionHasErrors('image');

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
        $this->get('/paket-catering')->assertSee('Rp25.000')->assertSee('Sayuran non-organik — Kualitas tetap dijaga')->assertSee('Sapi (1 kali per minggu)')
            ->assertSee('Tahu dan Tempe')->assertSee('Termasuk karbohidrat')->assertDontSee('Paling Diminati')->assertDontSee('varian');
        $this->assertStringContainsString('4 varian', Package::where('name', 'Paket B')->value('admin_note'));

        // Owner shipping rules: created once, never overwritten, all marked as not yet confirmed.
        $before = DeliveryPolicy::count();
        $this->artisan('app:delivery-policies')->assertSuccessful();
        $this->artisan('app:delivery-policies')->assertSuccessful();
        // "Gratis ongkir sekota Medan" was already created above, so only the other 4 are added.
        $this->assertSame($before + 4, DeliveryPolicy::count());
        $this->assertSame(0, DeliveryPolicy::where('name', 'like', 'Pa%')->where('is_confirmed', true)->count());
        $this->assertSame(['Paket C'], DeliveryPolicy::where('name', 'Paket C: ongkir sesuai jarak')->first()->packages->pluck('name')->all());
        $this->assertSame(['Paket A', 'Paket B'], DeliveryPolicy::where('name', 'Paket A & B: gratis ongkir di bawah 7 km')->first()->packages->pluck('name')->all());
        $this->delete('/admin/ongkir/'.DeliveryPolicy::where('name', 'Khusus Paket B')->value('id'))->assertSessionHas('success');
        $this->assertDatabaseMissing('delivery_policy_package', ['package_id' => $paketB->id, 'delivery_policy_id' => 3]);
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
        // Several photos at once: one item per file with a numbered title; one bad file rejects the whole upload.
        $this->post('/admin/galleries', ['title' => 'Menu Harian', 'category' => 'Menu', 'is_published' => '1', 'sort_order' => 10,
            'images' => [UploadedFile::fake()->image('m1.jpg', 1000, 1300), UploadedFile::fake()->image('m2.jpg', 1100, 1100)]])->assertSessionHasNoErrors();
        $this->assertSame(['Menu Harian 1', 'Menu Harian 2'], Gallery::where('category', 'Menu')->orderBy('sort_order')->pluck('title')->all());
        Gallery::where('category', 'Menu')->get()->each(fn ($g) => Storage::disk('uploads')->assertExists($g->image));
        $this->post('/admin/galleries', ['title' => 'Campur', 'images' => [UploadedFile::fake()->image('ok.jpg'), UploadedFile::fake()->create('evil.php', 10, 'application/x-php')]])
            ->assertSessionHasErrors('images.1');
        $this->assertSame(0, Gallery::where('title', 'like', 'Campur%')->count());
        $this->get('/galeri')->assertSee('Menu Harian 2');

        // Uploads get smaller copies, and pages offer them through srcset so thumbnails stay light.
        $photo = Gallery::where('title', 'Menu Harian 1')->firstOrFail();
        $small = preg_replace('/\.webp$/', '-480w.webp', $photo->image);
        Storage::disk('uploads')->assertExists($small);
        $this->get('/galeri?kategori=Menu')->assertOk()->assertSee('Menu Harian 1')->assertSee('srcset=', false)->assertSee($small, false)->assertSee('loading="lazy"', false);

        // The menu catalog is separate from the gallery: empty state until a published menu exists.
        $this->get('/menu')->assertOk()->assertSee('Menu segera hadir')->assertDontSee('Menu Harian 1');
        $this->post('/admin/categories', ['name' => 'Menu Harian', 'is_active' => '1'])->assertSessionHasNoErrors();
        $category = \App\Models\Category::where('slug', 'menu-harian')->firstOrFail();

        // A menu can reuse a gallery photo without a new upload: both records share one file.
        $files = count(Storage::disk('uploads')->allFiles());
        $this->post('/admin/menus', ['category_id' => $category->id, 'name' => 'Sup Uji', 'ingredients' => 'Ayam, wortel', 'is_published' => '1', 'is_available' => '1',
            'library_image' => $photo->image])->assertSessionHasNoErrors();
        $menu = Menu::where('name', 'Sup Uji')->firstOrFail();
        $this->assertSame($photo->image, $menu->image);
        $this->assertCount($files, Storage::disk('uploads')->allFiles());
        $this->post('/admin/menus', ['category_id' => $category->id, 'name' => 'Curang', 'library_image' => '../../.env'])->assertSessionHasErrors('library_image');
        $this->get('/admin/menus/create')->assertOk()->assertSee('Pilih dari galeri')->assertSee($photo->image, false);
        $this->get('/admin/galleries')->assertSee('Dipakai di menu: Sup Uji');
        $this->get('/menu')->assertSee('Sup Uji')->assertSee('Komposisi:')->assertSee($small, false)->assertDontSee('Menu segera hadir');
        $this->get('/menu/kategori/menu-harian')->assertOk()->assertSee('Sup Uji');
        $this->get('/menu/sup-uji')->assertOk()->assertSee('Ayam, wortel')->assertSee('fetchpriority="high"', false);

        // Deleting the gallery photo keeps the file while the menu still uses it.
        $this->delete("/admin/galleries/{$photo->id}")->assertSessionHas('success', fn ($m) => str_contains($m, 'tetap disimpan'));
        Storage::disk('uploads')->assertExists($photo->image);
        $this->get('/menu/sup-uji')->assertSee($photo->image, false);
        // Once the menu gets its own photo, the shared file is no longer used anywhere and is removed with its copies.
        $this->put("/admin/menus/{$menu->slug}", ['category_id' => $category->id, 'name' => 'Sup Uji', 'is_published' => '1',
            'image' => UploadedFile::fake()->image('own.jpg', 1200, 900)])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing($photo->image);
        Storage::disk('uploads')->assertMissing($small);
        Storage::disk('uploads')->assertExists(preg_replace('/\.webp$/', '-960w.webp', $menu->fresh()->image));

        // Unpublished menus are hidden from visitors.
        $this->put("/admin/menus/{$menu->slug}", ['category_id' => $category->id, 'name' => 'Sup Uji', 'is_published' => '0'])->assertSessionHasNoErrors();
        $this->get('/menu')->assertDontSee('Sup Uji')->assertSee('Menu segera hadir');
        $this->get('/menu/sup-uji')->assertNotFound();
        $this->put('/admin/konten/home', ['menus_intro' => 'Intro menu uji'])->assertRedirect();
        $this->get('/menu')->assertSee('Intro menu uji');

        // Internal "to be completed" note: visible in the admin list, never on the website; cards get a WhatsApp order button.
        $this->put("/admin/menus/{$menu->slug}", ['category_id' => $category->id, 'name' => 'Sup Uji', 'is_published' => '1', 'is_available' => '1',
            'admin_note' => 'Deskripsi perlu dari pemilik'])->assertSessionHasNoErrors();
        $this->get('/admin/menus')->assertSee('1 menu perlu dilengkapi pemilik')->assertSee('Perlu dilengkapi')->assertSee('Deskripsi perlu dari pemilik');
        $this->get('/menu')->assertSee('Sup Uji')->assertDontSee('Deskripsi perlu dari pemilik')->assertSee('aria-label="Pesan Sup Uji via WhatsApp"', false)
            ->assertSee(rawurlencode('Menu: Sup Uji'), false);
        $this->get('/menu?q=sup')->assertSee('Sup Uji');
        $this->get('/menu?q=zzz')->assertDontSee('Sup Uji');

        // Contact data from the CMS: same number, address and map links on the contact page, homepage and footer.
        $this->put('/admin/konten/contact', ['whatsapp_number' => '+62 821-6082-0641', 'address' => 'Komplek Tasbih 2', 'city' => 'Medan', 'postal_code' => '20133',
            'maps_url' => 'https://maps.app.goo.gl/gkGWRE9bpZatMS6w9', 'maps_coordinates' => '3.5645004, 98.6203042',
            'instagram_url' => 'https://www.instagram.com/yummytummybelly_healthy/'])->assertSessionHasNoErrors();
        $this->put('/admin/konten/contact', ['maps_coordinates' => 'jalan raya'])->assertSessionHasErrors('maps_coordinates');
        foreach (['/kontak', '/', '/menu'] as $url) {
            $this->get($url)->assertOk()->assertSee('Komplek Tasbih 2, Medan, Indonesia 20133')->assertSee('+62 821-6082-0641')
                ->assertSee('href="tel:+6282160820641"', false)->assertSee('https://wa.me/6282160820641', false)
                ->assertSee('https://maps.app.goo.gl/gkGWRE9bpZatMS6w9', false)->assertSee('@yummytummybelly_healthy')
                ->assertSee('destination='.rawurlencode('3.5645004,98.6203042'), false);
        }
        $this->get('/kontak')->assertSee('Lihat Lokasi')->assertSee('Petunjuk Arah')->assertSee('maps.google.com/maps?q='.rawurlencode('3.5645004,98.6203042'), false);
        $this->get('/')->assertSee('id="lokasi"', false)->assertSee('"latitude":3.5645004', false);

        // Two WhatsApp contacts: the main one for consultation & orders, and the nutrition consultant.
        $this->put('/admin/konten/contact', ['nutrition_whatsapp_number' => '12345'])->assertSessionHasErrors('nutrition_whatsapp_number');
        $this->put('/admin/konten/contact', ['whatsapp_number' => '0812-abc'])->assertSessionHasErrors('whatsapp_number');
        $this->put('/admin/konten/contact', ['whatsapp_number' => '0821-6082-0641', 'whatsapp_name' => 'Admin Vani', 'whatsapp_role' => 'Konsultasi & Pemesanan',
            'whatsapp_greeting' => 'Halo Admin Vani, saya ingin bertanya.', 'nutrition_whatsapp_name' => 'Hana',
            'nutrition_whatsapp_role' => 'Konsultasi Gizi (Ahli Gizi Klinis)', 'nutrition_whatsapp_number' => '+62 821-6022-6545',
            'nutrition_whatsapp_greeting' => 'Halo Hana, saya ingin konsultasi gizi.'])->assertSessionHasNoErrors();
        $this->assertSame('+62 821-6022-6545', app(SettingService::class)->get('nutrition_whatsapp_number'));
        $main = 'https://wa.me/6282160820641?text='.rawurlencode('Halo Admin Vani, saya ingin bertanya.');
        $nutrition = 'https://wa.me/6282160226545?text='.rawurlencode('Halo Hana, saya ingin konsultasi gizi.');
        foreach (['/', '/kontak', '/menu', '/galeri', '/tentang-kami'] as $url) {
            $this->get($url)->assertOk()->assertSee($main, false)->assertSee($nutrition, false)
                ->assertSee('Hubungi Admin Vani')->assertSee('Konsultasi Gizi dengan Hana')->assertSee('data-nav-contact', false);
        }
        $this->get('/kontak')->assertSee('Admin Vani — Konsultasi &amp; Pemesanan', false)->assertSee('Hana — Konsultasi Gizi (Ahli Gizi Klinis)')
            ->assertSee('+62 821-6022-6545')->assertSee('href="tel:+6282160820641"', false);
        // Order links keep going to the main contact; the nutrition link of a menu carries the menu name.
        $this->get(route('menus.show', $menu))->assertSee('https://wa.me/6282160820641?text='.rawurlencode('Halo Admin Vani, saya ingin konsultasi dan memesan catering'), false)
            ->assertSee(rawurlencode('Menu yang ingin saya tanyakan: Sup Uji'), false);
        $this->assertStringNotContainsString('6282160226545', app(WhatsApp::class)->orderLink('Menu', 'Sup Uji', 1000));
        // Without a nutrition number the second contact disappears and the navbar keeps a single button.
        $this->put('/admin/konten/contact', ['whatsapp_number' => '0821-6082-0641'])->assertSessionHasNoErrors();
        $this->get('/kontak')->assertDontSee('6282160226545', false)->assertDontSee('data-nav-contact', false)->assertSee('https://wa.me/6282160820641', false);

        // Image settings and categories can reuse a gallery photo (shared file, no copy).
        $shared = Gallery::where('category', 'Menu')->firstOrFail();
        $files = count(Storage::disk('uploads')->allFiles());
        $this->put('/admin/konten/home', ['intro_image_library' => $shared->image])->assertSessionHasNoErrors();
        $this->assertSame($shared->image, app(SettingService::class)->get('intro_image'));
        $this->put('/admin/konten/home', ['intro_image_library' => '../../.env'])->assertSessionHasErrors('intro_image_library');
        $this->get('/')->assertSee('uploads/'.$shared->image, false);
        $this->get('/admin/konten/home')->assertSee('Pilih dari galeri');
        $this->get('/admin/konten/brand')->assertDontSee('logo_library', false);
        // A category without its own photo shows the photo of its first menu on the homepage.
        $this->assertNull($category->fresh()->image);
        $this->assertSame($menu->fresh()->imageUrl(), Category::whereKey($category->id)->select('categories.*')->withCover()->first()->coverUrl());
        $this->put("/admin/categories/{$category->slug}", ['name' => 'Menu Harian', 'is_active' => '1', 'library_image' => $shared->image])->assertRedirect('/admin/categories')->assertSessionHasNoErrors();
        $this->assertSame($shared->image, $category->fresh()->image);
        $this->assertCount($files, Storage::disk('uploads')->allFiles());
        // Contact settings stay protected.
        auth()->logout();
        $this->put('/admin/konten/contact', ['nutrition_whatsapp_number' => '081200000000'])->assertRedirect('/admin/login');
        $this->assertSame('', (string) app(SettingService::class)->get('nutrition_whatsapp_number'));
        $this->actingAs(User::where('is_admin', true)->firstOrFail());

        Gallery::where('category', 'Menu')->get()->each(fn ($g) => $this->delete("/admin/galleries/{$g->id}"));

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

        foreach (['packages', 'menus', 'categories', 'galleries', 'certificates', 'testimonials', 'promotions', 'faqs', 'ongkir'] as $module) {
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
