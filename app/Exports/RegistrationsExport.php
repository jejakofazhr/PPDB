<?php

namespace App\Exports;

use App\Models\Registration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RegistrationsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Registration::with('user');

        if (isset($this->filters['major'])) {
            $query->where('major', $this->filters['major']);
        }

        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Lengkap',
            'Email',
            'Telepon',
            'Tanggal Lahir',
            'Alamat',
            'Jurusan',
            'Status',
            'Catatan Admin',
            'Tanggal Daftar',
        ];
    }

    public function map($registration): array
    {
        return [
            $registration->id,
            $registration->full_name,
            $registration->email,
            $registration->phone,
            $registration->birth_date->format('d-m-Y'),
            $registration->address,
            $registration->major,
            $registration->status_label,
            $registration->admin_notes ?? '-',
            $registration->created_at->format('d-m-Y H:i'),
        ];
    }
}
