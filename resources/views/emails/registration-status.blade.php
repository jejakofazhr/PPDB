<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #2d7e3e; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; background-color: #f8f9fa; }
        .status-badge { display: inline-block; padding: 10px 20px; border-radius: 5px; font-weight: bold; }
        .approved { background-color: #28a745; color: white; }
        .rejected { background-color: #dc3545; color: white; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>PPDB System</h1>
            <p>Notifikasi Status Pendaftaran</p>
        </div>

        <div class="content">
            <p>Yth. <strong>{{ $registration->full_name }}</strong>,</p>

            <p>Terima kasih telah mendaftar di PPDB System kami. Berikut adalah status pendaftaran Anda:</p>

            <p style="text-align: center; margin: 30px 0;">
                <span class="status-badge {{ $registration->status == 'approved' ? 'approved' : 'rejected' }}">
                    {{ $registration->status_label }}
                </span>
            </p>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;"><strong>No. Pendaftaran</strong></td>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $registration->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;"><strong>Jurusan</strong></td>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $registration->major }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;"><strong>Tanggal Daftar</strong></td>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">{{ $registration->created_at->format('d F Y') }}</td>
                </tr>
            </table>

            @if($registration->admin_notes)
            <div style="margin-top: 20px; padding: 15px; background-color: #fff; border-left: 4px solid #2d7e3e;">
                <strong>Catatan Admin:</strong><br>
                {{ $registration->admin_notes }}
            </div>
            @endif

            @if($registration->status == 'approved')
            <p style="margin-top: 20px;">Selamat! Anda telah diterima sebagai siswa baru. Silakan login ke dashboard Anda untuk informasi lebih lanjut.</p>
            @else
            <p style="margin-top: 20px;">Mohon maaf, pendaftaran Anda belum dapat kami proses pada periode ini. Anda dapat mencoba mendaftar kembali pada periode berikutnya.</p>
            @endif

            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ route('student.dashboard') }}" style="display: inline-block; padding: 12px 30px; background-color: #2d7e3e; color: white; text-decoration: none; border-radius: 5px;">Lihat Dashboard</a>
            </p>
        </div>

        <div class="footer">
            <p>&copy; 2024 PPDB System. All rights reserved.</p>
            <p>Jika Anda memiliki pertanyaan, silakan hubungi admin@ppdb.edu</p>
        </div>
    </div>
</body>
</html>
