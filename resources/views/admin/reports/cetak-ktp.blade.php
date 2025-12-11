<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 50px 40px; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px double #1d4ed8;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            color: #1d4ed8;
            margin: 0;
        }
        .header h2 {
            font-size: 16px;
            color: #6b7280;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .stat-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
        }
        .stat-label {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 5px;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
        }
        .stat-detail {
            font-size: 9px;
            color: #94a3b8;
        }
        .table-container {
            width: 100%;
            margin-top: 20px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th {
            background: #1d4ed8;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-wni { background: #dbeafe; color: #1e40af; }
        .badge-wna { background: #fef3c7; color: #92400e; }
        .status-chip {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 4px;
            font-size: 10px;
        }
        .kawin { background: #d1fae5; color: #065f46; }
        .belum-kawin { background: #fef3c7; color: #92400e; }
        .cerai { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 11px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
        .page-break {
            page-break-after: always;
        }
        .section-title {
            background: #eff6ff;
            padding: 8px 15px;
            margin: 20px 0 10px 0;
            border-left: 4px solid #1d4ed8;
            font-weight: bold;
            color: #1e40af;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PEMERINTAH KOTA CIREBON</h1>
        <h2>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</h2>
        <h1 style="margin-top: 15px;">{{ $title }}</h1>
        <p style="color: #6b7280; margin-top: 5px;">Periode: {{ $periode }}</p>
    </div>

    <div style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0; color: #1d4ed8; font-size: 14px;">📈 STATISTIK DATA KTP</h3>
            <p style="margin: 0; color: #6b7280;">{{ $tanggal_cetak }}</p>
        </div>
        
        <div class="stats-container">
            <div class="stat-box">
                <div class="stat-label">Total Data</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
            
            @if(isset($stats['kecamatan']))
            <div class="stat-box">
                <div class="stat-label">Kecamatan Terbanyak</div>
                <div class="stat-value">{{ $stats['kecamatan']->keys()->first() ?? '-' }}</div>
                <div class="stat-detail">{{ $stats['kecamatan']->first() ?? 0 }} data</div>
            </div>
            @endif
            
            @if(isset($stats['agama']))
            <div class="stat-box">
                <div class="stat-label">Agama Mayoritas</div>
                <div class="stat-value">{{ $stats['agama']->keys()->first() ?? '-' }}</div>
                <div class="stat-detail">{{ $stats['agama']->first() ?? 0 }} data</div>
            </div>
            @endif
            
            @if(isset($stats['status_perkawinan']))
            <div class="stat-box">
                <div class="stat-label">Status Perkawinan</div>
                <div class="stat-value">{{ $stats['status_perkawinan']->keys()->first() ?? '-' }}</div>
                <div class="stat-detail">{{ $stats['status_perkawinan']->first() ?? 0 }} data</div>
            </div>
            @endif
        </div>
        
        <!-- Filter Info -->
        @if(isset($filter) && count(array_filter($filter)) > 0)
        <div style="background: #f0f9ff; padding: 10px; border-radius: 6px; border-left: 4px solid #0ea5e9; margin-top: 15px;">
            <strong style="color: #0369a1; display: block; margin-bottom: 5px;">Filter yang digunakan:</strong>
            @foreach($filter as $key => $value)
                @if($value && !in_array($key, ['_token', 'output']))
                    <span style="display: inline-block; background: #e0f2fe; color: #0c4a6e; padding: 2px 8px; border-radius: 4px; margin-right: 5px; margin-bottom: 5px; font-size: 10px;">
                        {{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }}
                    </span>
                @endif
            @endforeach
        </div>
        @endif
    </div>

    <!-- Tabel Data -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th width="120">NIK</th>
                    <th width="150">Nama Lengkap</th>
                    <th width="80">Kecamatan</th>
                    <th width="60">Kewarganegaraan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->kecamatan }}</td>
                    <td align="center">
                        <span class="badge badge-{{ strtolower($item->kewarganegaraan) }}">
                            {{ $item->kewarganegaraan }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" align="center" style="padding: 20px; color: #9ca3af;">
                        Tidak ada data KTP untuk periode yang dipilih
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($stats) && ($index ?? 0) < 30)
    <div class="page-break"></div>
    
    <div class="section-title">📊 STATISTIK DETAIL</div>
    
    @if(isset($stats['agama']) && $stats['agama']->count() > 0)
    <div style="margin-bottom: 20px;">
        <h4 style="color: #1e40af; margin-bottom: 10px; font-size: 12px;">Distribusi Berdasarkan Agama</h4>
        <table style="width: 100%; font-size: 11px;">
            <thead>
                <tr style="background: #f1f5f9;">
                    <th style="padding: 8px; text-align: left;">Agama</th>
                    <th style="padding: 8px; text-align: center; width: 80px;">Jumlah</th>
                    <th style="padding: 8px; text-align: center; width: 100px;">Persentase</th>
                    <th style="padding: 8px; width: 150px;">Bar Chart</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['agama']->sortDesc() as $agama => $count)
                @php $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0; @endphp
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $agama }}</td>
                    <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e5e7eb;">{{ $count }}</td>
                    <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e5e7eb;">{{ $percentage }}%</td>
                    <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">
                        <div style="background: #e2e8f0; height: 10px; border-radius: 5px; overflow: hidden;">
                            <div style="background: #1d4ed8; height: 100%; width: {{ $percentage }}%;"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    
    @if(isset($stats['kecamatan']) && $stats['kecamatan']->count() > 0)
    <div style="margin-bottom: 20px;">
        <h4 style="color: #1e40af; margin-bottom: 10px; font-size: 12px;">Distribusi Berdasarkan Kecamatan</h4>
        <table style="width: 100%; font-size: 11px;">
            <thead>
                <tr style="background: #f1f5f9;">
                    <th style="padding: 8px; text-align: left;">Kecamatan</th>
                    <th style="padding: 8px; text-align: center; width: 80px;">Jumlah</th>
                    <th style="padding: 8px; text-align: center; width: 100px;">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['kecamatan']->sortDesc() as $kecamatan => $count)
                @php $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0; @endphp
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #e5e7eb;">{{ $kecamatan }}</td>
                    <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e5e7eb;">{{ $count }}</td>
                    <td style="padding: 8px; text-align: center; border-bottom: 1px solid #e5e7eb;">{{ $percentage }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    @endif

    <div class="footer">
        <div style="float: left; width: 50%;">
            <p style="margin: 0; font-size: 10px; color: #6b7280;">
                Dicetak oleh Sistem E-KTP<br>
                {{ $tanggal_cetak }}
            </p>
        </div>
        <div style="float: right; width: 50%; text-align: right;">
            <div style="margin-top: 40px;">
                <p style="margin: 0; font-weight: bold;">KEPALA DINAS</p>
                <p style="margin: 60px 0 0 0; font-weight: bold;">____________________</p>
                <p style="margin: 5px 0 0 0; font-size: 11px;">NIP. ........................</p>
            </div>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>