@extends('layouts.admin')

@section('page_title', 'Pengaturan Sistem')

@section('content')
    @php($slides = $slides ?? collect())

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">
            <strong>Perubahan belum disimpan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-building me-2 text-teal"></i>
                    Profil dan Tampilan Website
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.pengaturan.profile.update') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nama Aplikasi
                                </label>
                                <input type="text"
                                       name="nama_aplikasi"
                                       class="form-control"
                                       value="{{ old('nama_aplikasi', $settings->nama_aplikasi) }}"
                                       required>
                                <small class="text-muted">
                                    Tampil pada judul, sidebar, dan footer.
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nama Desa
                                </label>
                                <input type="text"
                                       name="nama_desa"
                                       class="form-control"
                                       value="{{ old('nama_desa', $settings->nama_desa) }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Kecamatan
                                </label>
                                <input type="text"
                                       name="kecamatan"
                                       class="form-control"
                                       value="{{ old('kecamatan', $settings->kecamatan) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Kabupaten
                                </label>
                                <input type="text"
                                       name="kabupaten"
                                       class="form-control"
                                       value="{{ old('kabupaten', $settings->kabupaten) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nama Kepala Desa
                                </label>
                                <input type="text"
                                       name="nama_kepala_desa"
                                       class="form-control"
                                       value="{{ old('nama_kepala_desa', $settings->nama_kepala_desa) }}"
                                       placeholder="Contoh: Nama Lengkap">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Ikon Bootstrap
                                </label>
                                <input type="text"
                                       name="icon_class"
                                       class="form-control"
                                       value="{{ old('icon_class', $settings->icon_class ?? 'bi-building') }}"
                                       placeholder="bi-building"
                                       pattern="bi-[a-z0-9-]+"
                                       required>
                                <small class="text-muted">
                                    Contoh: bi-building, bi-house-door, bi-heart-pulse.
                                </small>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-semibold">
                                    Subjudul Website
                                </label>
                                <input type="text"
                                       name="subjudul"
                                       class="form-control"
                                       value="{{ old('subjudul', $settings->subjudul) }}"
                                       placeholder="Sistem Informasi Data Terpadu...">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Profil / Deskripsi Desa
                                </label>
                                <textarea name="deskripsi_desa"
                                          class="form-control"
                                          rows="3"
                                          maxlength="2000"
                                          placeholder="Tulis profil singkat dan informasi umum desa...">{{ old('deskripsi_desa', $settings->deskripsi_desa) }}</textarea>
                                <small class="text-muted">
                                    Ditampilkan pada kartu profil desa di beranda.
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Alamat Kantor Desa
                                </label>
                                <input type="text"
                                       name="alamat_desa"
                                       class="form-control"
                                       value="{{ old('alamat_desa', $settings->alamat_desa) }}"
                                       maxlength="255"
                                       placeholder="Alamat kantor desa...">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jam Pelayanan
                                </label>
                                <input type="text"
                                       name="jam_pelayanan"
                                       class="form-control"
                                       value="{{ old('jam_pelayanan', $settings->jam_pelayanan) }}"
                                       maxlength="255"
                                       placeholder="Senin–Jumat, 08.00–15.00 WIB">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nomor Telepon Desa
                                </label>
                                <input type="text"
                                       name="telepon_desa"
                                       class="form-control"
                                       value="{{ old('telepon_desa', $settings->telepon_desa) }}"
                                       maxlength="30"
                                       placeholder="Contoh: (0283) 123456">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Email Desa
                                </label>
                                <input type="email"
                                       name="email_desa"
                                       class="form-control"
                                       value="{{ old('email_desa', $settings->email_desa) }}"
                                       maxlength="150"
                                       placeholder="desa@example.go.id">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Instagram Desa
                                </label>
                                <input type="url"
                                       name="instagram_url"
                                       class="form-control"
                                       value="{{ old('instagram_url', $settings->instagram_url) }}"
                                       maxlength="255"
                                       placeholder="https://instagram.com/akun_desa">
                                <small class="text-muted">
                                    Gunakan URL lengkap agar ikon dapat diklik.
                                </small>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Facebook Desa
                                </label>
                                <input type="url"
                                       name="facebook_url"
                                       class="form-control"
                                       value="{{ old('facebook_url', $settings->facebook_url) }}"
                                       maxlength="255"
                                       placeholder="https://facebook.com/halaman_desa">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Google Maps
                                </label>
                                <textarea name="maps_url"
                                          class="form-control"
                                          rows="3"
                                          maxlength="5000"
                                          placeholder="Tempel URL Google Maps atau kode iframe peta...">{{ old('maps_url', $settings->maps_url) }}</textarea>
                                <small class="text-muted">
                                    Bisa tempel URL biasa atau kode iframe. Paling akurat: Google Maps &gt; Bagikan &gt; Sematkan peta, lalu tempel seluruh kode iframe atau URL di dalam atribut <code>src</code>.
                                </small>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    Warna Utama
                                </label>
                                <input type="color"
                                       name="warna_utama"
                                       class="form-control form-control-color w-100"
                                       value="{{ old('warna_utama', $settings->warna_utama ?? '#004D40') }}"
                                       title="Pilih warna utama"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Logo Website
                                </label>
                                <input type="file"
                                       name="logo"
                                       class="form-control"
                                       accept=".png,.jpg,.jpeg,.webp,.svg">
                                <small class="text-muted">
                                    PNG/JPG/WEBP/SVG, maksimal 4 MB.
                                </small>

                                @if($settings->logo_path)
                                    <div class="mt-2 d-flex align-items-center gap-2">
                                        <img src="{{ asset($settings->logo_path) }}"
                                             alt="Logo saat ini"
                                             style="height: 70px; max-width: 120px; object-fit: contain;">
                                        <label class="form-check-label small">
                                            <input type="checkbox"
                                                   name="hapus_logo"
                                                   value="1"
                                                   class="form-check-input me-1">
                                            Hapus logo
                                        </label>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Favicon / Icon Browser
                                </label>
                                <input type="file"
                                       name="favicon"
                                       class="form-control"
                                       accept=".png,.jpg,.jpeg,.webp,.ico,.svg">
                                <small class="text-muted">
                                    Icon yang tampil pada tab browser, maksimal 2 MB.
                                </small>

                                @if($settings->favicon_path)
                                    <div class="mt-2 d-flex align-items-center gap-2">
                                        <img src="{{ asset($settings->favicon_path) }}"
                                             alt="Favicon saat ini"
                                             style="height: 40px; width: 40px; object-fit: contain;">
                                        <label class="form-check-label small">
                                            <input type="checkbox"
                                                   name="hapus_favicon"
                                                   value="1"
                                                   class="form-check-input me-1">
                                            Hapus favicon
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-3">
                            <button type="submit"
                                    class="btn btn-primary bg-teal border-0">
                                <i class="bi bi-save me-1"></i>
                                Simpan Pengaturan Tampilan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-eye me-2 text-teal"></i>
                    Pratinjau Identitas
                </div>
                <div class="card-body text-center">
                    @if($settings->logo_path)
                        <img src="{{ asset($settings->logo_path) }}"
                             alt="Logo"
                             style="height: 90px; max-width: 150px; object-fit: contain;"
                             class="mb-3">
                    @else
                        <i class="bi {{ $settings->icon_class ?? 'bi-building' }} display-4 text-teal"></i>
                    @endif
                    <h4 class="fw-bold mb-1">
                        {{ $settings->nama_aplikasi }}
                    </h4>
                    <div class="text-muted">
                        Administrator {{ $settings->nama_desa }}
                    </div>
                    <small class="text-muted d-block mt-2">
                        {{ $settings->subjudul }}
                    </small>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-shield-lock me-2 text-warning"></i>
                    Pengaturan Keamanan Akun
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pengaturan.security.update') }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Username Saat Ini
                            </label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ Auth::user()->username ?? 'admin_desa' }}"
                                   disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password Baru
                            </label>
                            <input type="password"
                                   name="password_baru"
                                   class="form-control"
                                   minlength="8"
                                   placeholder="Minimal 8 karakter"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password"
                                   name="password_baru_confirmation"
                                   class="form-control"
                                   minlength="8"
                                   placeholder="Ulangi password baru"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-warning text-dark border-0">
                            <i class="bi bi-key me-1"></i>
                            Update Keamanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
                <i class="bi bi-images me-2 text-teal"></i>
                Carousel Foto Beranda
                <div class="small text-muted fw-normal mt-1">
                    Kelola foto kegiatan, layanan, atau informasi visual desa yang tampil di halaman beranda.
                </div>
            </div>
            <span class="badge bg-light text-dark border">{{ $slides->count() }} foto tersimpan</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.pengaturan.slide.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Foto Carousel</label>
                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp"
                               required>
                        <small class="text-muted">JPG/PNG/WEBP, maksimal 5 MB.</small>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Judul</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               maxlength="150"
                               placeholder="Contoh: Pelayanan Desa">
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <input type="text"
                               name="deskripsi"
                               class="form-control"
                               maxlength="1000"
                               placeholder="Keterangan foto...">
                    </div>
                    <div class="col-lg-1">
                        <label class="form-label fw-semibold">Urutan</label>
                        <input type="number"
                               name="urutan"
                               class="form-control"
                               min="0"
                               value="0">
                    </div>
                    <div class="col-lg-2">
                        <div class="form-check mb-2">
                            <input type="hidden" name="aktif" value="0">
                            <input type="checkbox"
                                   name="aktif"
                                   value="1"
                                   class="form-check-input"
                                   id="slideAktifBaru"
                                   checked>
                            <label class="form-check-label" for="slideAktifBaru">Tampilkan di beranda</label>
                        </div>
                        <button type="submit" class="btn btn-success bg-teal border-0 w-100">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Foto
                        </button>
                    </div>
                </div>
            </form>

            <hr class="my-4">

            @if($slides->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="bi bi-images fs-1 d-block mb-2"></i>
                    Belum ada foto carousel. Tambahkan foto pertama untuk mempercantik beranda.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="90">Foto</th>
                                <th>Informasi</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($slides as $slide)
                                <tr>
                                    <td>
                                        <img src="{{ asset($slide->gambar_path) }}"
                                             alt="{{ $slide->judul ?: 'Foto carousel' }}"
                                             class="rounded-3 border"
                                             style="width: 76px; height: 52px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $slide->judul ?: 'Tanpa judul' }}</div>
                                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($slide->deskripsi ?: 'Tanpa deskripsi', 90) }}</div>
                                    </td>
                                    <td>{{ $slide->urutan }}</td>
                                    <td>
                                        @if($slide->aktif)
                                            <span class="badge bg-success">Tampil</span>
                                        @else
                                            <span class="badge bg-secondary">Disembunyikan</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditSlide{{ $slide->id_slide }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('admin.pengaturan.slide.destroy', $slide->id_slide) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus foto carousel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @foreach($slides as $slide)
                    <div class="modal fade"
                         id="modalEditSlide{{ $slide->id_slide }}"
                         tabindex="-1"
                         aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('admin.pengaturan.slide.update', $slide->id_slide) }}"
                                  method="POST"
                                  enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Foto Carousel</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-5">
                                                <label class="form-label fw-semibold">Ganti Foto (opsional)</label>
                                                <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                                <img src="{{ asset($slide->gambar_path) }}" alt="Foto saat ini" class="rounded-3 border mt-3 w-100" style="height: 150px; object-fit: cover;">
                                            </div>
                                            <div class="col-md-7">
                                                <label class="form-label fw-semibold">Judul</label>
                                                <input type="text" name="judul" class="form-control mb-3" maxlength="150" value="{{ $slide->judul }}">
                                                <label class="form-label fw-semibold">Deskripsi Singkat</label>
                                                <textarea name="deskripsi" class="form-control mb-3" rows="3" maxlength="1000">{{ $slide->deskripsi }}</textarea>
                                                <div class="row g-3 align-items-end">
                                                    <div class="col-sm-4">
                                                        <label class="form-label fw-semibold">Urutan</label>
                                                        <input type="number" name="urutan" class="form-control" min="0" value="{{ $slide->urutan }}">
                                                    </div>
                                                    <div class="col-sm-8">
                                                        <div class="form-check">
                                                            <input type="hidden" name="aktif" value="0">
                                                            <input type="checkbox" name="aktif" value="1" class="form-check-input" id="slideAktif{{ $slide->id_slide }}" @checked($slide->aktif)>
                                                            <label class="form-check-label" for="slideAktif{{ $slide->id_slide }}">Tampilkan di beranda</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary bg-teal border-0"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
