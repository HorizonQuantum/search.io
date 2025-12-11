@extends('admin.app')

@section('content')

    <div class="flex justify-between">
        <h2 class="text-2xl font-bold mb-6">
            Hasil Pencarian untuk:
            <span class="text-primary-600">"{{ $keyword }}"</span>
        </h2>
        <a href="{{ route('dashboard') }}">
            <div class="text-lg font-bold bg-gray-400 text-white rounded-lg p-3">Kembali</div>
        </a>
    </div>

    {{-- ==== HASIL KTP ==== --}}
    <div class="mb-10">
        <h3 class="text-lg font-semibold mb-3">Hasil KTP</h3>

        @if ($ktpResults->isEmpty())
            <p class="text-gray-400 italic">Tidak ada data KTP ditemukan.</p>
        @else
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3">NIK</th>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Alamat</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ktpResults as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $item->nik }}</td>
                                <td class="px-6 py-3">{{ $item->nama_lengkap }}</td>
                                <td class="px-6 py-3">{{ $item->alamat }}</td>
                                <td class="px-6 py-3 text-center">
                                    <a href="{{ route('ktp.show', $item->id) }}" class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $ktpResults->appends(['q' => $keyword, 'kia_page' => $kiaResults->currentPage()])->links() }}
                </div>
            </div>
        @endif
    </div>

    {{-- ==== HASIL KIA ==== --}}
    <div>
        <h3 class="text-lg font-semibold mb-3">Hasil KIA</h3>

        @if ($kiaResults->isEmpty())
            <p class="text-gray-400 italic">Tidak ada data KIA ditemukan.</p>
        @else
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3">Nomor KIA</th>
                            <th class="px-6 py-3">Nama Anak</th>
                            <th class="px-6 py-3">Alamat</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kiaResults as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3">{{ $item->nomor_kia }}</td>
                                <td class="px-6 py-3">{{ $item->nama_anak }}</td>
                                <td class="px-6 py-3">{{ $item->alamat }}</td>
                                <td class="px-6 py-3 text-center">
                                    <a href="{{ route('kia.show', $item->id) }}" class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $kiaResults->appends(['q' => $keyword, 'ktp_page' => $ktpResults->currentPage()])->links() }}
                </div>
            </div>
        @endif
    </div>

@endsection
