<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perikatan {{ $case->case_code }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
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
            font-size: 24px;
            margin: 0 0 5px 0;
        }
        
        .header h2 {
            color: #FFD700;
            background: #3B82F6;
            padding: 10px;
            margin: 10px 0;
            font-size: 18px;
        }
        
        .case-code {
            font-size: 16px;
            font-weight: bold;
            color: #3B82F6;
            margin: 10px 0;
        }
        
        .info-section {
            background: #f8f9fa;
            border-left: 4px solid #3B82F6;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            font-weight: bold;
            color: #495057;
            width: 30%;
            padding: 5px 10px 5px 0;
        }
        
        .info-value {
            display: table-cell;
            padding: 5px 0;
        }
        
        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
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
        
        .section-title {
            color: #3B82F6;
            font-size: 16px;
            font-weight: bold;
            margin: 25px 0 15px 0;
            padding-bottom: 5px;
            border-bottom: 2px solid #3B82F6;
        }
        
        .parties-grid {
            display: table;
            width: 100%;
        }
        
        .party-cell {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding: 10px;
            border: 1px solid #ddd;
            background: #f8f9fa;
        }
        
        .party-cell + .party-cell {
            margin-left: 4%;
        }
        
        .party-title {
            font-weight: bold;
            color: #3B82F6;
            margin-bottom: 8px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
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
        
        .documents-list {
            margin: 10px 0;
        }
        
        .doc-item {
            padding: 8px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            margin: 5px 0;
            font-size: 11px;
        }
        
        .feedback-item {
            border: 1px solid #ddd;
            padding: 10px;
            margin: 10px 0;
            background: #f8f9fa;
        }
        
        .feedback-header {
            font-weight: bold;
            color: #3B82F6;
            margin-bottom: 5px;
        }
        
        .footer {
            margin-top: 40px;
            border-top: 2px solid #ddd;
            padding-top: 15px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .generated-info {
            text-align: right;
            font-size: 10px;
            color: #666;
            margin-bottom: 20px;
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
                        LAPORAN DETAIL PERIKATAN
                    </div>
                    <div style="font-size: 14px; font-weight: bold; color: #3B82F6; margin-top: 8px;">
                        {{ $case->case_code }}
                    </div>
                </td>
                <td style="width: 15%; text-align: center; border: none; vertical-align: top;">
                    <div style="font-size: 10px; color: #666; text-align: right;">
                        <div>No. Dok:</div>
                        <div style="font-weight: bold;">{{ $case->case_code }}-RPT</div>
                        <div style="margin-top: 10px;">Tanggal:</div>
                        <div style="font-weight: bold;">{{ date('d/m/Y') }}</div>
                    </div>
                </td>
            </tr>
        </table>
        <div style="border-bottom: 3px solid #3B82F6; margin-bottom: 20px;"></div>
    </div>
    
    <!-- Generated Info -->
    <div class="generated-info">
        Dibuat: {{ $generatedAt }} oleh {{ $generatedBy }}
    </div>
    
    <!-- Case Info -->
    <div class="info-section">
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Kode Perikatan:</div>
                <div class="info-value"><strong>{{ $case->case_code }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Judul:</div>
                <div class="info-value"><strong>{{ $case->title }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Jenis:</div>
                <div class="info-value">{{ $case->caseType->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status {{ $case->status }}">
                        {{ ucwords(str_replace('_', ' ', $case->status)) }}
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Dibuat:</div>
                <div class="info-value">{{ $case->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Pembuat:</div>
                <div class="info-value">{{ $case->creator->name ?? 'System' }}</div>
            </div>
        </div>
        
        <div style="margin-top: 15px;">
            <strong>Deskripsi:</strong><br>
            {{ $case->description }}
        </div>
        
        @if($case->notes)
        <div style="margin-top: 10px;">
            <strong>Catatan:</strong><br>
            {{ $case->notes }}
        </div>
        @endif
    </div>
    
    <!-- Parties Section -->
    @if($case->parties->count() > 0)
    <div class="section-title">PIHAK TERKAIT</div>
    <div class="parties-grid">
        @php
            $penggugat = $case->parties->where('party_type', 'penggugat')->first();
            $tergugat = $case->parties->where('party_type', 'tergugat')->first();
        @endphp
        
        <div class="party-cell">
            <div class="party-title">PENGGUGAT (Pihak Pertama)</div>
            @if($penggugat)
                <div><strong>Nama:</strong> {{ $penggugat->name }}</div>
                @if($penggugat->phone)
                <div><strong>Telepon:</strong> {{ $penggugat->phone }}</div>
                @endif
                @if($penggugat->address)
                <div><strong>Alamat:</strong> {{ $penggugat->address }}</div>
                @endif
            @else
                <div style="color: #666; font-style: italic;">Data belum tersedia</div>
            @endif
        </div>
        
        <div class="party-cell">
            <div class="party-title">TERGUGAT (Pihak Kedua)</div>
            @if($tergugat)
                <div><strong>Nama:</strong> {{ $tergugat->name }}</div>
                @if($tergugat->phone)
                <div><strong>Telepon:</strong> {{ $tergugat->phone }}</div>
                @endif
                @if($tergugat->address)
                <div><strong>Alamat:</strong> {{ $tergugat->address }}</div>
                @endif
            @else
                <div style="color: #666; font-style: italic;">Data belum tersedia</div>
            @endif
        </div>
    </div>
    @endif
    
    <!-- Status History -->
    @if($case->statusLogs->count() > 0)
    <div style="page-break-before: always;"></div>
    <div class="section-title">RIWAYAT PERUBAHAN PERIKATAN</div>
    <table>
        <thead>
            <tr>
                <th style="width: 18%;">Tanggal</th>
                <th style="width: 25%;">Proses</th>
                <th style="width: 37%;">Tahapan</th>
                <th style="width: 20%;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($case->statusLogs->sortBy('created_at') as $log)
            <tr>
                <td>{{ $log->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                <td>{{ $log->old_value ?: '' }}</td>
                <td>{{ $log->new_value ?: '' }}</td>
                <td>{{ $log->user->name ?? 'System' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="section-title">RIWAYAT PERUBAHAN PERIKATAN</div>
    <div style="text-align: center; color: #666; padding: 20px; font-style: italic;">
        Belum ada riwayat perubahan untuk perikatan ini
    </div>
    @endif
    
    <!-- Documents -->
    @if($case->documents->count() > 0)
    <div class="section-title">DOKUMEN TERLAMPIR ({{ $case->documents->count() }})</div>
    <div class="documents-list">
        @foreach($case->documents as $doc)
        <div class="doc-item">
            <strong>{{ $doc->document_name ?: $doc->filename }}</strong><br>
            <small>
                Ukuran: {{ number_format($doc->file_size / 1024, 1) }} KB |
                Diunggah: {{ $doc->created_at->format('d/m/Y H:i') }} |
                Oleh: {{ $doc->uploader->name ?? 'System' }}
            </small>
            @if($doc->description)
            <br><small>Keterangan: {{ $doc->description }}</small>
            @endif
        </div>
        @endforeach
    </div>
    @endif
    
    <!-- Feedback -->
    @if($case->feedbacks->count() > 0)
    <div class="section-title">FEEDBACK & KOMENTAR ({{ $case->feedbacks->count() }})</div>
    @foreach($case->feedbacks->sortByDesc('created_at') as $feedback)
    <div class="feedback-item">
        <div class="feedback-header">
            {{ $feedback->user->name }} - {{ $feedback->created_at->format('d/m/Y H:i') }}
            @if($feedback->created_at != $feedback->updated_at)
                <span style="font-size: 9px; color: #666;">(diedit {{ $feedback->updated_at->format('d/m/Y H:i') }})</span>
            @endif
        </div>
        <div>{{ $feedback->feedback }}</div>
    </div>
    @endforeach
    @endif
    
    <!-- Footer -->
    <div class="footer">
        <div style="border-top: 2px solid #3B82F6; padding-top: 15px;">
            <table style="width: 100%; border: none;">
                <tr>
                    <td style="width: 33%; border: none; vertical-align: top;">
                        <div style="font-size: 10px; font-weight: bold; margin-bottom: 5px;">Dibuat oleh:</div>
                        <div style="border-top: 1px solid #666; width: 80%; margin-top: 20px; padding-top: 5px;">
                            <div style="font-weight: bold;">{{ $generatedBy }}</div>
                            <div>{{ auth()->user()->role == 'admin' ? 'Administrator' : 'Legal Staff' }}</div>
                        </div>
                    </td>
                    <td style="width: 33%; text-align: center; border: none; vertical-align: top;">
                        <div style="font-size: 10px; font-weight: bold; margin-bottom: 5px;">Diperiksa oleh:</div>
                        <div style="border-top: 1px solid #666; width: 80%; margin: 20px auto 0; padding-top: 5px;">
                            <div style="font-weight: bold;">_________________</div>
                            <div>Manager Legal</div>
                        </div>
                    </td>
                    <td style="width: 33%; text-align: right; border: none; vertical-align: top;">
                        <div style="font-size: 10px; font-weight: bold; margin-bottom: 5px;">Disetujui oleh:</div>
                        <div style="border-top: 1px solid #666; width: 80%; margin-left: auto; margin-top: 20px; padding-top: 5px;">
                            <div style="font-weight: bold;">_________________</div>
                            <div>Direktur Utama</div>
                        </div>
                    </td>
                </tr>
            </table>
            <div style="text-align: center; margin-top: 20px; font-size: 9px; color: #666;">
                <div><strong>PT BPR BKK PURWODADI (Perseroda)</strong></div>
                <div>Dokumen ini dibuat secara otomatis oleh Sistem Manajemen Perikatan - {{ date('Y') }}</div>
                <div>Dicetak: {{ $generatedAt }}</div>
            </div>
        </div>
    </div>
</body>
</html>