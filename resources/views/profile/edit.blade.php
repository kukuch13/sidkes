@extends($layout)

@section('page_title', 'Profil Saya')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Perubahan belum disimpan:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-person-gear me-2 text-teal"></i>
                    Ubah Profil Akun
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-7">
                                <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" maxlength="150" required>
                            </div>
                            <div class="col-md-5">
                                <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                                <input type="text" id="username" name="username" class="form-control" value="{{ old('username', $user->username) }}" maxlength="50" required>
                            </div>
                            <div class="col-md-7">
                                <label for="foto" class="form-label fw-semibold">Foto Profil</label>
                                <input type="file" id="foto" name="foto" class="form-control" accept=".png,.jpg,.jpeg,.webp">
                                <small class="text-muted">PNG/JPG/WEBP, maksimal 4 MB.</small>
                                @if($user->foto_path)
                                    <div class="form-check mt-2">
                                        <input type="checkbox" id="hapus_foto" name="hapus_foto" value="1" class="form-check-input">
                                        <label for="hapus_foto" class="form-check-label">Hapus foto saat ini</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-5 d-flex align-items-center">
                                @if($user->foto_path)
                                    <img src="{{ asset($user->foto_path) }}" alt="Foto profil" class="rounded-circle shadow-sm" width="92" height="92" style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-teal text-white d-flex align-items-center justify-content-center fw-bold fs-2" style="width: 92px; height: 92px;">
                                        {{ strtoupper(substr($user->nama_tampilan, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-1"><i class="bi bi-key me-2 text-warning"></i>Password</h6>
                        <small class="text-muted d-block mb-3">Kosongkan jika password tidak ingin diubah.</small>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password_baru" class="form-label fw-semibold">Password Baru</label>
                                <input type="password" id="password_baru" name="password_baru" class="form-control" minlength="8" placeholder="Minimal 8 karakter">
                            </div>
                            <div class="col-md-6">
                                <label for="password_baru_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" class="form-control" minlength="8" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary bg-teal border-0 mt-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold py-3">Informasi Akun</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Hak Akses</span>
                        <span class="badge bg-teal">{{ strtoupper($user->role) }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Username</span>
                        <strong>{{ $user->username }}</strong>
                    </div>
                    @if($user->pengurus)
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Wilayah</span>
                            <strong>{{ $user->pengurus->kode_wilayah }}</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
