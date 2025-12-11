@extends('admin.app')

@section('content')
    @if ($errors->any())
        <div class="p-4 mb-4 text-red-700 bg-red-100 rounded-lg">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-xl border border-purple-100 p-8 mt-10">
        <h2 class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-pink-600 bg-clip-text text-transparent mb-6">
            Input Data KTP
        </h2>

        <form action="{{ route('ktp.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label class="text-sm font-semibold text-gray-700">NIK</label>
                <input type="text" name="nik"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan NIK" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama_lengkap"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan nama lengkap" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Tempat Lahir</label>
                <input type="text" name="tempat_lahir"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan tempat lahir" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Jenis Kelamin</label>
                <select name="jenis_kelamin"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Jenis Kelamin~</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Alamat</label>
                <input type="text" name="alamat"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan alamat lengkap" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Kecamatan</label>
                <select name="kecamatan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Kecamatan~</option>
                    <option value="Kejaksan">Kejaksan</option>
                    <option value="Lemahwungkuk">Lemahwungkuk</option>
                    <option value="Pekalipan">Pekalipan</option>
                    <option value="Kesambi">Kesambi</option>
                    <option value="Harjamukti">Harjamukti</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Kelurahan</label>
                <select name="kelurahan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Kelurahan~</option>
                    <option value="Kalijaga">Kalijaga</option>
                    <option value="Harjamukti">Harjamukti</option>
                    <option value="Kecapi">Kecapi</option>
                    <option value="Larangan">Larangan</option>
                    <option value="Argasunya">Argasunya</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Agama</label>
                <select name="agama"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Agama~</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Status Perkawinan</label>
                <select name="status_perkawinan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Status Perkawinan~</option>
                    <option value="Belum Kawin">Belum Kawin</option>
                    <option value="Kawin">Kawin</option>
                    <option value="Cerai Hidup">Cerai Hidup</option>
                    <option value="Cerai Mati">Cerai Mati</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold">Kewarganegaraan</label>
                <select name="kewarganegaraan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Kewarganegaraan~</option>
                    <option value="WNI">WNI</option>
                    <option value="WNA">WNA</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Foto</label>
                <input type="file" name="foto"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    required>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold shadow-lg hover:bg-purple-700 transition">
                    <i class="fas fa-save mr-2"></i> Simpan Data KTP
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-xl border border-purple-100 p-8 mt-10">
        <h2 class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-pink-600 bg-clip-text text-transparent mb-6">
            Input Data KIA
        </h2>

        <form action="{{ route('kia.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label class="text-sm font-semibold text-gray-700">Nomor KIA</label>
                <input type="text" name="nomor_kia"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan Nomor KIA" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Nama Anak</label>
                <input type="text" name="nama_anak"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan nama anak" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Tempat Lahir</label>
                <input type="text" name="tempat_lahir"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan tempat lahir" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Jenis Kelamin</label>
                <select name="jenis_kelamin"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Jenis Kelamin~</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Kecamatan</label>
                <select name="kecamatan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Kecamatan~</option>
                    <option value="Kejaksan">Kejaksan</option>
                    <option value="Lemahwungkuk">Lemahwungkuk</option>
                    <option value="Pekalipan">Pekalipan</option>
                    <option value="Kesambi">Kesambi</option>
                    <option value="Harjamukti">Harjamukti</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Kelurahan</label>
                <select name="kelurahan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">~Pilih Kelurahan~</option>
                    <option value="Kalijaga">Kalijaga</option>
                    <option value="Harjamukti">Harjamukti</option>
                    <option value="Kecapi">Kecapi</option>
                    <option value="Larangan">Larangan</option>
                    <option value="Argasunya">Argasunya</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Alamat</label>
                <input type="text" name="alamat"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan alamat" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Nama Ibu</label>
                <input type="text" name="nama_ibu"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan nama ibu" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Nama Ayah</label>
                <input type="text" name="nama_ayah"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Masukkan nama ayah" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Foto Anak</label>
                <input type="file" name="foto_anak"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    required>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold shadow-lg hover:bg-purple-700 transition">
                    <i class="fas fa-save mr-2"></i> Simpan Data KIA
                </button>
            </div>
        </form>
    </div>
@endsection