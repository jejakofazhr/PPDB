@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Detail Pendaftaran #{{ $registration->id }}</h2>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
            </div>

            <div class="row">
                <!-- Data Pendaftar -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Informasi Pendaftar</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Nama Lengkap</th>
                                    <td>{{ $registration->full_name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $registration->email }}</td>
                                </tr>
                                <tr>
                                    <th>Telepon</th>
                                    <td>{{ $registration->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>{{ $registration->birth_date->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $registration->address }}</td>
                                </tr>
                                <tr>
                                    <th>Jurusan</th>
                                    <td><span class="badge bg-info">{{ $registration->major }}</span></td>
                                </tr>
                                <tr>
                                    <th>Tanggal Daftar</th>
                                    <td>{{ $registration->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td><span class="badge {{ $registration->status_badge }}">{{ $registration->status_label }}</span></td>
                                </tr>
                                @if($registration->admin_notes)
                                <tr>
                                    <th>Catatan Admin</th>
                                    <td>{{ $registration->admin_notes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Dokumen -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Dokumen</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($registration->documents as $document)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h6 class="text-uppercase mb-2">{{ $document->document_type }}</h6>
                                                <p class="text-muted small mb-2">{{ $document->original_name }}</p>
                                                <a href="{{ $document->url }}" target="_blank" class="btn btn-sm btn-secondary">Lihat</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Verifikasi -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-warning text-white">
                            <h5 class="mb-0">Verifikasi Pendaftaran</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.registrations.update-status', $registration) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror"
                                            id="status" name="status" required>
                                        <option value="">Pilih Status</option>
                                        <option value="approved" {{ $registration->status == 'approved' ? 'selected' : '' }}>Terima</option>
                                        <option value="rejected" {{ $registration->status == 'rejected' ? 'selected' : '' }}>Tolak</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="admin_notes" class="form-label">Catatan</label>
                                    <textarea class="form-control @error('admin_notes') is-invalid @enderror"
                                              id="admin_notes" name="admin_notes" rows="4"
                                              placeholder="Berikan catatan atau alasan (opsional)">{{ old('admin_notes', $registration->admin_notes) }}</textarea>
                                    @error('admin_notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-success w-100">Simpan & Kirim Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
