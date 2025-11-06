<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationStatusMail;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RegistrationsExport;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Registration::with('user', 'documents');

        // Filter berdasarkan jurusan
        if ($request->filled('major')) {
            $query->where('major', $request->major);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $registrations = $query->latest()->paginate(15);

        $stats = [
            'total' => Registration::count(),
            'pending' => Registration::where('status', 'pending')->count(),
            'approved' => Registration::where('status', 'approved')->count(),
            'rejected' => Registration::where('status', 'rejected')->count(),
        ];

        return view('admin.dashboard', compact('registrations', 'stats'));
    }


    public function show(Registration $registration)
    {
        $registration->load('user', 'documents');
        return view('admin.show', compact('registration'));
    }

    public function updateStatus(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $registration->update($validated);

        // Kirim email notifikasi
        Mail::to($registration->email)->send(new RegistrationStatusMail($registration));

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pendaftaran berhasil diupdate dan email notifikasi telah dikirim!');
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'xlsx');

        $filename = 'registrations-' . date('Y-m-d') . '.' . $format;

        return Excel::download(new RegistrationsExport($request->all()), $filename);
    }
}
