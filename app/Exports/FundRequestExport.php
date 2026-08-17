<?php

namespace App\Exports;

use App\Models\FundRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FundRequestExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return FundRequest::with('user')->latest()->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Pemohon', 'Keperluan', 'Jumlah (Rp)', 'Status'];
    }

    public function map($fundRequest): array
    {
        return [
            $fundRequest->created_at->format('d-m-Y H:i'),
            $fundRequest->user->name ?? '-',
            $fundRequest->purpose,
            $fundRequest->amount,
            strtoupper($fundRequest->status),
        ];
    }
}