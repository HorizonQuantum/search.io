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
            border-bottom: 3px double #059669;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            color: #059669;
            margin: 0;
        }
        .header h2 {
            font-size: 16px;
            color: #6b7280;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .stat-kia {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }
        .stat-ktp {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .detail-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        .detail-value {
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
            margin: 5px 0;
        }
        .detail-label {
            font-size: 11px;
            color: #64748b;
        }
        .summary {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
        }
        .summary h3 {
            color: #059669;
            margin: 0 0 15px 0;
            font-size: 14px;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #d1fae5;
        }
        .summary-item:last-child {
            border-bottom: none;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 11px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PEMERINTAH KOTA CIREBON</h1>
        <h2>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</h2>
        <h1 style="margin-top: 15px;">{{ $title }}</h1>
        <p style="color: #6b7280; margin-top: 5px;">Laporan Statistik Sistem Kependudukan</p>
    </div>

    <div style="text-align: right; margin-bottom: 20px; color: #6b7280; font-size: 11px;">
        {{ $tanggal_cetak }}
    </div>

    <div class="stats-grid">
        <div class="stat-card stat-kia">
            <div class="stat-label">TOTAL KIA</div>
            <div class="stat-value">{{ $kia_count }}</div>
            <div style="font-size: 11px; opacity: 0.8;">
                Kartu Identitas Anak
            </div>
        </div>
        
        <div class="stat-card stat-ktp">
            <div class="stat-label">TOTAL KTP</div>
            <div class="stat-value">{{ $ktp_count }}</div>
            <div style="font-size: 11px; opacity: 0.8;">
                Kartu Tanda Penduduk
            </div>
        </div>
    </div>

    <div style="text-align: center; margin: 30px 0;">
        <div style="display: inline-block; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); 
                    color: white; padding: 20px 40px; border-radius: 10px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <div style="font-size: 12px; opacity: 0.9;">TOTAL SELURUH DATA</div>
            <div style="font-size: 36px; font-weight: bold; margin: 5px 0;">{{ $total }}</div>
            <div style="font-size: 11px; opacity: 0.8;">KIA + KTP</div>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-item">
            <div class="detail-value">{{ $kia_aktif }}</div>
            <div class="detail-label">KIA Aktif</div>
        </div>
        <div class="detail-item">
            <div class="detail-value">{{ $kia_non_aktif }}</div>
            <div class="detail-label">KIA Non Aktif</div>
        </div>
        <div class="detail-item">
            <div class="detail-value">{{ $kia_count > 0 ? round(($kia_aktif / $kia_count) * 100, 1) : 0 }}%</div>
            <div class="detail-label">Persentase KIA Aktif</div>
        </div>
    </div>

    <div class="summary">
        <h3>📋 RINGKASAN DATA</h3>
        <div class="summary-item">
            <span>Total Data Kependudukan:</span>
            <span style="font-weight: bold;">{{ $total }} data</span>
        </div>
        <div class="summary-item">
            <span>Kartu Identitas Anak (KIA):</span>
            <span style="font-weight: bold;">{{ $kia_count }} data</span>
        </div>
        <div class="summary-item">
            <span>Kartu Tanda Penduduk (KTP):</span>
            <span style="font-weight: bold;">{{ $ktp_count }} data</span>
        </div>
        <div class="summary-item">
            <span>Rasio KIA : KTP:</span>
            <span style="font-weight: bold;">
                {{ $kia_count > 0 ? round($kia_count / $total * 100, 1) : 0 }}% : 
                {{ $ktp_count > 0 ? round($ktp_count / $total * 100, 1) : 0 }}%
            </span>
        </div>
    </div>

    <div style="background: #fef3c7; border: 1px solid #fbbf24; border-radius: 8px; padding: 15px; margin-top: 20px;">
        <h4 style="color: #92400e; margin: 0 0 10px 0; font-size: 12px;">📝 CATATAN</h4>
        <ul style="margin: 0; padding-left: 20px; color: #92400e; font-size: 11px;">
            <li>Data diambil dari sistem database terakhir</li>
            <li>Status KIA "Aktif" berarti masih dalam masa berlaku</li>
            <li>Laporan ini mencakup seluruh data yang tersimpan dalam sistem</li>
            <li>Periode laporan: Semua data hingga {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d F Y') }}</li>
        </ul>
    </div>

    <div class="footer">
        <div style="float: left; width: 50%;">
            <p style="margin: 0; font-size: 10px; color: #6b7280;">
                Dicetak oleh Sistem E-Kependudukan<br>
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