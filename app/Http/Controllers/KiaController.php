<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KiaController extends Controller
{
    public function showKia(Request $request){
        $query = Kia::query();

        if ($request->has('q') && $request->q != '') {
            $search = $request->q;

            $query->where(function($q) use ($search) {
                $q->where('nomor_kia', 'LIKE', "%{$search}%")
                ->orWhere('nama_anak', 'LIKE', "%{$search}%")
                ->orWhere('nama_ibu', 'LIKE', "%{$search}%")
                ->orWhere('nama_ayah', 'LIKE', "%{$search}%")
                ->orWhere('alamat', 'LIKE', "%{$search}%");
            });
        }

        $datas = $query->latest()->paginate(10);

        return view('admin.kia.kia', compact('datas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kia'     => 'required|unique:kia,nomor_kia|max:20',
            'nama_anak'     => 'required|string|max:255',
            'tempat_lahir'  => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required|string',
            'kecamatan'     => 'required|string',
            'kelurahan'     => 'required|string',
            'nama_ibu'      => 'required|string|max:255',
            'nama_ayah'     => 'required|string|max:255',
            'foto_anak'     => 'nullable|image|max:2048',
        ]);
        
        $tanggalLahir = Carbon::parse($validated['tanggal_lahir']);
        $usiaSekarang = $tanggalLahir->diffInYears(now());
        
        $masaBerlaku = now()->addYears(5);
        
        if ($usiaSekarang >= 12) { 
            $usiaSaatKadaluarsa = $tanggalLahir->copy()->addYears(17)->diffInYears(now());
            
            if ($usiaSaatKadaluarsa <= 5) {
                $masaBerlaku = $tanggalLahir->copy()->addYears(17)->subDay();
            }
        }
        
        $status = 'aktif';
        
        $fotoPath = null;
        if ($request->hasFile('foto_anak')) {
            $fotoPath = $request->file('foto_anak')->store('kia', 'public');
        }
        
        Kia::create([
            'nomor_kia'     => $validated['nomor_kia'],
            'nama_anak'     => $validated['nama_anak'],
            'tempat_lahir'  => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'alamat'        => $validated['alamat'],
            'kecamatan'     => $validated['kecamatan'],
            'kelurahan'     => $validated['kelurahan'],
            'nama_ibu'      => $validated['nama_ibu'],
            'nama_ayah'     => $validated['nama_ayah'],
            'foto_anak'     => $fotoPath,
            'user_id'       => Auth::id(),
            'masa_berlaku'  => $masaBerlaku, 
            'status'        => $status,
        ]);
        
        return back()->with('success', 'Data KIA berhasil disimpan! Masa berlaku: ' . 
               $masaBerlaku->format('d-m-Y') . ' (Status: ' . $status . ')');
    }

    public function edit($id)
    {
        $kia = Kia::findOrFail($id);
        return view('admin.kia.edit', compact('kia'));
    }

    public function update(Request $request, $id)
    {
        $kia = Kia::findOrFail($id);
        
        $validated = $request->validate([
            'nomor_kia'     => 'required|string|max:20|unique:kia,nomor_kia,' . $kia->id,
            'nama_anak'     => 'required|string|max:255',
            'tempat_lahir'  => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required|string',
            'kecamatan'     => 'required|string',
            'kelurahan'     => 'required|string',
            'nama_ibu'      => 'required|string|max:255',
            'nama_ayah'     => 'required|string|max:255',
            'foto_anak'     => 'nullable|image|max:2048',
            'status'        => 'required|in:aktif,non_aktif',
        ]);
        
        if ($request->has('perpanjang') && $request->perpanjang == '1') {
            if (!$kia->masa_berlaku) {
                $masaBerlakuBaru = now()->addYears(5);
            } else {
                $masaBerlakuBaru = Carbon::parse($kia->masa_berlaku)->addYears(5);
            }
        } else {
            $masaBerlakuBaru = $kia->masa_berlaku;
        }
        
        $updateData = [
            'nomor_kia'     => $validated['nomor_kia'],
            'nama_anak'     => $validated['nama_anak'],
            'tempat_lahir'  => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'alamat'        => $validated['alamat'],
            'kecamatan'     => $validated['kecamatan'],
            'kelurahan'     => $validated['kelurahan'],
            'nama_ibu'      => $validated['nama_ibu'],
            'nama_ayah'     => $validated['nama_ayah'],
            'status'        => $validated['status'], 
            'masa_berlaku'  => $masaBerlakuBaru,
        ];
        
        if ($request->hasFile('foto_anak')) {
            if ($kia->foto_anak && Storage::disk('public')->exists($kia->foto_anak)) {
                Storage::disk('public')->delete($kia->foto_anak);
            }
            
            $fotoPath = $request->file('foto_anak')->store('kia', 'public');
            $updateData['foto_anak'] = $fotoPath;
        }
        
        $kia->update($updateData);
        
        $message = 'Data KIA berhasil diperbarui';
        if ($request->has('perpanjang') && $request->perpanjang == '1') {
            $message .= ' dan diperpanjang 5 tahun';
            if ($masaBerlakuBaru) {
                $message .= ' hingga ' . Carbon::parse($masaBerlakuBaru)->format('d-m-Y');
            }
        }
        
        return redirect()->route('kia')
            ->with('success', $message);
    }

    public function destroy(Request $request, $id)
    {
        $kia = Kia::findOrFail($id);

        // Hapus foto jika ada
        if ($kia->foto_anak) {
            if (Storage::disk('public')->exists($kia->foto_anak)) {
                Storage::disk('public')->delete($kia->foto_anak);
            }
        }

        // Hapus data
        $kia->forceDelete();

        return redirect()->back()->with('success', 'Data KIA berhasil dihapus.');
    }

    public function show($id)
    {
        $kia = Kia::findOrFail($id);

        return view('admin.kia.detail', compact('kia'));
    }

}
