<?php

/*
|--------------------------------------------------------------------------
| Site content schema
|--------------------------------------------------------------------------
| Every editable text/image on the public website is declared here and
| managed from Admin > Konten Website. Values saved by the admin are stored
| in the "settings" table and override the defaults below. Defaults contain
| only neutral copywriting; business facts (history, legality, address,
| prices) are intentionally left empty until supplied by the business owner.
|
| Field format: key => [label, type, default, help]
| Types: text, textarea, lines, pairs, image, url, email, tel, color, boolean
|   lines = one entry per line
|   pairs = "Judul | Keterangan" per line
*/

return [

    'groups' => [

        'brand' => [
            'title' => 'Brand & Umum',
            'fields' => [
                'site_name' => ['Nama Brand', 'text', 'YummyTummyBelly Healthy'],
                'tagline' => ['Tagline Singkat', 'text', 'Catering Sehat di Medan'],
                'brand_description' => ['Deskripsi Singkat Brand (footer)', 'textarea', 'Catering makanan sehat di Medan untuk Anda yang ingin makan teratur, bergizi, dan tetap lezat tanpa repot memasak setiap hari.'],
                'logo' => ['Logo', 'image', null, 'Format PNG/WebP transparan direkomendasikan.'],
                'favicon' => ['Favicon (ikon tab browser)', 'image', null, 'Gambar persegi, mis. 512x512. Jika kosong, logo yang dipakai.'],
                'color_primary' => ['Warna Utama', 'color', '#536B48', 'Sesuaikan dengan warna logo.'],
                'color_accent' => ['Warna Aksen', 'color', '#3E5235', 'Dipakai untuk tombol pemesanan & highlight. Palet brand: Olive #536B48, olive gelap #3E5235.'],
            ],
        ],

        'home' => [
            'title' => 'Beranda',
            'fields' => [
                'hero_eyebrow' => ['Label di atas Headline', 'text', 'Catering Sehat di Medan'],
                'hero_title' => ['Headline Utama', 'text', 'Makan sehat setiap hari, tanpa harus repot memasak.'],
                'hero_subtitle' => ['Deskripsi Hero', 'textarea', 'Menu bergizi seimbang yang disiapkan sesuai tujuan Anda: menaikkan massa otot, menurunkan berat badan, menjaga kondisi kesehatan, atau sekadar hidup lebih sehat. Tinggal pilih paket, kami siapkan.'],
                'hero_cta_primary' => ['Teks Tombol Utama Hero', 'text', 'Lihat Paket'],
                'hero_cta_secondary' => ['Teks Tombol WhatsApp Hero', 'text', 'Konsultasi via WhatsApp'],
                'hero_image' => ['Foto Hero', 'image', null, 'Foto makanan terbaik, rasio portrait 4:5.'],
                'hero_badge_title' => ['Label Kecil di Foto Hero', 'text', 'Healthy meal delivery'],
                'hero_badge_text' => ['Keterangan Label Hero', 'text', null, 'Kosongkan untuk menampilkan kota.'],
                'intro_title' => ['Judul Pengenalan Brand', 'text', 'Healthy food yang tetap bikin happy.'],
                'intro_text' => ['Teks Pengenalan Brand', 'textarea', "YummyTummyBelly Healthy hadir untuk membantu Anda menjalani pola makan sehat dengan cara yang praktis. Setiap menu dirancang dengan komposisi gizi yang seimbang dan rasa yang tetap nikmat, sehingga makan sehat tidak lagi terasa sebagai beban.\n\nKami melayani pelanggan di Medan dengan pilihan menu untuk berbagai kebutuhan, mulai dari program diet hingga menu harian untuk keluarga dan pekerja."],
                'intro_image' => ['Foto Pengenalan Brand', 'image', null],
                'intro_points' => ['Poin Keunggulan Singkat', 'lines', "Menu disusun sesuai tujuan kesehatan\nPorsi dan komposisi gizi seimbang\nPemesanan mudah melalui WhatsApp"],
                'why_title' => ['Judul Bagian Keunggulan (Benefits)', 'text', 'Kenapa memilih YummyTummyBelly Healthy?'],
                'why_items' => ['Daftar Keunggulan', 'pairs', "Kualitas Makanan | Setiap menu disiapkan dengan standar rasa dan kebersihan yang kami jaga dengan serius.\nVariasi Menu | Pilihan menu yang beragam agar program makan sehat Anda tidak membosankan.\nBahan Pilihan | Kami memilih bahan makanan yang baik untuk diolah menjadi hidangan bergizi.\nPengolahan Sehat | Teknik memasak yang menjaga nilai gizi dengan penggunaan minyak, gula, dan garam yang terukur.\nLayanan Mudah | Konsultasi dan pemesanan cukup lewat WhatsApp, cepat dan praktis."],
                'programs_title' => ['Judul Bagian Program', 'text', 'Program catering sesuai tujuan Anda', 'Program diambil dari Kategori Menu yang aktif.'],
                'programs_text' => ['Deskripsi Bagian Program', 'textarea', 'Pilih program yang paling sesuai dengan kebutuhan Anda, lalu konsultasikan detailnya bersama kami.'],
                'menus_intro' => ['Deskripsi Halaman Menu Makanan', 'textarea', 'Katalog menu makanan YummyTummyBelly Healthy. Pilih kategori untuk melihat menu, lalu klik menu untuk melihat detailnya.', 'Tampil di bagian atas halaman /menu.'],
                'steps_title' => ['Judul Cara Pemesanan', 'text', 'Cara pesan catering kami'],
                'how_steps' => ['Langkah Pemesanan (How It Works)', 'pairs', "Pilih program | Tentukan program yang sesuai dengan tujuan Anda.
Konsultasikan kebutuhan | Ceritakan kebutuhan dan preferensi makan Anda melalui WhatsApp.
Pilih paket | Pilih paket dengan durasi dan porsi yang paling cocok.
Konfirmasi pesanan | Konfirmasi detail pesanan, alamat, dan jadwal pengiriman.
Pesanan diproses | Catering disiapkan dan dikirim sesuai jadwal yang disepakati.", 'Format per baris: Langkah | Keterangan. Juga tampil di halaman Kontak.'],
                'faq_title' => ['Judul Bagian FAQ', 'text', 'Pertanyaan yang sering diajukan', 'Isi pertanyaan dikelola di menu FAQ.'],
                'services' => ['Daftar Layanan (footer)', 'lines', "Catering Sehat Medan
Catering Diet Medan
Menu Gain Muscle & Fat Loss
Healthy Meal Delivery", 'Satu layanan per baris.'],
                'cta_title' => ['Judul CTA Pemesanan', 'text', 'Siap mulai pola makan yang lebih sehat?'],
                'cta_text' => ['Teks CTA Pemesanan', 'textarea', 'Konsultasikan kebutuhan Anda dan kami bantu memilih paket yang paling sesuai.'],
            ],
        ],

        'announcement' => [
            'title' => 'Pengumuman',
            'fields' => [
                'announcement_enabled' => ['Tampilkan bar pengumuman', 'boolean', '0', 'Bar tipis di bagian paling atas semua halaman.'],
                'announcement_text' => ['Teks Pengumuman', 'text', null, 'Contoh: info batch pemesanan, libur operasional, atau promo yang sedang berjalan.'],
                'announcement_link_label' => ['Teks Link (opsional)', 'text', null, 'Contoh: Lihat promo'],
                'announcement_link' => ['Link (opsional)', 'url', null, 'Kosongkan untuk mengarah ke WhatsApp.'],
            ],
        ],

        'about' => [
            'title' => 'Tentang Kami',
            'fields' => [
                'about_title' => ['Judul Halaman', 'text', 'Tentang YummyTummyBelly Healthy'],
                'about_intro' => ['Paragraf Pembuka', 'textarea', null],
                'about_image' => ['Foto Utama', 'image', null],
                'about_founded' => ['Tahun Berdiri', 'text', null, 'Kosongkan jika tidak ingin ditampilkan.'],
                'about_history' => ['Awal Berdiri & Sejarah Singkat', 'textarea', null],
                'about_journey' => ['Perjalanan Brand', 'pairs', null, 'Format per baris: Tahun | Keterangan'],
                'vision' => ['Visi', 'textarea', null],
                'mission' => ['Misi', 'lines', null, 'Satu misi per baris.'],
                'values' => ['Nilai Perusahaan', 'pairs', null, 'Format per baris: Nilai | Penjelasan'],
                'advantages' => ['Keunggulan Bisnis', 'lines', null, 'Satu keunggulan per baris.'],
            ],
        ],

        'contact' => [
            'title' => 'Kontak & Pemesanan',
            'fields' => [
                // Main contact: consultation & orders. All order links (packages, menus, shipping) go to this number.
                'whatsapp_name' => ['Kontak Utama: Nama', 'text', null, 'Kontak untuk konsultasi umum dan pemesanan, mis. Admin Vani. Semua tombol pesan paket, menu, dan ongkir menuju nomor ini.'],
                'whatsapp_role' => ['Kontak Utama: Label Fungsi', 'text', 'Konsultasi & Pemesanan'],
                'whatsapp_number' => ['Kontak Utama: Nomor WhatsApp', 'whatsapp', null, 'Contoh: 081234567890 atau 6281234567890. Juga dipakai sebagai nomor telepon.'],
                'whatsapp_description' => ['Kontak Utama: Deskripsi Fungsi', 'textarea', null, 'Singkat, tampil di halaman Kontak dan pilihan kontak di navbar.'],
                'whatsapp_greeting' => ['Kontak Utama: Pesan Pembuka WhatsApp', 'textarea', 'Halo YummyTummyBelly Healthy, saya ingin bertanya mengenai paket catering sehat.'],
                // Second contact: nutrition consultation.
                'nutrition_whatsapp_name' => ['Konsultasi Gizi: Nama', 'text', null, 'Kontak untuk konsultasi gizi. Kosongkan nomornya untuk menyembunyikan kontak ini dari website.'],
                'nutrition_whatsapp_role' => ['Konsultasi Gizi: Label Fungsi', 'text', 'Konsultasi Gizi'],
                'nutrition_whatsapp_number' => ['Konsultasi Gizi: Nomor WhatsApp', 'whatsapp', null, 'Contoh: 081234567890 atau 6281234567890.'],
                'nutrition_whatsapp_description' => ['Konsultasi Gizi: Deskripsi Fungsi', 'textarea', null],
                'nutrition_whatsapp_greeting' => ['Konsultasi Gizi: Pesan Pembuka WhatsApp', 'textarea', null],
                'instagram_url' => ['Link Instagram', 'url', null, 'Contoh: https://www.instagram.com/namaakun'],
                'email' => ['Email', 'email', null],
                'address' => ['Alamat Bisnis', 'textarea', null],
                'city' => ['Kota', 'text', 'Medan'],
                'region' => ['Provinsi', 'text', 'Sumatera Utara'],
                'postal_code' => ['Kode Pos', 'text', null],
                'maps_url' => ['Link Google Maps', 'url', null, 'Link lokasi bisnis dari Google Maps. Dipakai untuk tombol "Lihat Lokasi" dan alamat yang bisa diklik.'],
                'maps_coordinates' => ['Titik Lokasi Peta (lintang, bujur)', 'coordinates', null, 'Opsional, mis. 3.5645, 98.6203: angka setelah tanda @ pada link Google Maps lengkap. Dipakai untuk peta dan petunjuk arah; jika kosong, peta dibuat dari alamat.'],
                'operating_hours' => ['Jam Operasional', 'pairs', null, 'Format per baris: Hari | Jam, contoh: Senin - Jumat | 07.00 - 17.00'],
                'delivery_area' => ['Area Pengiriman', 'textarea', null],
            ],
        ],

        'delivery' => [
            'title' => 'Pengiriman & Ongkir',
            // Each shipping rule is managed in Admin > Kebijakan Ongkir (table delivery_policies).
            'fields' => [
                'delivery_title' => ['Judul Bagian Pengiriman', 'text', 'Informasi Pengiriman & Gratis Ongkir'],
                'delivery_intro' => ['Pengantar', 'textarea', 'Ketentuan ongkos kirim untuk pesanan catering di Medan. Cek ketentuan yang sesuai dengan paket dan durasi pesanan Anda.'],
                'delivery_note' => ['Catatan Penting', 'textarea', 'Setiap ketentuan berlaku sesuai paket, durasi, dan jarak pengiriman masing-masing. Jika pesanan Anda memenuhi lebih dari satu ketentuan, biaya pengiriman final akan kami konfirmasi melalui WhatsApp.'],
                'order_duration_options' => ['Pilihan Durasi di Form Pesan', 'lines', "Weekly\nMonthly", 'Satu pilihan per baris. Tampil sebagai pilihan opsional sebelum pelanggan menghubungi WhatsApp. Kosongkan untuk menyembunyikan.'],
                'order_meal_options' => ['Pilihan Jumlah Meal di Form Pesan', 'lines', "1 meal\n2 meal", 'Satu pilihan per baris. Kosongkan untuk menyembunyikan.'],
            ],
        ],
        'seo' => [
            'title' => 'SEO',
            'fields' => [
                'seo_home_title' => ['Meta Title Beranda', 'text', 'Catering Sehat di Medan | YummyTummyBelly Healthy'],
                'seo_home_description' => ['Meta Description Beranda', 'textarea', 'Catering sehat di Medan dengan menu diet, gain muscle, fat loss, dan menu harian bergizi. Pesan paket catering makanan sehat YummyTummyBelly Healthy via WhatsApp.'],
                'seo_packages_title' => ['Meta Title Paket', 'text', 'Paket Catering Sehat & Diet Medan'],
                'seo_packages_description' => ['Meta Description Paket', 'textarea', 'Bandingkan paket catering sehat YummyTummyBelly Healthy di Medan. Pilih paket sesuai kebutuhan diet, fat loss, atau gain muscle Anda.'],
                'seo_menus_title' => ['Meta Title Menu', 'text', 'Menu Makanan Sehat - Catering Healthy Food Medan'],
                'seo_menus_description' => ['Meta Description Menu', 'textarea', 'Katalog menu makanan sehat untuk gain muscle, fat loss, chronic disease meal, dan daily healthy meals. Healthy meal delivery di Medan.'],
                'seo_about_title' => ['Meta Title Tentang Kami', 'text', 'Tentang Kami - Catering Makanan Sehat Medan'],
                'seo_about_description' => ['Meta Description Tentang Kami', 'textarea', 'Kenali YummyTummyBelly Healthy, catering makanan sehat di Medan: visi, misi, nilai, dan legalitas usaha kami.'],
                'seo_contact_title' => ['Meta Title Kontak', 'text', 'Kontak & Pemesanan Catering Sehat Medan'],
                'seo_contact_description' => ['Meta Description Kontak', 'textarea', 'Hubungi YummyTummyBelly Healthy untuk pemesanan catering sehat dan catering diet di Medan melalui WhatsApp atau Instagram.'],
                'og_image' => ['Gambar Share (Open Graph)', 'image', null, 'Tampil saat link dibagikan di WhatsApp/sosial media. Ukuran ideal 1200x630.'],
                'price_range' => ['Kisaran Harga (Schema)', 'text', null, 'Contoh: Rp25.000 - Rp1.500.000'],
                'google_site_verification' => ['Kode Verifikasi Google Search Console', 'text', null, 'Isi hanya kode content dari meta tag verifikasi.'],
            ],
        ],
    ],

];
