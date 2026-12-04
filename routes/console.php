<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('app:create-admin', function () {
    $data = [
        'name' => $this->ask('Nama admin'),
        'email' => $this->ask('Email login'),
        'password' => $this->secret('Password (min. 8 karakter, huruf & angka)'),
    ];

    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:150', 'unique:users,email'],
        'password' => ['required', Password::min(8)->letters()->numbers()],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
    $user->is_admin = true;
    $user->save();

    $this->info("Akun admin {$user->email} berhasil dibuat.");

    return 0;
})->purpose('Membuat akun administrator panel CMS');

/*
 * Owner-provided package data (final revision, Dec 2026). Updates Paket A/B/C by name, or creates them when missing.
 * Only the fields below are written: photo, description, delivery text, menus and other fields stay as they are.
 */
Artisan::command('app:update-packages', function () {
    $common = ['price_unit' => 'meal', 'fruit_info' => 'Buah'];
    $packages = [
        'Paket A' => [
            'price' => 45000,
            'protein_options' => "Ayam\nSapi\nIkan\nUdang\nSalmon\nTelur\nTahu dan Tempe",
            'vegetable_info' => 'Sayuran organik', 'vegetable_note' => null, 'carb_info' => 'Karbohidrat beragam',
            'advantages' => "Sayuran organik\nKarbohidrat beragam\nBuah",
        ],
        'Paket B' => [
            'price' => 35000,
            'protein_options' => "Ayam\nSapi | 1 kali per minggu\nUdang\nTelur\nTahu dan Tempe",
            'vegetable_info' => 'Sayuran non-organik', 'vegetable_note' => 'Kualitas tetap dijaga', 'carb_info' => 'Karbohidrat beragam',
            'advantages' => "Sayuran non-organik, kualitas tetap dijaga\nKarbohidrat beragam\nBuah",
            'admin_note' => 'Pemilik menyebut Paket B memiliki 4 varian, sedangkan daftar protein memuat 5 pilihan. Jumlah varian tidak ditampilkan di website sampai dikonfirmasi.',
        ],
        'Paket C' => [
            'price' => 25000,
            'protein_options' => "Ayam\nIkan\nTahu dan Tempe\nTelur",
            'vegetable_info' => 'Sayuran', 'vegetable_note' => null, 'carb_info' => 'Karbohidrat',
            'advantages' => "Termasuk karbohidrat\nTermasuk sayuran\nTermasuk buah",
            'admin_note' => 'Pemilik menyebut Paket C memiliki 2 varian, sedangkan daftar protein memuat 4 pilihan. Jumlah varian tidak ditampilkan di website sampai dikonfirmasi.',
        ],
    ];

    $order = 0;
    foreach ($packages as $name => $data) {
        $package = \App\Models\Package::where('name', $name)->first();
        if ($package) {
            $package->update($common + $data);
            $this->line("Diperbarui: {$name}");
        } else {
            \App\Models\Package::create($common + $data + ['name' => $name, 'is_published' => true, 'is_highlighted' => false, 'sort_order' => $order]);
            $this->line("Dibuat: {$name}");
        }
        $order++;
    }
})->purpose('Isi/perbarui data Paket A, B, C dari pemilik bisnis (aman, tanpa menghapus data)');

/*
 * Owner-provided shipping rules (Dec 2026). Creates each rule only when no rule with the same name exists,
 * so changes made later in the admin panel are never overwritten. All start as "not yet confirmed".
 */
