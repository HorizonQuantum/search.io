@extends('admin.app')

@section('content')

    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-xl">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    <p class="text-green-700 text-sm mt-1">
                        <i class="fas fa-clock mr-1"></i> {{ now()->format('H:i') }}
                    </p>
                </div>
                <div class="ml-auto pl-3">
                    <button type="button" onclick="this.parentElement.parentElement.style.display='none'"
                        class="text-green-700 hover:text-green-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-xl">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                </div>
                <div class="ml-auto pl-3">
                    <button type="button" onclick="this.parentElement.parentElement.style.display='none'"
                        class="text-red-700 hover:text-red-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div class="mt-10">
        <div class="flex justify-between">
            <h3
                class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent mb-6">
                Data KIA
            </h3>

            <form action="{{ route('kia') }}" method="GET" class="max-w-md mb-4">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari data..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg 
                focus:ring-blue-500 focus:border-blue-500 bg-gray-50">

                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fa fa-search"></i>
                    </span>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-primary-100 overflow-hidden">

            <!-- Header Actions -->
            <div class="p-4 flex items-center justify-between bg-gradient-to-r from-primary-50 to-purple-50 border-b">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-id-card text-primary-600 text-lg"></i>
                    <p class="font-semibold text-gray-800">Daftar Data KIA</p>
                </div>

                <a href="{{ route('form') }}"
                    class="px-4 py-2 bg-primary-600 text-white rounded-xl shadow hover:bg-primary-700 transition">
                    <i class="fas fa-plus mr-2"></i>Tambah KIA
                </a>
            </div>

            <!-- Table Wrapper -->
            <div class="overflow-x-auto">
                <table class="w-full table-auto text-left">
                    <thead class="bg-primary-100 text-primary-700">
                        <tr>
                            <th class="px-6 py-3 font-semibold">No</th>
                            <th class="px-6 py-3 font-semibold">Nomor KIA</th>
                            <th class="px-6 py-3 font-semibold">Nama Lengkap</th>
                            <th class="px-6 py-3 font-semibold">Alamat</th>
                            <th class="px-6 py-3 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">

                        @if ($datas->isEmpty())
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-400 italic">
                                    Tidak ada data ditemukan.
                                </td>
                            </tr>
                        @else
                            @foreach ($datas as $index => $data)
                                <tr class="border-b hover:bg-primary-50 transition">

                                    {{-- Nomor baris dinamis berdasarkan pagination --}}
                                    <td class="px-6 py-4">
                                        {{ $datas->firstItem() + $index }}
                                    </td>

                                    <td class="px-6 py-4">{{ $data->nomor_kia }}</td>
                                    <td class="px-6 py-4 font-semibold">{{ $data->nama_anak }}</td>
                                    <td class="px-6 py-4">{{ $data->alamat }}</td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-3">

                                            <!-- Button View -->
                                            <a href="{{ route('kia.show', $data->id) }}"
                                                class="p-2 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <!-- Button Edit -->
                                            <a href="{{ route('kia.edit', $data->id) }}"
                                                class="p-2 rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Button Delete -->
                                            <form action="{{ route('kia.destroy', $data->id) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="p-2 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 transition">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                class="p-4 flex flex-col md:flex-row items-start md:items-center justify-between bg-primary-50 border-t space-y-3 md:space-y-0">

                <p class="text-sm text-gray-600">
                    @if ($datas->total() > 0)
                        Menampilkan <strong>{{ $datas->firstItem() }}</strong>–<strong>{{ $datas->lastItem() }}</strong>
                        dari <strong>{{ $datas->total() }}</strong> data
                    @else
                        Menampilkan 0 data
                    @endif
                </p>

                <div>
                    {{ $datas->appends(request()->only('q'))->links() }}
                </div>

            </div>
        </div>
    </div>
@endsection
