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
            border-bottom: 3px double #4f46e5;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0;
        }
        .header h2 {
            font-size: 16px;
            color: #6b7280;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        .info-item {
            background: #f1f5f9;
            padding: 10px;
            border-radius: 6px;
            border-left: 4px solid #4f46e5;
        }
        .info-item strong {
            display: block;
            color: #475569;
            margin-bottom: 5px;
        }
        .info-item span {
            color: #1e293b;
            font-weight: bold;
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
            background: #4f46e5;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .status-aktif {
            background: #10b981;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            display: inline-block;
        }
        .status-non_aktif {
            background: #ef4444;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            display: inline-block;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 11px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>PEMERINTAH KOTA CIREBON</h1>
        <h2>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</h2>
        <h1 style="margin-top: 15px;">{{ $title }}</h1>
        <p style="color: #6b7280; margin-top: 5px;">Periode: {{ $periode }}</p>
    </div>

    <div class="info-box">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <h3 style="margin: 0; color: #4f46e5; font-size: 14px;">📊 STATISTIK LAPORAN</h3>
            <p style="margin: 0; color: #6b7280;">{{ $tanggal_cetak }}</p>
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <strong>Total Data</strong>
                <span>{{ $total }}</span>
            </div>
            <div class="info-item">
                <strong>KIA Aktif</strong>
                <span>{{ $total_aktif }}</span>
            </div>
            <div class="info-item">
                <strong>KIA Non Aktif</strong>
                <span>{{ $total_non_aktif }}</span>
            </div>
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
                    <th width="100">Nomor KIA</th>
                    <th width="150">Nama Anak</th>
                    <th width="80">Kecamatan</th>
                    <th width="100">Masa Berlaku</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td>{{ $item->nomor_kia }}</td>
                    <td>{{ $item->nama_anak }}</td>
                    <td>{{ $item->kecamatan }}</td>
                    <td>
                        @if($item->masa_berlaku)
                            {{ \Carbon\Carbon::parse($item->masa_berlaku)->format('d/m/Y') }}
                            @php
                                $sisaHari = \Carbon\Carbon::parse($item->masa_berlaku)->diffInDays(now(), false) * -1;
                            @endphp
                            <br>
                            @if($sisaHari < 0)
                                <span class="badge badge-danger">Kadaluarsa</span>
                            @elseif($sisaHari <= 90)
                                <span class="badge badge-warning">{{ $sisaHari }} hari</span>
                            @else
                                <span class="badge badge-success">Masih {{ $sisaHari }} hari</span>
                            @endif
                        @else
                            <span style="color: #9ca3af;">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" align="center" style="padding: 20px; color: #9ca3af;">
                        Tidak ada data KIA untuk periode yang dipilih
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div style="float: left; width: 50%;">
            <p style="margin: 0; font-size: 10px; color: #6b7280;">
                Dicetak oleh Sistem E-KIA<br>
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