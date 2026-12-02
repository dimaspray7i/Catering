<x-layouts.admin title="Akun Saya">
    <div class="page-head">
        <div>
            <h1>Akun Saya</h1>
            <p>Perbarui nama, email login, atau password.</p>
        </div>
    </div>

    <form method="post" action="{{ route('admin.account.update') }}" class="card card__body fields narrow">
        @csrf
        @method('PUT')
        <x-admin.field name="name" label="Nama" :value="$user->name" required maxlength="100" />
        <x-admin.field name="email" label="Email Login" type="email" :value="$user->email" required autocomplete="username" />
        <div class="fields fields--2">
            <x-admin.field name="password" label="Password Baru" type="password" autocomplete="new-password" help="Kosongkan jika tidak diganti. Min. 8 karakter, huruf & angka." />
            <x-admin.field name="password_confirmation" label="Ulangi Password Baru" type="password" autocomplete="new-password" />
        </div>
        <x-admin.field name="current_password" label="Password Saat Ini" type="password" required autocomplete="current-password" help="Wajib diisi untuk menyimpan perubahan." />
        <div><button type="submit" class="btn btn--primary">Simpan Perubahan</button></div>
    </form>
</x-layouts.admin>
