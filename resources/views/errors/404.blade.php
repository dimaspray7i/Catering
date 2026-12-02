<x-layouts.app title="Halaman tidak ditemukan" :noindex="true">
    <section class="section">
        <div class="container">
            <div class="empty-state">
                <span class="icon-circle"><x-icon name="search" /></span>
                <h1 class="h3-size">Halaman tidak ditemukan</h1>
                <p>Halaman yang Anda cari mungkin sudah dipindahkan atau tidak tersedia lagi.</p>
                <div class="btn-group btn-group--center">
                    <a href="{{ route('home') }}" class="btn btn--primary">Kembali ke Beranda</a>
                    <a href="{{ route('packages.index') }}" class="btn btn--outline">Lihat Paket Catering</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
