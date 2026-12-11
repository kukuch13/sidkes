@extends('layouts.app')
@php($settings = $siteSettings ?? null)
@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        @if($settings?->logo_path)
                            <img src="{{ asset($settings->logo_path) }}"
                                 alt="Logo {{ $settings->nama_desa ?? 'Desa' }}"
                                 width="80"
                                 height="80"
                                 class="mb-3"
                                 style="object-fit: contain;">
                        @else
                            <img src="{{ asset('img/logo.png') }}"
                                 alt="Logo {{ $settings->nama_aplikasi ?? 'SIDKES' }}"
                                 width="80"
                                 class="mb-3">
                        @endif
                        <h3 class="fw-bold text-teal">
                            Login {{ $settings->nama_aplikasi ?? 'SIDKES' }}
                        </h3>
                        <p class="text-muted">
                            {{ $settings->subjudul
                                ?? 'Masuk menggunakan akun yang telah diberikan oleh admin desa.' }}
                        </p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ url('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Masukkan username" autocomplete="username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-success bg-teal w-100 py-2">Masuk ke Sistem</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
