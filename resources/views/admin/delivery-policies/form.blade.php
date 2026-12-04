@php
    $editing = $policy->exists;
    $selectedPackages = array_map('intval', (array) old('package_ids', $policy->packages->pluck('id')->all()));
    $selectedTypes = (array) old('purchase_types', $policy->purchase_types ?? []);
    $selectedMeals = (array) old('meal_options', $policy->meal_options ?? []);
@endphp
<x-layouts.admin :title="$editing ? 'Edit Kebijakan Ongkir' : 'Tambah Kebijakan Ongkir'">
    <div class="page-head">
        <div>
            <h1>{{ $editing ? 'Edit Kebijakan Ongkir' : 'Tambah Kebijakan Ongkir' }}</h1>
            <p>Isi hanya kondisi yang memang berlaku. Kolom kosong berarti tidak dibatasi dan tidak ditampilkan.</p>
        </div>
        <a href="{{ route('admin.delivery-policies.index') }}" class="btn btn--light">Kembali</a>
    </div>

    <form method="post" action="{{ $editing ? route('admin.delivery-policies.update', $policy) : route('admin.delivery-policies.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Isi Kebijakan</h2>
                    <x-admin.field name="name" label="Nama Kebijakan" :value="$policy->name" required maxlength="150" placeholder="Contoh: Gratis ongkir sekota Medan" />
                    <x-admin.field name="description" label="Deskripsi" type="textarea" rows="3" :value="$policy->description" maxlength="2000" help="Tampil di website. Tulis dengan bahasa sederhana sesuai ketentuan dari pemilik." />
                </section>

                <section class="card card__body fields">
                    <h2>Berlaku Untuk</h2>
                    <div @class(['field', 'has-error' => $errors->has('package_ids') || $errors->has('package_ids.*')])>
                        <span class="label">Paket yang berlaku</span>
                        @if ($packages->isNotEmpty())
                            <div class="check-inline-group">
                                @foreach ($packages as $package)
                                    <label class="check-inline"><input type="checkbox" name="package_ids[]" value="{{ $package->id }}" @checked(in_array($package->id, $selectedPackages, true))> {{ $package->name }}@unless ($package->is_published) <small>(draft)</small>@endunless</label>
                                @endforeach
                            </div>
                        @endif
                        <div class="help">Kosongkan jika ketentuan tidak menyebut paket tertentu.</div>
                        @error('package_ids.*')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="fields fields--2">
                        <div @class(['field', 'has-error' => $errors->has('purchase_types.*')])>
                            <span class="label">Jenis pembelian</span>
                            <div class="check-inline-group">
                                @forelse ($purchaseOptions as $option)
                                    <label class="check-inline"><input type="checkbox" name="purchase_types[]" value="{{ $option }}" @checked(in_array($option, $selectedTypes, true))> {{ $option }}</label>
                                @empty
                                    <span class="cell-empty">Atur pilihan di Konten Website, tab Pengiriman & Ongkir.</span>
                                @endforelse
                            </div>
                            @error('purchase_types.*')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div @class(['field', 'has-error' => $errors->has('meal_options.*')])>
                            <span class="label">Pilihan jumlah meal</span>
                            <div class="check-inline-group">
                                @forelse ($mealOptions as $option)
                                    <label class="check-inline"><input type="checkbox" name="meal_options[]" value="{{ $option }}" @checked(in_array($option, $selectedMeals, true))> {{ $option }}</label>
                                @empty
                                    <span class="cell-empty">Atur pilihan di Konten Website, tab Pengiriman & Ongkir.</span>
                                @endforelse
                            </div>
                            @error('meal_options.*')<div class="error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="fields fields--2">
                        <x-admin.field name="distance_condition" label="Kondisi jarak" type="select" :value="$policy->distance_condition" :options="\App\Models\DeliveryPolicy::DISTANCE_CONDITIONS">
                            <option value="">Tidak dibatasi jarak</option>
                        </x-admin.field>
                        <x-admin.field name="distance_km" label="Batas jarak (km)" type="number" min="0" max="999" step="0.1" :value="$policy->distance_km" placeholder="Contoh: 7" />
                    </div>
                    <x-admin.field name="min_packages" label="Minimum jumlah paket" type="number" min="1" max="999" :value="$policy->min_packages" help="Mis. 4 untuk ketentuan 'lebih dari 3 paket'. Kosongkan jika tidak ada minimum." />
                </section>

                <section class="card card__body fields">
                    <h2>Ongkir</h2>
                    <x-admin.field name="fee_type" label="Jenis ongkir" type="select" required :value="$policy->fee_type" :options="\App\Models\DeliveryPolicy::FEE_TYPES" />
                    <div class="fields fields--2">
                        <x-admin.field name="fee_amount" label="Nominal ongkir" type="number" min="0" step="500" prefix="Rp" :value="$policy->fee_amount" help="Hanya untuk jenis Biaya tetap." />
                        <x-admin.field name="fee_unit" label="Satuan" :value="$policy->fee_unit" maxlength="30" placeholder="Contoh: hari" />
                    </div>
                </section>
            </div>

            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Publikasi</h2>
                    <x-admin.toggle name="is_active" label="Kebijakan aktif" help="Nonaktifkan untuk menyembunyikan tanpa menghapus." :checked="$policy->is_active" />
                    <x-admin.toggle name="is_confirmed" label="Sudah dikonfirmasi pemilik" help="Jika belum, website menampilkan keterangan bahwa detail dikonfirmasi saat pemesanan." :checked="$policy->is_confirmed" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$policy->sort_order ?? 0" help="Angka kecil tampil lebih dulu." />
                </section>
                <section class="card card__body fields">
                    <h2>Catatan Internal</h2>
                    <x-admin.field name="admin_note" label="Catatan untuk admin" type="textarea" rows="5" :value="$policy->admin_note" maxlength="2000" help="Tidak tampil di website. Mis. pertanyaan yang belum dijawab pemilik." />
                </section>
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.delivery-policies.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan Kebijakan</button>
        </div>
    </form>
</x-layouts.admin>
