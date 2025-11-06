<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistrationController extends Controller
{
    public function create()
    {
        // Cek jika user sudah pernah mendaftar
        if (Auth::user()->registration) {
            return redirect()->route('student.dashboard')
                ->with('info', 'Anda sudah melakukan pendaftaran.');
        }

        return view('registration.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'address' => 'required|string',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'major' => 'required|in:IPA,IPS,Bahasa',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'ktp' => 'required|mimes:jpeg,png,jpg,pdf|max:2048',
            'diploma' => 'required|mimes:jpeg,png,jpg,pdf|max:2048',
        ], [
            'full_name.required' => 'Nama lengkap harus diisi.',
            'birth_date.required' => 'Tanggal lahir harus diisi.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'address.required' => 'Alamat harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor telepon harus diisi.',
            'major.required' => 'Jurusan harus dipilih.',
            'major.in' => 'Jurusan tidak valid.',
            'photo.required' => 'Foto harus diupload.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat jpeg, png, atau jpg.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
            'ktp.required' => 'KTP harus diupload.',
            'ktp.mimes' => 'KTP harus berformat jpeg, png, jpg, atau pdf.',
            'diploma.required' => 'Ijazah harus diupload.',
            'diploma.mimes' => 'Ijazah harus berformat jpeg, png, jpg, atau pdf.',
        ]);

        // Buat registration
        $registration = Registration::create([
            'user_id' => Auth::id(),
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'address' => $validated['address'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'major' => $validated['major'],
        ]);

        // Upload dokumen
        $documentTypes = ['photo', 'ktp', 'diploma'];
        foreach ($documentTypes as $type) {
            if ($request->hasFile($type)) {
                $file = $request->file($type);
                $filename = time() . '_' . $type . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('documents', $filename, 'public');

                Document::create([
                    'registration_id' => $registration->id,
                    'document_type' => $type,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('student.dashboard')
            ->with('success', 'Pendaftaran berhasil! Silakan tunggu verifikasi dari admin.');
    }

    public function edit()
    {
        $registration = Auth::user()->registration;

        if (!$registration) {
            return redirect()->route('registration.create');
        }

        if ($registration->status !== 'pending') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Anda tidak dapat mengedit pendaftaran yang sudah diverifikasi.');
        }

        return view('registration.edit', compact('registration'));
    }

    public function update(Request $request)
    {
        $registration = Auth::user()->registration;

        if (!$registration || $registration->status !== 'pending') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Tidak dapat mengupdate pendaftaran.');
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'address' => 'required|string',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'major' => 'required|in:IPA,IPS,Bahasa',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ktp' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'diploma' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $registration->update([
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'address' => $validated['address'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'major' => $validated['major'],
        ]);

        // Update dokumen jika ada file baru
        $documentTypes = ['photo', 'ktp', 'diploma'];
        foreach ($documentTypes as $type) {
            if ($request->hasFile($type)) {
                $file = $request->file($type);
                $filename = time() . '_' . $type . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('documents', $filename, 'public');

                // Hapus dokumen lama
                $oldDoc = $registration->documents()->where('document_type', $type)->first();
                if ($oldDoc) {
                    $oldDoc->delete();
                }

                // Buat dokumen baru
                Document::create([
                    'registration_id' => $registration->id,
                    'document_type' => $type,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('student.dashboard')
            ->with('success', 'Data pendaftaran berhasil diupdate!');
    }

    public function downloadProof()
    {
        $registration = Auth::user()->registration;

        if (!$registration) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Anda belum melakukan pendaftaran.');
        }

        $pdf = Pdf::loadView('pdf.registration-proof', compact('registration'));
        return $pdf->download('bukti-pendaftaran-' . $registration->id . '.pdf');
    }
}
