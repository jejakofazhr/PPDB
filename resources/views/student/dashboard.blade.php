@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Dashboard Siswa</h2>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(!$registration)
                <!-- Belum Mendaftar -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <img src="https://placehold.co/200x200/f8f9fa/6c757d?text=No+Data" alt="Placeholder icon showing empty state with no registration data" class="mb-4">
                        <h4>Anda Belum Melakukan Pendaftaran</h4>
                        <p class="text-muted mb-4">Silakan lengkapi formulir pendaftaran untuk melanjutkan proses PPDB.</p>
                        <a href="{{ route('registration.create') }}" class="btn btn-primary btn-lg">Isi Formulir Pendaftaran</a>
                    </div>
                </div>
            @else
                <!-- Status Card -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Status Pendaftaran</h5>
                        <span class="badge {{ $registration->status_badge }}">{{ $registration->status_label }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nama Lengkap:</strong> {{ $registration->full_name }}</p>
                                <p><strong>Email:</strong> {{ $registration->email }}</p>
                                <p><strong>Telepon:</strong> {{ $registration->phone }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Tanggal Lahir:</strong> {{ $registration->birth_date->format('d F Y') }}</p>
                                <p><strong>Jurusan:</strong> {{ $registration->major }}</p>
                                <p><strong>Tanggal Daftar:</strong> {{ $registration->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                        <hr>
                        <p><strong>Alamat:</strong><br>{{ $registration->address }}</p>

                        @if($registration->admin_notes)
                            <div class="alert alert-info">
                                <strong>Catatan Admin:</strong><br>
                                {{ $registration->admin_notes }}
                            </div>
                        @endif

                        <div class="d-flex gap-2 mt-3">
                            @if($registration->status === 'pending')
                                <a href="{{ route('registration.edit') }}" class="btn btn-warning">Edit Data</a>
                            @endif
                            <a href="{{ route('registration.download-proof') }}" class="btn btn-success">Download Bukti Pendaftaran</a>
                        </div>
                    </div>
                </div>

                <!-- Dokumen Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Dokumen yang Diupload</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($registration->documents as $document)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6 class="text-uppercase">{{ $document->document_type }}</h6>
                                            <p class="text-muted small">{{ $document->original_name }}</p>
                                            <a href="{{ $document->url }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Dokumen</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
