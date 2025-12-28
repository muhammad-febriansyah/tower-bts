<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Trouble Tickets</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }

        .header h1 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th {
            background-color: #4B5563;
            color: white;
            padding: 8px 4px;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
        }

        table td {
            padding: 6px 4px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
            font-size: 8px;
        }

        table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }

        .badge-yellow { background-color: #FEF3C7; color: #92400E; }
        .badge-blue { background-color: #DBEAFE; color: #1E40AF; }
        .badge-purple { background-color: #EDE9FE; color: #5B21B6; }
        .badge-green { background-color: #D1FAE5; color: #065F46; }
        .badge-gray { background-color: #E5E7EB; color: #1F2937; }

        .photos {
            margin-top: 4px;
        }

        .photo-item {
            display: block;
            margin: 3px 0;
            max-width: 80px;
            max-height: 60px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 8px;
            color: #666;
        }

        .no-photos {
            color: #999;
            font-style: italic;
            font-size: 7px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TROUBLE TICKETS</h1>
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
        <p>Total Tiket: {{ $tickets->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">No Ticket</th>
                <th style="width: 12%;">Site</th>
                <th style="width: 18%;">Judul Masalah</th>
                <th style="width: 8%;">Jenis TT</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 12%;">Engineer</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 24%;">Foto Dokumentasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->ticket_number }}</td>
                    <td>{{ $ticket->site?->site_name ?? '-' }}</td>
                    <td>{{ Str::limit($ticket->judul_masalah, 50) }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $ticket->jenis_tt)) }}</td>
                    <td>
                        @php
                            $statusColors = [
                                'open' => 'yellow',
                                'assigned' => 'blue',
                                'in_progress' => 'purple',
                                'completed' => 'green',
                                'closed' => 'gray',
                            ];
                            $color = $statusColors[$ticket->status] ?? 'gray';
                        @endphp
                        <span class="badge badge-{{ $color }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </td>
                    <td>{{ $ticket->engineer?->name ?? 'Belum ditugaskan' }}</td>
                    <td>{{ $ticket->created_at->format('d M Y') }}</td>
                    <td>
                        @if($ticket->documentations->isNotEmpty())
                            <div class="photos">
                                @foreach($ticket->documentations->take(3) as $doc)
                                    @if(file_exists(public_path('storage/' . $doc->file_path)))
                                        <img src="{{ public_path('storage/' . $doc->file_path) }}"
                                             alt="Foto"
                                             class="photo-item">
                                    @endif
                                @endforeach
                                @if($ticket->documentations->count() > 3)
                                    <span class="no-photos">+{{ $ticket->documentations->count() - 3 }} foto lagi</span>
                                @endif
                            </div>
                        @else
                            <span class="no-photos">Tidak ada foto</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px;">
                        Tidak ada data trouble ticket
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem Tower BTS Management</p>
    </div>
</body>
</html>
