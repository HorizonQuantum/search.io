<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ktp;
use App\Models\Kia;

class DashboardController extends Controller
{
    public function showDashboard(){
        $ktpCount = Ktp::count();
        $kiaCount = Kia::count();
        $totalBerkas = $ktpCount + $kiaCount;
        $newKtp = Ktp::latest()->first()?->created_at?->diffForHumans() ?? 'Belum ada';
        $editKtp = Ktp::latest()->first()?->updated_at?->diffForHumans() ?? 'Belum ada';
        $newKia = Kia::latest()->first()?->created_at?->diffForHumans() ?? 'Belum ada';
        $editKia = Kia::latest()->first()?->updated_at?->diffForHumans() ?? 'Belum ada';

        return view('admin.dashboard.dashboard', [
            'ktpCount' => $ktpCount,
            'kiaCount' => $kiaCount,
            'totalBerkas' => $totalBerkas,
            'newKtp' => $newKtp,
            'editKtp' => $editKtp,
            'newKia' => $newKia,
            'editKia' => $editKia,
        ]);
    }

    public function search(Request $request)
    {
        $keyword = $request->q;

        if (!$keyword) {
            return redirect()->route('dashboard')->with('warning', 'Masukkan kata kunci pencarian.');
        }

        // Cari di KTP
        $ktpResults = Ktp::where('nik', 'LIKE', "%$keyword%")
            ->orWhere('nama_lengkap', 'LIKE', "%$keyword%")
            ->orWhere('alamat', 'LIKE', "%$keyword%")
            ->paginate(10, ['*'], 'ktp_page');

        // Cari di KIA
        $kiaResults = Kia::where('nomor_kia', 'LIKE', "%$keyword%")
            ->orWhere('nama_anak', 'LIKE', "%$keyword%")
            ->orWhere('alamat', 'LIKE', "%$keyword%")
            ->paginate(10, ['*'], 'kia_page');

        return view('admin.dashboard.dashboard-search-results', compact('keyword','ktpResults','kiaResults'));
    }
}
