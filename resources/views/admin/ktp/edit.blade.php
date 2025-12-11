@extends('admin.app')

@section('content')
    <div class="mt-6 flex justify-end">
        <a href="{{ route('ktp') }}"
            class="px-6 py-3 bg-gray-300 rounded-xl font-semibold hover:bg-gray-400 transition shadow">
            Kembali
        </a>
    </div>
    <div class="bg-white rounded-2xl shadow-xl border border-purple-100 p-8 mt-10">
        <h2 class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-pink-600 bg-clip-text text-transparent mb-6">
            Edit Data KTP
        </h2>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <h3 class="text-red-800 font-semibold mb-2">Terjadi kesalahan:</h3>
                <ul class="list-disc list-inside text-red-600 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('ktp.update', $ktp->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- NIK --}}
            <div>
                <label class="text-sm font-semibold text-gray-700">NIK</label>
                <input type="text" name="nik" value="{{ old('nik', $ktp->nik) }}"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('nik') border-red-500 @enderror"
                    maxlength="16" required>
                @error('nik')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Lengkap --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $ktp->nama_lengkap) }}"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('nama_lengkap') border-red-500 @enderror"
                    required>
                @error('nama_lengkap')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tempat Lahir --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $ktp->tempat_lahir) }}"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('tempat_lahir') border-red-500 @enderror"
                    required>
                @error('tempat_lahir')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Lahir --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                    value="{{ old('tanggal_lahir', $ktp->tanggal_lahir ? \Carbon\Carbon::parse($ktp->tanggal_lahir)->format('Y-m-d') : '') }}"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('tanggal_lahir') border-red-500 @enderror"
                    max="{{ date('Y-m-d') }}" min="1900-01-01" required>
                @error('tanggal_lahir')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jenis Kelamin --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Jenis Kelamin</label>
                <select name="jenis_kelamin"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('jenis_kelamin') border-red-500 @enderror">
                    <option value="L" {{ old('jenis_kelamin', $ktp->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                        Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $ktp->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                        Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Kecamatan</label>
                <select name="kecamatan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="Kejaksan" {{ $ktp->kecamatan == 'Kejaksan' ? 'selected' : '' }}>Kejaksan</option>
                    <option value="Lemahwungkuk" {{ $ktp->kecamatan == 'Lemahwungkuk' ? 'selected' : '' }}>Lemahwungkuk</option>
                    <option value="Pekalipan" {{ $ktp->kecamatan == 'Pekalipan' ? 'selected' : '' }}>Pekalipan</option>
                    <option value="Kesambi" {{ $ktp->kecamatan == 'Kesambi' ? 'selected' : '' }}>Kesambi</option>
                    <option value="Harjamukti" {{ $ktp->kecamatan == 'Harjamukti' ? 'selected' : '' }}>Harjamukti</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Kelurahan</label>
                <select name="kelurahan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="Kalijaga" {{ $ktp->kelurahan == 'Kalijaga' ? 'selected' : '' }}>Kalijaga</option>
                    <option value="Harjamukti" {{ $ktp->kelurahan == 'Harjamukti' ? 'selected' : '' }}>Harjamukti,</option>
                    <option value="Kecapi" {{ $ktp->kelurahan == 'Kecapi' ? 'selected' : '' }}>Kecapi</option>
                    <option value="Larangan" {{ $ktp->kelurahan == 'Larangan' ? 'selected' : '' }}>Larangan</option>
                    <option value="Argasunya" {{ $ktp->kelurahan == 'Argasunya' ? 'selected' : '' }}>Argasunya</option>
                </select>
            </div>

            {{-- Alamat --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Alamat</label>
                <textarea name="alamat"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('alamat') border-red-500 @enderror"
                    rows="3" required>{{ old('alamat', $ktp->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Agama --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Agama</label>
                <select name="agama"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('agama') border-red-500 @enderror">
                    @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                        <option value="{{ $agama }}" {{ old('agama', $ktp->agama) == $agama ? 'selected' : '' }}>
                            {{ $agama }}
                        </option>
                    @endforeach
                </select>
                @error('agama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Perkawinan --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Status Perkawinan</label>
                <select name="status_perkawinan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('status_perkawinan') border-red-500 @enderror">
                    @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status_perkawinan', $ktp->status_perkawinan) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
                @error('status_perkawinan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kewarganegaraan --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Kewarganegaraan</label>
                <select name="kewarganegaraan"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('kewarganegaraan') border-red-500 @enderror">
                    <option value="WNI" {{ old('kewarganegaraan', $ktp->kewarganegaraan) == 'WNI' ? 'selected' : '' }}>
                        WNI</option>
                    <option value="WNA" {{ old('kewarganegaraan', $ktp->kewarganegaraan) == 'WNA' ? 'selected' : '' }}>
                        WNA</option>
                </select>
                @error('kewarganegaraan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto --}}
            <div class="mt-4">
                <label class="text-sm font-semibold text-gray-700">Foto Saat Ini</label><br>
                @if ($ktp->foto)
                    <img src="{{ asset('storage/' . $ktp->foto) }}" alt="Foto KTP" class="w-32 rounded-lg shadow mt-2">
                    <p class="text-gray-500 text-sm mt-1">Kosongkan jika tidak ingin mengganti foto</p>
                @else
                    <p class="text-gray-500 text-sm">Tidak ada foto</p>
                @endif

                <label class="text-sm font-semibold text-gray-700 mt-4 block">Upload Foto Baru (opsional)</label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('foto') border-red-500 @enderror">
                @error('foto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="pt-6">
                <button type="submit"
                    class="px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold shadow-lg hover:bg-purple-700 transition">
                    <i class="fas fa-save mr-2"></i> Update Data
                </button>
            </div>
        </form>
    </div>
@endsection
