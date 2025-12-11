@extends('admin.app')

@section('content')
<div class="bg-white rounded-2xl shadow-xl border border-purple-100 p-8 mt-10">

    <h2 class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-pink-600 
        bg-clip-text text-transparent mb-6">
        Detail Data KIA
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <p class="text-sm text-gray-500">Nomor KIA</p>
            <p class="font-semibold text-gray-800">{{ $kia->nomor_kia }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Nama Anak</p>
            <p class="font-semibold text-gray-800">{{ $kia->nama_anak }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Tempat Lahir</p>
            <p class="font-semibold text-gray-800">{{ $kia->tempat_lahir }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Tanggal Lahir</p>
            <p class="font-semibold text-gray-800">{{ $kia->tanggal_lahir }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Jenis Kelamin</p>
            <p class="font-semibold text-gray-800">
                {{ $kia->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Alamat</p>
            <p class="font-semibold text-gray-800">{{ $kia->alamat }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Alamat</p>
            <p class="font-semibold text-gray-800">{{ $kia->alamat }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Kecamatan</p>
            <p class="font-semibold text-gray-800">{{ $kia->kecamatan }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Nama Ibu</p>
            <p class="font-semibold text-gray-800">{{ $kia->nama_ibu }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Nama Ayah</p>
            <p class="font-semibold text-gray-800">{{ $kia->nama_ayah }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Status</p>
            <p class="font-semibold text-gray-800">{{ $kia->status }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Masa Beralaku</p>
            <p class="font-semibold text-gray-800">{{ $kia->masa_berlaku }}</p>
        </div>

        <div class="col-span-1 md:col-span-2">
            <p class="text-sm text-gray-500">Foto Anak</p>
            <img src="{{ Storage::url($kia->foto_anak) }}" 
                 class="w-40 h-40 object-cover rounded-xl border shadow mt-2">
        </div>

    </div>

    <div class="mt-6">
        <a href="{{ route('kia') }}"
            class="px-6 py-3 bg-gray-300 rounded-xl font-semibold hover:bg-gray-400 transition shadow">
            Kembali
        </a>
    </div>

</div>
@endsection
