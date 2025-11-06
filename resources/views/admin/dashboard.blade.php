@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Dashboard Admin</h2>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h6 class="card-title">Total Pendaftar</h6>
                            <h2 class="mb-0">{{ $stats['total'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-dark bg-warning">
                        <div class="card-body">
                            <h6 class="card-title">Menunggu Verifikasi</h6>
                            <h2 class="mb-0">{{ $stats['pending'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-diterima">
                        <div class="card-body">
                            <h6 class="card-title">Diterima</h6>
                            <h2 class="mb-0">{{ $stats['approved'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body">
                            <h6 class="card-title">Ditolak</h6>
                            <h2 class="mb-0">{{ $stats['rejected'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3">
                        <div class="col-md-3">
                            <input type="text" class="form-control" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" name="major">
                                <option value="">Semua Jurusan</option>
                                <option value="IPA" {{ request('major') == 'IPA' ? 'selected' : '' }}>IPA</option>
                                <option value="IPS" {{ request('major') == 'IPS' ? 'selected' : '' }}>IPS</option>
                                <option value="Bahasa" {{ request('major') == 'Bahasa' ? 'selected' : '' }}>Bahasa</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" name="status">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Diterima</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-secondary w-100">Filter</button>
                        </div>
                        <div class="col-md-3">
                            <div class="dropdown">
                                <button class="btn btn-success dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                    Export Data
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.export', array_merge(request()->all(), ['format' => 'xlsx'])) }}">Excel (.xlsx)</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.export', array_merge(request()->all(), ['format' => 'csv'])) }}">CSV (.csv)</a></li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Registrations Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Daftar Pendaftar</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Jurusan</th>
                                    <th>Status</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($registrations as $registration)
                                    <tr>
                                        <td>{{ $registration->id }}</td>
                                        <td>{{ $registration->full_name }}</td>
                                        <td>{{ $registration->email }}</td>
                                        <td><span class="badge bg-info">{{ $registration->major }}</span></td>
                                        <td><span class="badge {{ $registration->status_badge }}">{{ $registration->status_label }}</span></td>
                                        <td>{{ $registration->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.registrations.show', $registration) }}" class="btn btn-sm bg-warning">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data pendaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $registrations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
