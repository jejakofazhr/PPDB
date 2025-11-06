@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Formulir Pendaftaran PPDB</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('registration.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Data Pribadi -->
                        <h5 class="text-success mb-3">Data Pribadi</h5>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="full_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                                       id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="birth_date" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                       id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
                                @error('birth_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                       id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="major" class="form-label">Pilihan Jurusan <span class="text-danger">*</span></label>
                            <select class="form-select @error('major') is-invalid @enderror"
                                    id="major" name="major" required>
                                <option value="">Pilih Jurusan</option>
                                <option value="IPA" {{ old('major') == 'IPA' ? 'selected' : '' }}>IPA (Ilmu Pengetahuan Alam)</option>
                                <option value="IPS" {{ old('major') == 'IPS' ? 'selected' : '' }}>IPS (Ilmu Pengetahuan Sosial)</option>
                                <option value="Bahasa" {{ old('major') == 'Bahasa' ? 'selected' : '' }}>Bahasa</option>
                            </select>
                            @error('major')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <!-- Upload Dokumen -->
                        <h5 class="text-success mb-3">Upload Dokumen</h5>
                        <p class="text-muted small">Format: JPG, PNG, atau PDF. Ukuran maksimal: 2MB per file.</p>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="photo" class="form-label">Pas Foto 3x4 <span class="text-danger">*</span></label>
                                <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                       id="photo" name="photo" accept="image/jpeg,image/png,image/jpg" required>
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="ktp" class="form-label">KTP/Kartu Pelajar <span class="text-danger">*</span></label>
                                <input type="file" class="form-control @error('ktp') is-invalid @enderror"
                                       id="ktp" name="ktp" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
                                @error('ktp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="diploma" class="form-label">Ijazah SMP <span class="text-danger">*</span></label>
                                <input type="file" class="form-control @error('diploma') is-invalid @enderror"
                                       id="diploma" name="diploma" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
                                @error('diploma')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
