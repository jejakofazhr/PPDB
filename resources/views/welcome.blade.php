@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row align-items-center mb-5 py-5">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold mb-2">PPDB</h1>
            <h2 class="display-4 fw-bold ">SDIT INSAN MULIA BANYUMAS</h2>
            <p class="lead mb-4">Sistem Penerimaan Peserta Didik Baru tahun ajaran 2025/2026. Daftarkan anak Anda sekarang dan buka jalan menuju masa depan yang penuh berkah!</p>
            <div class="d-flex gap-3">
                @auth
                    @if(Auth::user()->isStudent())
                        <a href="{{ route('student.dashboard') }}" class="btn btn-primary btn-lg">Dashboard Siswa</a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-lg">Dashboard Admin</a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn btn-secondary btn-lg">Daftar Sekarang</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Login</a>
                @endauth
            </div>
        </div>
        <div class="col-md-6">
            <img src="{{ asset('image/banner.png') }}" alt="PPDB MAIN" class="img-fluid rounded shadow">
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <img src="{{ asset('image/akun.png') }}" alt="Step 1 icon with number one in green circle" class="rounded-circle" height="80" width="80">
                    </div>
                    <h5 class="card-title">Registrasi Akun</h5>
                    <p class="card-text">Buat akun dengan email dan membuat kata sandi Anda.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <img src="{{ asset('image/form.png') }}" alt="Step 2 icon with number two in green circle" class="rounded-circle" height="80" width="80">
                    </div>
                    <h5 class="card-title">Isi Formulir</h5>
                    <p class="card-text">Lengkapi formulir pendaftaran beserta data diri dan upload dokumen yang diperlukan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <img src="{{ asset('image/pengumuman.png') }}" alt="Step 3 icon with number three in green circle" class="rounded-circle" height="80" width="80">
                    </div>
                    <h5 class="card-title">Verifikasi</h5>
                    <p class="card-text">Tunggu verifikasi dari admin dan lihat status pendaftaran Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Persyaratan Section -->
    <div class="card mb-5">
        <div class="card-header">
            <h4 class="mb-0">Persyaratan Pendaftaran</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-success">Dokumen yang Diperlukan:</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">✓ Foto diri terbaru ukuran 3x4</li>
                        <li class="mb-2">✓ Fotokopi KTP atau Kartu Pelajar</li>
                        <li class="mb-2">✓ Fotokopi Ijazah SMP/sederajat</li>
                        <li class="mb-2">✓ Format file: JPG, PNG, atau PDF</li>
                        <li class="mb-2">✓ Ukuran maksimal: 2MB per file</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-success">Jurusan yang Tersedia:</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">🔬 IPA (Ilmu Pengetahuan Alam)</li>
                        <li class="mb-2">📚 IPS (Ilmu Pengetahuan Sosial)</li>
                        <li class="mb-2">🌐 Bahasa</li>
                    </ul>
                    <div class="alert alert-info mt-3">
                        <strong>Catatan:</strong> Pastikan semua data yang diisi benar dan sesuai dengan dokumen asli.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Info -->
    <div class="card bg-success text-white">
        <div class="card-body text-center py-4">
            <h5 class="mb-3">Butuh Bantuan?</h5>
            <p class="mb-0">Hubungi kami di: <strong>@sditimb_official</strong> | Cp: <strong>0857-2609-6628</strong></p>
        </div>
    </div>
</div>
@endsection
