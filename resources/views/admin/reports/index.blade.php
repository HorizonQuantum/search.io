@extends('admin.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">📊 Cetak Laporan</h1>
    <p class="text-gray-600 mb-8">Pilih jenis laporan - data akan otomatis terdownload</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white rounded-2xl shadow-lg border border-purple-100 p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-purple-100 rounded-xl mr-4">
                    <i class="fas fa-child text-2xl text-purple-600"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Kartu Identitas Anak</h3>
                    <p class="text-gray-600">Total: {{ \App\Models\Kia::count() }} data</p>
                </div>
            </div>
            
            <form action="{{ route('reports.cetak.kia') }}" method="GET" id="formKia">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Periode Tanggal</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="tgl_mulai" class="w-full p-2 border rounded-lg">
                            <input type="date" name="tgl_selesai" class="w-full p-2 border rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status KIA</label>
                        <select name="status" class="w-full p-2 border rounded-lg">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="non_aktif">Non Aktif</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                        <select name="kecamatan" class="w-full p-2 border rounded-lg">
                            <option value="">Semua Kecamatan</option>
                            <option value="Kejaksan">Kejaksan</option>
                            <option value="Lemahwungkuk">Lemahwungkuk</option>
                            <option value="Pekalipan">Pekalipan</option>
                            <option value="Kesambi">Kesambi</option>
                            <option value="Harjamukti">Harjamukti</option>
                        </select>
                    </div>
                    
                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition flex items-center justify-center">
                            <i class="fas fa-download mr-2"></i> Download Laporan KIA
                        </button>
                        <p class="text-xs text-gray-500 text-center mt-2">
                            PDF akan otomatis terdownload
                        </p>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-blue-100 p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-blue-100 rounded-xl mr-4">
                    <i class="fas fa-id-card text-2xl text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Kartu Tanda Penduduk</h3>
                    <p class="text-gray-600">Total: {{ \App\Models\Ktp::count() }} data</p>
                </div>
            </div>
            
            <form action="{{ route('reports.cetak.ktp') }}" method="GET" id="formKtp">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Periode Tanggal</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" name="tgl_mulai" class="w-full p-2 border rounded-lg">
                            <input type="date" name="tgl_selesai" class="w-full p-2 border rounded-lg">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                        <select name="kecamatan" class="w-full p-2 border rounded-lg">
                            <option value="">Semua Kecamatan</option>
                            <option value="Kejaksan">Kejaksan</option>
                            <option value="Lemahwungkuk">Lemahwungkuk</option>
                            <option value="Pekalipan">Pekalipan</option>
                            <option value="Kesambi">Kesambi</option>
                            <option value="Harjamukti">Harjamukti</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                        <select name="agama" class="w-full p-2 border rounded-lg">
                            <option value="">Semua Agama</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan</label>
                        <select name="status_perkawinan" class="w-full p-2 border rounded-lg">
                            <option value="">Semua Status</option>
                            <option value="Belum Kawin">Belum Kawin</option>
                            <option value="Kawin">Kawin</option>
                            <option value="Cerai Hidup">Cerai Hidup</option>
                            <option value="Cerai Mati">Cerai Mati</option>
                        </select>
                    </div>
                    
                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center justify-center">
                            <i class="fas fa-download mr-2"></i> Download Laporan KTP
                        </button>
                        <p class="text-xs text-gray-500 text-center mt-2">
                            PDF akan otomatis terdownload
                        </p>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-green-100 p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-green-100 rounded-xl mr-4">
                    <i class="fas fa-chart-pie text-2xl text-green-600"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Laporan Gabungan</h3>
                    <p class="text-gray-600">Statistik lengkap KIA & KTP</p>
                </div>
            </div>
            
            <div class="mb-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <p class="text-sm text-purple-700">Total KIA</p>
                        <p class="text-2xl font-bold text-purple-800">{{ \App\Models\Kia::count() }}</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-sm text-blue-700">Total KTP</p>
                        <p class="text-2xl font-bold text-blue-800">{{ \App\Models\Ktp::count() }}</p>
                    </div>
                </div>
            </div>
            
            <form action="{{ route('reports.cetak.gabungan') }}" method="GET" id="formGabungan">
                <div class="pt-4">
                    <button type="submit" 
                            class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center">
                        <i class="fas fa-download mr-2"></i> Download Laporan Gabungan
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-2">
                        PDF akan otomatis terdownload
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="loading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-8 rounded-2xl shadow-2xl text-center max-w-sm">
        <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-purple-600 mx-auto mb-4"></div>
        <p class="text-lg font-semibold text-gray-800">Menyiapkan Laporan...</p>
        <p class="text-gray-600 mt-2">Harap tunggu sebentar</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const forms = ['formKia', 'formKtp', 'formGabungan'];
    const loading = document.getElementById('loading');
    
    forms.forEach(formId => {
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener('submit', function(e) {
                loading.classList.remove('hidden');
                
                setTimeout(() => {
                    loading.classList.add('hidden');
                }, 1000);
            });
        }
    });
    
    window.addEventListener('pageshow', function() {
        loading.classList.add('hidden');
    });
});
</script>
@endsection