Artisan::command('app:delivery-policies', function () {
    $ids = \App\Models\Package::whereIn('name', ['Paket A', 'Paket B', 'Paket C'])->pluck('id', 'name');
    $policies = [
        ['name' => 'Gratis ongkir sekota Medan', 'description' => 'Pembelian paket Monthly dengan pilihan 1 meal atau 2 meal mendapatkan gratis ongkir untuk pengiriman di dalam kota Medan.',
            'purchase_types' => ['Monthly'], 'meal_options' => ['1 meal', '2 meal'], 'fee_type' => 'free', 'packages' => [],
            'admin_note' => 'Perlu konfirmasi: apakah berlaku juga untuk Paket C? (Paket C disebut tidak mendapatkan gratis ongkir.)'],
        ['name' => 'Paket A & B: gratis ongkir di bawah 7 km', 'description' => 'Pembelian Paket A dan Paket B, baik Weekly maupun Monthly, mendapatkan gratis ongkir jika jarak pengiriman di bawah radius 7 km.',
            'purchase_types' => ['Weekly', 'Monthly'], 'distance_condition' => 'below', 'distance_km' => 7, 'fee_type' => 'free', 'packages' => ['Paket A', 'Paket B'],
            'admin_note' => 'Perlu konfirmasi: apakah jarak tepat 7 km masih gratis?'],
        ['name' => 'Paket C: ongkir sesuai jarak', 'description' => 'Paket C tidak mendapatkan gratis ongkir. Biaya pengiriman disesuaikan dengan jarak.',
            'fee_type' => 'distance', 'packages' => ['Paket C'],
            'admin_note' => 'Perlu konfirmasi: bagaimana jika Paket C dibeli Monthly 1/2 meal (lihat kebijakan gratis ongkir sekota Medan)?'],
        ['name' => 'Pesan lebih dari 3 paket: gratis ongkir', 'description' => 'Pembelian lebih dari 3 paket mendapatkan gratis ongkir. Cocok untuk kebutuhan kost dan kantoran.',
            'min_packages' => 4, 'fee_type' => 'free', 'packages' => [],
            'admin_note' => 'Perlu konfirmasi: apakah berlaku untuk semua paket dan semua wilayah pengiriman?'],
        ['name' => 'Jarak lebih dari 7 km: Rp8.000/hari', 'description' => 'Pengantaran dengan jarak lebih dari 7 km dikenakan biaya Rp8.000 per hari.',
            'distance_condition' => 'above', 'distance_km' => 7, 'fee_type' => 'fixed', 'fee_amount' => 8000, 'fee_unit' => 'hari', 'packages' => [],
            'admin_note' => 'Perlu konfirmasi: apakah berlaku untuk semua paket? Jarak tepat 7 km masuk ketentuan mana?'],
    ];

    foreach ($policies as $order => $data) {
        if (\App\Models\DeliveryPolicy::where('name', $data['name'])->exists()) {
            $this->line("Sudah ada, tidak diubah: {$data['name']}");

            continue;
        }
        $packages = $data['packages'];
        unset($data['packages']);
        $policy = \App\Models\DeliveryPolicy::create($data + ['is_active' => true, 'is_confirmed' => false, 'sort_order' => $order]);
        $policy->packages()->sync(collect($packages)->map(fn ($name) => $ids[$name] ?? null)->filter()->values());
        $this->line("Dibuat: {$data['name']}");
    }
})->purpose('Isi kebijakan ongkir awal dari pemilik bisnis (tidak menimpa perubahan dari admin)');

/*
 * Creates the smaller copies (480w / 960w) for images uploaded before they were generated automatically.
 * Only adds files; the stored images themselves are read, never changed or removed.
 */
Artisan::command('app:image-variants', function (\App\Services\ImageService $images) {
    $disk = \Illuminate\Support\Facades\Storage::disk('uploads');
    $created = 0;
    $checked = 0;
    foreach ($disk->allFiles() as $path) {
        if (! str_ends_with($path, '.webp') || $images->isVariant($path)) {
            continue;
        }
        $checked++;
        $created += $images->generateVariants($path);
    }
    $this->info("{$checked} gambar diperiksa, {$created} ukuran kecil dibuat.");
})->purpose('Buat ukuran kecil (thumbnail) untuk gambar yang sudah diunggah, tanpa mengubah file aslinya');
