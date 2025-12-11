<?php

namespace App\Http\Controllers;

use App\Models\Kia;
use App\Models\Ktp;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function cetakKia(Request $request)
    {
        $request->validate([
            'tgl_mulai' => 'nullable|date',
            'tgl_selesai' => 'nullable|date|after_or_equal:tgl_mulai',
            'status' => 'nullable|in:aktif,non_aktif',
            'kecamatan' => 'nullable|string',
        ]);

        $query = Kia::query();

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('created_at', '>=', $request->tgl_mulai);
        }
        
        if ($request->filled('tgl_selesai')) {
            $query->whereDate('created_at', '<=', $request->tgl_selesai);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        $dataKia = $query->orderBy('created_at', 'desc')->get();
        $total = $dataKia->count();
        $totalAktif = $dataKia->where('status', 'aktif')->count();
        $totalNonAktif = $dataKia->where('status', 'non_aktif')->count();

        $data = [
            'title' => 'LAPORAN DATA KARTU IDENTITAS ANAK (KIA)',
            'periode' => $request->tgl_mulai && $request->tgl_selesai 
                ? Carbon::parse($request->tgl_mulai)->format('d/m/Y') . ' - ' . Carbon::parse($request->tgl_selesai)->format('d/m/Y')
                : 'Semua Periode',
            'total' => $total,
            'total_aktif' => $totalAktif,
            'total_non_aktif' => $totalNonAktif,
            'data' => $dataKia,
            'tanggal_cetak' => Carbon::now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
            'filter' => $request->all(),
        ];

        $pdf = Pdf::loadView('admin.reports.cetak-kia', $data);

        return $pdf->download('laporan-kia-' . now()->format('Y-m-d') . '.pdf');
        
        return $pdf->stream('laporan-kia-' . now()->format('Y-m-d') . '.pdf');
    }

    public function cetakKtp(Request $request)
    {
        $request->validate([
            'tgl_mulai' => 'nullable|date',
            'tgl_selesai' => 'nullable|date|after_or_equal:tgl_mulai',
            'kecamatan' => 'nullable|string',
            'agama' => 'nullable|string',
            'status_perkawinan' => 'nullable|string',
        ]);

        $query = Ktp::query();

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('created_at', '>=', $request->tgl_mulai);
        }
        
        if ($request->filled('tgl_selesai')) {
            $query->whereDate('created_at', '<=', $request->tgl_selesai);
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->filled('agama')) {
            $query->where('agama', $request->agama);
        }

        if ($request->filled('status_perkawinan')) {
            $query->where('status_perkawinan', $request->status_perkawinan);
        }

        $dataKtp = $query->orderBy('created_at', 'desc')->get();
        $total = $dataKtp->count();

        $stats = [
            'agama' => $dataKtp->groupBy('agama')->map->count(),
            'status_perkawinan' => $dataKtp->groupBy('status_perkawinan')->map->count(),
            'kecamatan' => $dataKtp->groupBy('kecamatan')->map->count(),
        ];

        $data = [
            'title' => 'LAPORAN DATA KARTU TANDA PENDUDUK (KTP)',
            'periode' => $request->tgl_mulai && $request->tgl_selesai 
                ? Carbon::parse($request->tgl_mulai)->format('d/m/Y') . ' - ' . Carbon::parse($request->tgl_selesai)->format('d/m/Y')
                : 'Semua Periode',
            'total' => $total,
            'data' => $dataKtp,
            'stats' => $stats,
            'tanggal_cetak' => Carbon::now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
            'filter' => $request->all(),
        ];

        $pdf = Pdf::loadView('admin.reports.cetak-ktp', $data);
        
        return $pdf->download('laporan-ktp-' . now()->format('Y-m-d') . '.pdf');
    }

    public function cetakGabungan(Request $request)
    {
        $kiaCount = Kia::count();
        $ktpCount = Ktp::count();
        $total = $kiaCount + $ktpCount;

        $data = [
            'title' => 'LAPORAN GABUNGAN DATA KIA & KTP',
            'kia_count' => $kiaCount,
            'ktp_count' => $ktpCount,
            'total' => $total,
            'kia_aktif' => Kia::where('status', 'aktif')->count(),
            'kia_non_aktif' => Kia::where('status', 'non_aktif')->count(),
            'tanggal_cetak' => Carbon::now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
        ];

        $pdf = Pdf::loadView('admin.reports.cetak-gabungan', $data);

        return $pdf->download('laporan-gabungan-' . now()->format('Y-m-d') . '.pdf');
        
        return $pdf->stream('laporan-gabungan-' . now()->format('Y-m-d') . '.pdf');
    }
}