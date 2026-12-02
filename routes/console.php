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
 * Owner-provided package data (revision Dec 2026). Updates Paket A/B/C by name, or creates them when missing.
 * Only the fields below are written: photo, description, menus and other fields stay as they are.
 */
Artisan::command('app:update-packages', function () {
    $common = ['price_unit' => 'meal', 'fruit_info' => 'Buah'];
    $abDelivery = 'Gratis ongkir untuk jarak di bawah 7 km (weekly maupun monthly). Lebih dari 7 km dikenakan Rp8.000 per hari.';
    $packages = [
        'Paket A' => ['price' => 45000, 'protein_options' => "Ayam\nSapi\nIkan\nUdang\nSalmon\nTelur\nTahu & tempe", 'vegetable_info' => 'Sayuran organik', 'carb_info' => 'Pilihan karbohidrat yang beragam', 'delivery_info' => $abDelivery],
        'Paket B' => ['price' => 35000, 'protein_options' => "Ayam\nSapi (1x per minggu)\nUdang\nTelur\nTahu\nTempe", 'vegetable_info' => 'Sayuran non-organik dengan kualitas tetap dijaga', 'carb_info' => 'Pilihan karbohidrat yang beragam', 'delivery_info' => $abDelivery],
        'Paket C' => ['price' => 25000, 'protein_options' => "Ayam\nIkan\nTahu\nTempe\nTelur", 'vegetable_info' => 'Sayur', 'carb_info' => 'Karbohidrat', 'delivery_info' => 'Tidak termasuk gratis ongkir. Biaya pengiriman disesuaikan dengan jarak.'],
    ];

    $order = 0;
    foreach ($packages as $name => $data) {
        $package = \App\Models\Package::where('name', $name)->first();
        if ($package) {
            $package->update($common + $data);
            $this->line("Diperbarui: {$name}".($package->duration || $package->portion ? ' (cek kolom durasi/porsi lama di admin)' : ''));
        } else {
            \App\Models\Package::create($common + $data + ['name' => $name, 'is_published' => true, 'is_highlighted' => false, 'sort_order' => $order]);
            $this->line("Dibuat: {$name}");
        }
        $order++;
    }
})->purpose('Isi/perbarui data Paket A, B, C dari pemilik bisnis (aman, tanpa menghapus data)');
