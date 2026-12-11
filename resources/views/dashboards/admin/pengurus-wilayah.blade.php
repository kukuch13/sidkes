@extends('layouts.admin')

@section('page_title', 'Master Ketua RT / RW')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa isian berikut:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="mb-1 fw-bold">Master Data Ketua RT / Ketua RW</h5>
                <small class="text-muted">Kelola pengurus wilayah, username, dan password login Ketua RT/RW.</small>
            </div>
            <button type="button" class="btn btn-primary bg-teal border-0" onclick="openPengurusModal()">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data
            </button>
        </div>

        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('admin.pengurus-wilayah') }}" class="row g-2 align-items-end">
                <div class="col-lg-5">
                    <label for="search" class="form-label small fw-semibold">Cari data</label>
                    <input type="search" id="search" name="search" value="{{ $search }}" class="form-control" placeholder="Nama ketua, nomor wilayah, NIK, atau no. HP">
                </div>
                <div class="col-sm-3 col-lg-2">
                    <label for="jenis" class="form-label small fw-semibold">Jenis</label>
                    <select id="jenis" name="jenis" class="form-select">
                        <option value="">Semua</option>
                        <option value="RT" @selected($jenis === 'RT')>RT</option>
                        <option value="RW" @selected($jenis === 'RW')>RW</option>
                    </select>
                </div>
                <div class="col-sm-3 col-lg-2">
                    <label for="status" class="form-label small fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua</option>
                        <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
                        <option value="Nonaktif" @selected($status === 'Nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('admin.pengurus-wilayah') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Wilayah</th>
                        <th>Nama Ketua</th>
                        <th>Akun Login</th>
                        <th>NIK</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengurus as $index => $item)
                        <tr>
                            <td class="ps-3">{{ $pengurus->firstItem() + $index }}</td>
                            <td>
                                <span class="badge {{ $item->jenis === 'RT' ? 'bg-primary' : 'bg-info text-dark' }}">
                                    {{ $item->kode_wilayah }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_ketua }}</div>
                                @if($item->alamat)
                                    <small class="text-muted">{{ $item->alamat }}</small>
                                @endif
                            </td>
                            <td>
                                @if($item->user)
                                    <div class="fw-semibold">{{ $item->user->username }}</div>
                                    <span class="badge bg-success">Login {{ strtoupper($item->user->role) }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum ada akun</span>
                                @endif
                            </td>
                            <td>{{ $item->nik ?: '-' }}</td>
                            <td>{{ $item->no_hp ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $item->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary me-1"
                                        data-pengurus-action="edit"
                                        data-pengurus="{{ base64_encode($item->toJson()) }}"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @if($item->user)
                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning me-1"
                                            data-pengurus-action="reset-password"
                                            data-pengurus="{{ base64_encode($item->toJson()) }}"
                                            title="Reset password">
                                        <i class="bi bi-key"></i>
                                    </button>
                                @endif
                                <form method="POST" action="{{ route('admin.pengurus-wilayah.destroy', $item->id_pengurus) }}" class="d-inline" onsubmit="return confirm('Hapus data Ketua RT/RW ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-person-badge fs-2 d-block mb-2"></i>
                                Belum ada master data Ketua RT/RW.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengurus->hasPages())
            <div class="card-footer bg-white">
                {{ $pengurus->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="pengurusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form id="pengurusForm" method="POST" action="{{ route('admin.pengurus-wilayah.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="pengurusMethod" value="">
                    <div class="modal-header bg-teal text-white">
                        <h5 class="modal-title" id="pengurusModalTitle">Tambah Ketua RT / RW</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="pengurusJenis" class="form-label fw-semibold">Jenis Wilayah <span class="text-danger">*</span></label>
                                <select name="jenis" id="pengurusJenis" class="form-select" required>
                                    <option value="RT">RT</option>
                                    <option value="RW">RW</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="pengurusNomor" class="form-label fw-semibold">Nomor <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_wilayah" id="pengurusNomor" class="form-control" maxlength="20" placeholder="Contoh: 01" required>
                            </div>
                            <div class="col-md-4">
                                <label for="pengurusStatus" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select name="status" id="pengurusStatus" class="form-select" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-7">
                                <label for="pengurusNama" class="form-label fw-semibold">Nama Ketua <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ketua" id="pengurusNama" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-5">
                                <label for="pengurusNik" class="form-label fw-semibold">NIK</label>
                                <input type="text" name="nik" id="pengurusNik" class="form-control" inputmode="numeric" maxlength="16">
                            </div>
                            <div class="col-md-6">
                                <label for="pengurusUsername" class="form-label fw-semibold">Username Login <span class="text-danger">*</span></label>
                                <input type="text" name="username" id="pengurusUsername" class="form-control" maxlength="50" placeholder="Contoh: ketua_rt01" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pengurusPassword" class="form-label fw-semibold">Password Login</label>
                                <input type="password" name="password" id="pengurusPassword" class="form-control" minlength="8" placeholder="Minimal 8 karakter">
                                <small class="text-muted">Wajib diisi saat membuat akun baru; kosongkan saat edit jika tidak mengubahnya.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="pengurusPasswordConfirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="pengurusPasswordConfirmation" class="form-control" minlength="8" placeholder="Ulangi password">
                            </div>
                            <div class="col-md-5">
                                <label for="pengurusHp" class="form-label fw-semibold">No. HP</label>
                                <input type="text" name="no_hp" id="pengurusHp" class="form-control" maxlength="20" placeholder="Contoh: 0812...">
                            </div>
                            <div class="col-md-7">
                                <label for="pengurusAlamat" class="form-label fw-semibold">Alamat</label>
                                <input type="text" name="alamat" id="pengurusAlamat" class="form-control" maxlength="255">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary bg-teal border-0"><i class="bi bi-save me-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form id="resetPasswordForm" method="POST" action="">
                    @csrf
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title"><i class="bi bi-key me-2"></i>Reset Password Ketua RT/RW</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted">Atur password baru untuk akun <strong id="resetPasswordUsername"></strong>.</p>
                        <label for="password_baru" class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password_baru" id="resetPasswordValue" class="form-control" minlength="8" required>
                        <label for="password_baru_confirmation" class="form-label fw-semibold mt-3">Konfirmasi Password Baru</label>
                        <input type="password" name="password_baru_confirmation" id="resetPasswordConfirmation" class="form-control" minlength="8" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning"><i class="bi bi-key me-1"></i> Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="pengurus-config"
         data-store-url="{{ route('admin.pengurus-wilayah.store') }}"
         data-base-url="{{ url('dashboard/admin/ketua-rt-rw') }}"
         hidden></div>
@endsection

@push('scripts')
    <script>
        const pengurusModalElement = document.getElementById('pengurusModal');
        const pengurusModal = new bootstrap.Modal(pengurusModalElement);
        const resetPasswordModal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
        const pengurusConfig = document.getElementById('pengurus-config');
        const pengurusStoreUrl = pengurusConfig?.dataset.storeUrl || '';
        const pengurusBaseUrl = pengurusConfig?.dataset.baseUrl || '';

        const decodePengurus = (encoded) => {
            try {
                return JSON.parse(atob(encoded || ''));
            } catch (error) {
                return {};
            }
        };

        document.querySelectorAll('[data-pengurus-action="edit"]').forEach((button) => {
            button.addEventListener('click', () => {
                editPengurus(decodePengurus(button.dataset.pengurus));
            });
        });

        document.querySelectorAll('[data-pengurus-action="reset-password"]').forEach((button) => {
            button.addEventListener('click', () => {
                openResetPassword(decodePengurus(button.dataset.pengurus));
            });
        });

        function openPengurusModal() {
            const form = document.getElementById('pengurusForm');
            form.reset();
            form.action = pengurusStoreUrl;
            document.getElementById('pengurusMethod').value = '';
            document.getElementById('pengurusModalTitle').textContent = 'Tambah Ketua RT / RW';
            document.getElementById('pengurusJenis').value = 'RT';
            document.getElementById('pengurusStatus').value = 'Aktif';
            pengurusModal.show();
        }

        function editPengurus(item) {
            const form = document.getElementById('pengurusForm');
            form.action = pengurusBaseUrl + '/' + item.id_pengurus;
            document.getElementById('pengurusMethod').value = 'PUT';
            document.getElementById('pengurusModalTitle').textContent = 'Edit Ketua RT / RW';
            document.getElementById('pengurusJenis').value = item.jenis || 'RT';
            document.getElementById('pengurusNomor').value = item.nomor_wilayah || '';
            document.getElementById('pengurusNama').value = item.nama_ketua || '';
            document.getElementById('pengurusNik').value = item.nik || '';
            document.getElementById('pengurusUsername').value = item.user?.username || '';
            document.getElementById('pengurusPassword').value = '';
            document.getElementById('pengurusPasswordConfirmation').value = '';
            document.getElementById('pengurusHp').value = item.no_hp || '';
            document.getElementById('pengurusAlamat').value = item.alamat || '';
            document.getElementById('pengurusStatus').value = item.status || 'Aktif';
            pengurusModal.show();
        }

        function openResetPassword(item) {
            if (!item.user) {
                alert('Data ini belum memiliki akun login.');
                return;
            }

            document.getElementById('resetPasswordForm').action = pengurusBaseUrl + '/' + item.id_pengurus + '/reset-password';
            document.getElementById('resetPasswordUsername').textContent = item.user.username;
            document.getElementById('resetPasswordValue').value = '';
            document.getElementById('resetPasswordConfirmation').value = '';
            resetPasswordModal.show();
        }
    </script>
@endpush
