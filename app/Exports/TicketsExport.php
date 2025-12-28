<?php

namespace App\Exports;

use App\Models\TroubleTicket;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Storage;

class TicketsExport implements FromQuery, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = TroubleTicket::with(['site', 'engineer', 'creator', 'documentations']);

        // Apply filters if provided
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['jenis_tt'])) {
            $query->where('jenis_tt', $this->filters['jenis_tt']);
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('judul_masalah', 'like', "%{$search}%")
                  ->orWhere('site_name', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'No Ticket',
            'Site',
            'Judul Masalah',
            'Jenis TT',
            'Status',
            'Engineer',
            'Tanggal Dibuat',
            'Tanggal Selesai',
            'Foto Dokumentasi',
        ];
    }

    public function map($ticket): array
    {
        // Collect all documentation photo URLs
        $photos = $ticket->documentations->map(function($doc) {
            return Storage::url($doc->file_path);
        })->join(', ');

        return [
            $ticket->ticket_number,
            $ticket->site?->site_name ?? '-',
            $ticket->judul_masalah,
            ucfirst(str_replace('_', ' ', $ticket->jenis_tt)),
            ucfirst(str_replace('_', ' ', $ticket->status)),
            $ticket->engineer?->name ?? 'Belum ditugaskan',
            $ticket->created_at->format('d M Y H:i'),
            $ticket->completed_at?->format('d M Y H:i') ?? '-',
            $photos ?: 'Tidak ada foto',
        ];
    }
}
