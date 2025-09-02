<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kasus Hukum</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #3B82F6;
            margin-bottom: 20px;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #3B82F6;
            font-size: 20px;
            margin: 0 0 5px 0;
        }
        
        .header h2 {
            color: #FFD700;
            background: #3B82F6;
            padding: 8px;
            margin: 0;
            font-size: 16px;
        }
        
        .info-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .info-row {
            margin-bottom: 5px;
            overflow: hidden;
        }
        
        .info-row:after {
            content: "";
            display: table;
            clear: both;
        }
        
        .info-label {
            font-weight: bold;
            color: #495057;
            float: left;
            width: 30%;
        }
        
        .info-value {
            float: right;
            width: 65%;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #3B82F6;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        
        td {
            font-size: 10px;
        }
        
        .case-code {
            font-weight: bold;
            color: #3B82F6;
        }
        
        .status {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }
        
        .status.belum_diproses {
            background: #fee;
            color: #c53030;
        }
        
        .status.sedang_diproses {
            background: #fef5e7;
            color: #d69e2e;
        }
        
        .status.selesai {
            background: #f0fff4;
            color: #38a169;
        }
        
        .footer {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        
        .case-detail {
            margin-bottom: 20px;
            page-break-inside: avoid;
            border: 1px solid #ddd;
            padding: 10px;
        }
        
        .case-title {
            font-weight: bold;
            color: #3B82F6;
            font-size: 14px;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        
        .case-info {
            margin-bottom: 8px;
        }
        
        .case-info-left {
            float: left;
            width: 65%;
        }
        
        .case-info-right {
            float: right;
            width: 30%;
        }
        
        .case-info:after {
            content: "";
            display: table;
            clear: both;
        }
        
        .parties {
            margin: 10px 0;
        }
        
        .party {
            background: #f8f9fa;
            padding: 5px;
            margin: 5px 0;
            border-radius: 3px;
        }
        
        .history-table {
            margin-top: 10px;
        }
        
        .history-table th {
            background: #3B82F6;
            font-size: 9px;
        }
        
        .history-table td {
            font-size: 9px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <table style="width: 100%; border: none; margin-bottom: 20px;">
            <tr>
                <td style="width: 15%; text-align: center; border: none; vertical-align: top;">
                    <img src="{{ public_path('images/logo-bkk-png-21.png') }}" style="height: 60px; width: auto;" alt="Logo BKK">
                </td>
                <td style="width: 70%; text-align: center; border: none; vertical-align: middle;">
                    <div style="font-size: 18px; font-weight: bold; color: #3B82F6; margin-bottom: 5px;">
                        PT BPR BKK PURWODADI (Perseroda)
                    </div>
                    <div style="font-size: 14px; color: #666; margin-bottom: 3px;">
                        Jl. Siswamiharja No. 40, PURWODADI 58111
                    </div>
                    <div style="font-size: 12px; color: #666; margin-bottom: 10px;">
                        Telp: (0292) 421 491 | Email: bprbkkpwd@gmail.com
                    </div>
                    <div style="background: #3B82F6; color: #FFD700; padding: 8px; font-size: 16px; font-weight: bold;">
                        LAPORAN KASUS HUKUM - {{ strtoupper($categoryName) }}
                    </div>
                </td>
                <td style="width: 15%; text-align: center; border: none; vertical-align: top;">
                    <div style="font-size: 10px; color: #666; text-align: right;">
                        <div>No. Dok:</div>
                        <div style="font-weight: bold;">LKH-{{ date('Y-m-d') }}</div>
                        <div style="margin-top: 10px;">Tanggal:</div>
                        <div style="font-weight: bold;">{{ date('d/m/Y') }}</div>
                    </div>
                </td>
            </tr>
        </table>
        <div style="border-bottom: 3px solid #3B82F6; margin-bottom: 20px;"></div>
    </div>
    
    <!-- Info Box -->
    <div class="info-box">
        <div class="info-row">
            <span class="info-label">Kategori:</span>
            <span class="info-value">{{ $categoryName }}</span>
        </div>
        @if($status)
        <div class="info-row">
            <span class="info-label">Status:</span>
            <span class="info-value">{{ ucwords(str_replace('_', ' ', $status)) }}</span>
        </div>
        @endif
        @if($dateFrom || $dateTo)
        <div class="info-row">
            <span class="info-label">Periode:</span>
            <span class="info-value">
                {{ $dateFrom ? \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') : 'Awal' }} - 
                {{ $dateTo ? \Carbon\Carbon::parse($dateTo)->format('d/m/Y') : 'Sekarang' }}
            </span>
        </div>
        @endif
        @if($month)
        <div class="info-row">
            <span class="info-label">Bulan:</span>
            <span class="info-value">
                @php
                    $monthNames = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                @endphp
                {{ $monthNames[$month] ?? $month }}
            </span>
        </div>
        @endif
        @if($year)
        <div class="info-row">
            <span class="info-label">Tahun:</span>
            <span class="info-value">{{ $year }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="info-label">Total Kasus:</span>
            <span class="info-value">{{ $cases->count() }} kasus</span>
        </div>
        <div class="info-row">
            <span class="info-label">Dibuat:</span>
            <span class="info-value">{{ $generatedAt }} oleh {{ $generatedBy }}</span>
        </div>
    </div>

    @if($cases->count() > 0)
        @foreach($cases as $index => $case)
            @if($index > 0)
                <div class="page-break"></div>
            @endif
            
            <div class="case-detail">
                <div class="case-title">
                    {{ $case->case_code }} - {{ $case->title }}
                </div>
                
                <div class="case-info">
                    <div class="case-info-left">
                        <strong>Jenis:</strong> {{ $case->caseType->name }}<br>
                        <strong>Status:</strong> <span class="status {{ $case->status }}">{{ ucwords(str_replace('_', ' ', $case->status)) }}</span><br>
                        <strong>Dibuat:</strong> {{ $case->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="case-info-right">
                        <strong>Pembuat:</strong> {{ $case->creator->name ?? 'System' }}
                    </div>
                </div>
                
                <div style="margin-top: 8px; clear: both;">
                    <strong>Deskripsi:</strong><br>
                    {{ $case->description }}
                </div>
                
                @if($case->notes)
                <div style="margin-top: 8px; clear: both;">
                    <strong>Catatan:</strong><br>
                    {{ $case->notes }}
                </div>
                @endif
                
                <!-- Parties -->
                @if($case->parties->count() > 0)
                <div class="parties">
                    <strong>Pihak Terkait:</strong>
                    @foreach($case->parties as $party)
                    <div class="party">
                        <strong>{{ ucwords($party->party_type) }}:</strong> {{ $party->name }}
                        @if($party->phone)
                            <br><small>Telp: {{ $party->phone }}</small>
                        @endif
                        @if($party->address)
                            <br><small>Alamat: {{ $party->address }}</small>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
                
                <!-- Status History -->
                @if($case->statusLogs->count() > 0)
                <table class="history-table">
                    <thead>
                        <tr>
                            <th style="width: 20%;">Tanggal</th>
                            <th style="width: 25%;">Proses</th>
                            <th style="width: 35%;">Tahapan</th>
                            <th style="width: 20%;">Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($case->statusLogs->sortBy('created_at') as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->old_value ?: '' }}</td>
                            <td>{{ $log->new_value ?: '' }}</td>
                            <td>{{ $log->user->name ?? 'System' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
                
                <!-- Documents -->
                @if($case->documents->count() > 0)
                <div style="margin-top: 10px;">
                    <strong>Dokumen Terlampir ({{ $case->documents->count() }}):</strong>
                    @foreach($case->documents as $doc)
                        <div style="margin: 3px 0; font-size: 9px;">
                            {{ $doc->document_name ?: $doc->filename }}
                            ({{ number_format($doc->file_size / 1024, 1) }} KB)
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        @endforeach
    @else
        <div style="text-align: center; color: #666; margin: 50px 0;">
            <h3>Tidak Ada Data Kasus Hukum</h3>
            <p>Tidak ditemukan kasus hukum sesuai dengan filter yang dipilih.</p>
        </div>
    @endif
    
    <!-- Footer -->
    <div class="footer">
        <div><strong>PT BPR BKK PURWODADI (Perseroda)</strong></div>
        <div>Laporan Kasus Hukum - {{ date('Y') }} | Dicetak: {{ $generatedAt }}</div>
    </div>
</body>
</html>