<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #2d7e3e; padding-bottom: 20px; }
        .header h1 { color: #2d7e3e; margin: 0; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .info-table td { padding: 10px; border-bottom: 1px solid #ddd; }
        .info-table td:first-child { width: 200px; font-weight: bold; }
        .status-badge { display: inline-block; padding: 5px 15px; border-radius: 3px; color: white; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BUKTI PENDAFTARAN</h1>
        <h3>Penerimaan Peserta Didik Baru (PPDB)</h3>
        <p>Tahun Ajaran 2024/2025</p>
    </div>

    <table class="info-table">
        <tr>
            <td>No. Pendaftaran</td>
            <td>: {{ $registration->id }}</td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>: {{ $registration->full_name }}</td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td>: {{ $registration->birth_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Email</td>
            <td>: {{ $registration->email }}</td>
        </tr>
        <tr>
            <td>Telepon</td>
            <td>: {{ $registration->phone }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: {{ $registration->address }}</td>
        </tr>
        <tr>
            <td>Jurusan Pilihan</td>
            <td>: {{ $registration->major }}</td>
        </tr>
        <tr>
            <td>Tanggal Pendaftaran</td>
            <td>: {{ $registration->created_at->format('d F Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: <span class="status-badge" style="background-color: {{ $registration->status == 'approved' ? '#28a745' : ($registration->status == 'rejected' ? '#dc3545' : '#ffc107') }};">{{ $registration->status_label }}</span></td>
        </tr>
    </table>

    @if($registration->admin_notes)
    <div style="margin-top: 30px; padding: 15px; background-color: #f8f9fa; border-left: 4px solid #2d7e3e;">
        <strong>Catatan Admin:</strong><br>
        {{ $registration->admin_notes }}
    </div>
    @endif

    <div class="footer">
        <p><strong>PPDB SDIT INSAN MULIA BANYUMAS</strong></p>
        <p>Dokumen ini dicetak pada {{ now()->format('d F Y H:i') }} WIB</p>
        <p>Untuk informasi lebih lanjut, hubungi: @sditimb_official | 0857-2609-6628</p>
    </div>
</body>
</html>
