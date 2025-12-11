<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ktp;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KtpController extends Controller
{
    public function showKtp(Request $request){
        $query = Ktp::query();

        if ($request->has('q') && $request->q != '') {
            $search = $request->q;

            $query->where(function($q) use ($search) {
                $q->where('nik', 'LIKE', "%{$search}%")
                ->orWhere('nama_lengkap', 'LIKE', "%{$search}%")
                ->orWhere('alamat', 'LIKE', "%{$search}%")
                ->orWhere('tempat_lahir', 'LIKE', "%{$search}%");
            });
        }

        $datas = $query->latest()->paginate(10);

        return view('admin.ktp.ktp', compact('datas'));
    }
    
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'nik'               => 'required|unique:ktp,nik|max:16',
            'nama_lengkap'      => 'required|string|max:255',
            'tempat_lahir'      => 'required|string|max:255',
            'tanggal_lahir'     => 'required|date|before_or_equal:today|after_or_equal:1900-01-01',
            'jenis_kelamin'     => 'required|in:L,P',
            'alamat'            => 'required|string',
            'kecamatan'         => 'required|string',
            'kelurahan'         => 'required|string',
            'agama'             => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'kewarganegaraan'   => 'required|in:WNI,WNA',
            'foto'              => 'nullable|image|max:2048',
        ]);

        // Upload Foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('ktp', 'public');
        }

        $masa_berlaku = "Seumur Hidup";

        // Simpan Data
        Ktp::create([
            'nik'               => $validated['nik'],
            'nama_lengkap'      => $validated['nama_lengkap'],
            'tempat_lahir'      => $validated['tempat_lahir'],
            'tanggal_lahir'     => $validated['tanggal_lahir'],
            'jenis_kelamin'     => $validated['jenis_kelamin'],
            'alamat'            => $validated['alamat'],
            'kecamatan'         => $validated['kecamatan'],
            'kelurahan'         => $validated['kelurahan'],
            'agama'             => $validated['agama'],
            'status_perkawinan' => $validated['status_perkawinan'],
            'kewarganegaraan'   => $validated['kewarganegaraan'],
            'masa_berlaku'      => $masa_berlaku,
            'foto'              => $fotoPath,
            'user_id'           => Auth::id(),
        ]);

        return back()->with('success', 'Data KTP berhasil disimpan!');
    }

    public function edit($id)
    {
        $ktp = Ktp::findOrFail($id);
        return view('admin.ktp.edit', compact('ktp'));
    }

    public function update(Request $request, $id)
    {
        $ktp = Ktp::findOrFail($id);

        // Validasi dengan perbaikan unique rule untuk NIK
        $validated = $request->validate([
            'nik'               => 'required|max:16|unique:ktp,nik,' . $ktp->id,
            'nama_lengkap'      => 'required|string|max:255',
            'tempat_lahir'      => 'required|string|max:255',
            'tanggal_lahir'     => 'required|date|before_or_equal:today|after_or_equal:1900-01-01',
            'jenis_kelamin'     => 'required|in:L,P',
            'alamat'            => 'required|string',
            'kecamatan'         => 'required|string',
            'kelurahan'         => 'required|string',
            'agama'             => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'kewarganegaraan'   => 'required|in:WNI,WNA',
            'foto'              => 'nullable|image|max:2048',
        ]);

        // Data yang akan diupdate
        $updateData = [
            'nik'               => $validated['nik'],
            'nama_lengkap'      => $validated['nama_lengkap'],
            'tempat_lahir'      => $validated['tempat_lahir'],
            'tanggal_lahir'     => $validated['tanggal_lahir'],
            'jenis_kelamin'     => $validated['jenis_kelamin'],
            'alamat'            => $validated['alamat'],
            'kecamatan'         => $validated['kecamatan'],
            'kelurahan'         => $validated['kelurahan'],
            'kecamatan'         => $validated['kecamatan'],
            'kelurahan'         => $validated['kelurahan'],
            'agama'             => $validated['agama'],
            'status_perkawinan' => $validated['status_perkawinan'],
            'kewarganegaraan'   => $validated['kewarganegaraan'],
        ];

        // Jika upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($ktp->foto && Storage::disk('public')->exists($ktp->foto)) {
                Storage::disk('public')->delete($ktp->foto);
            }

            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('ktp', 'public');
            $updateData['foto'] = $fotoPath;
        }

        // Update semua data sekaligus
        $ktp->update($updateData);

        return redirect()->route('ktp')
            ->with('success', 'Data KTP berhasil diupdate');
    }

    public function destroy(Request $request, $id)
    {
        $ktp = Ktp::findOrFail($id);
        
        // Hapus foto jika ada - menggunakan Storage facade yang sudah di-import
        if ($ktp->foto) {
            if (Storage::disk('public')->exists($ktp->foto)) {
                Storage::disk('public')->delete($ktp->foto);
            }
        }
        
        // Hapus data KTP dari database
        $ktp->forceDelete();

        return redirect()->back()->with('success', 'Data KTP berhasil dihapus.');
    }

    public function show($id)
    {
        $ktp = Ktp::findOrFail($id);

        return view('admin.ktp.detail', compact('ktp'));
    }
}