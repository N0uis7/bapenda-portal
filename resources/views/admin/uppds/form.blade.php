@extends('layouts.admin')

@section('title', $uppd->exists ? 'Edit UPPD' : 'Tambah UPPD')
@section('page-title', $uppd->exists ? 'Edit Data Unit UPPD' : 'Tambah Unit UPPD Baru')

@section('content')
    <div class="card-admin p-4">
        <form action="{{ $uppd->exists ? route('admin.uppds.update', $uppd) : route('admin.uppds.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($uppd->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kode UPPD <span class="text-danger">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $uppd->code) }}" class="form-control" placeholder="UPPD-BJM1" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Nama Unit Pelayanan <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $uppd->name) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kabupaten / Kota <span class="text-danger">*</span></label>
                    <input type="text" name="regency" value="{{ old('regency', $uppd->regency) }}" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="address" rows="2" class="form-control" required>{{ old('address', $uppd->address) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $uppd->phone) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Email Unit</label>
                    <input type="email" name="email" value="{{ old('email', $uppd->email) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status Operasional <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status', $uppd->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $uppd->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                    <input type="text" name="operational_hours" value="{{ old('operational_hours', $uppd->operational_hours ?: 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA') }}" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Jenis Layanan (pisahkan dengan koma)</label>
                    <input type="text" name="services" value="{{ old('services', $uppd->services) }}" class="form-control" placeholder="Samsat Induk, Samsat Keliling, Kedai Samsat, Galuh Samsat">
                </div>
                <div class="col-md-12">
                    <label for="maps_url" class="form-label small fw-semibold">Tautan Google Maps (Opsional)</label>
                    <input id="maps_url" type="url" name="maps_url" value="{{ old('maps_url', $uppd->maps_url) }}" class="form-control" placeholder="https://www.google.com/maps/search/?api=1&query=...">
                    <div class="form-text">Jika dikosongkan, sistem otomatis menggunakan pencarian Google Maps berdasarkan nama dan alamat UPPD.</div>
                </div>

                <div class="col-12 pt-2">
                    <hr class="my-2">
                    <h6 class="fw-bold mb-1">Media &amp; Dokumen Resmi UPPD</h6>
                    <p class="small text-muted mb-3">Unggah gambar terpisah untuk Maklumat/Standar Pelayanan, Poster Layanan Unggulan, dan Foto Sarana Prasarana. Sistem otomatis menyesuaikan rasio dan resolusi saat disimpan.</p>
                    <div class="row g-4">
                        <div class="col-md-4">
                            @include('admin.partials.image-upload-preview', [
                                'name' => 'maklumat_image',
                                'label' => 'Maklumat & Standar Pelayanan (Maklumat, IKM, Alur)',
                                'required' => false,
                                'ratio' => '3 / 4',
                                'fit' => 'contain-white',
                                'maxWidth' => '210px',
                                'currentUrl' => $uppd->maklumat_image_url,
                                'helper' => 'Ukuran otomatis disesuaikan ke rasio 3:4 (900 x 1200 px) tanpa memotong teks dokumen.',
                            ])
                        </div>
                        <div class="col-md-4">
                            @include('admin.partials.image-upload-preview', [
                                'name' => 'layanan_unggulan_image',
                                'label' => 'Poster Layanan Unggulan',
                                'required' => false,
                                'ratio' => '3 / 4',
                                'fit' => 'contain-white',
                                'maxWidth' => '210px',
                                'currentUrl' => $uppd->layanan_unggulan_image_url,
                                'helper' => 'Ukuran otomatis disesuaikan ke rasio 3:4 (900 x 1200 px) tanpa memotong teks poster.',
                            ])
                        </div>
                        <div class="col-md-4">
                            @include('admin.partials.image-upload-preview', [
                                'name' => 'sarana_prasarana_image',
                                'label' => 'Foto Sarana Prasarana UPPD',
                                'required' => false,
                                'ratio' => '16 / 10',
                                'fit' => 'cover-center',
                                'maxWidth' => '280px',
                                'currentUrl' => $uppd->sarana_prasarana_image_url,
                                'helper' => 'Ukuran otomatis disesuaikan ke rasio 16:10 (1200 x 750 px) secara proporsional.',
                            ])
                        </div>
                    </div>
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('admin.uppds.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
