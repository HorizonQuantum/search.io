@extends('admin.app')

@section('content')
<div class="bg-white rounded-2xl shadow-xl border border-purple-100 p-8 mt-10">

    <h2 class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-pink-600 
        bg-clip-text text-transparent mb-6">
        Detail Data KTP
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <p class="text-sm text-gray-500">NIK</p>
            <p class="font-semibold text-gray-800">{{ $ktp->nik }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Nama Lengkap</p>
            <p class="font-semibold text-gray-800">{{ $ktp->nama_lengkap }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Tempat Lahir</p>
            <p class="font-semibold text-gray-800">{{ $ktp->tempat_lahir }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Tanggal Lahir</p>
            <p class="font-semibold text-gray-800">{{ $ktp->tanggal_lahir }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Jenis Kelamin</p>
            <p class="font-semibold text-gray-800">
                {{ $ktp->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Alamat</p>
            <p class="font-semibold text-gray-800">{{ $ktp->alamat }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Kecamatan</p>
            <p class="font-semibold text-gray-800">{{ $ktp->kecamatan }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Kelurahan</p>
            <p class="font-semibold text-gray-800">{{ $ktp->kelurahan }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Agama</p>
            <p class="font-semibold text-gray-800">{{ $ktp->agama }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Status Perkawinan</p>
            <p class="font-semibold text-gray-800">{{ $ktp->status_perkawinan }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Kewarganegaraan</p>
            <p class="font-semibold text-gray-800">{{ $ktp->kewarganegaraan }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Masa Beralaku</p>
            <p class="font-semibold text-gray-800">{{ $ktp->masa_berlaku }}</p>
        </div>

        <div class="col-span-1 md:col-span-2">
            <p class="text-sm text-gray-500">Foto</p>
            <img src="{{ Storage::url($ktp->foto) }}" 
                 class="w-40 h-40 object-cover rounded-xl border shadow mt-2">
        </div>

    </div>

    <div class="mt-6">
        <a href="{{ route('ktp') }}"
            class="px-6 py-3 bg-gray-300 rounded-xl font-semibold hover:bg-gray-400 transition shadow">
            Kembali
        </a>
    </div>

</div>
@endsection
