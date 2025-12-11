@extends('admin.app')

@section('content')
    <div class="mt-6 flex justify-end">
        <a href="{{ route('kia') }}"
            class="px-6 py-3 bg-gray-300 rounded-xl font-semibold hover:bg-gray-400 transition shadow">
            Kembali
        </a>
    </div>
    
    <div class="bg-white rounded-2xl shadow-xl border border-purple-100 p-8 mt-10">
        <h2 class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-pink-600 bg-clip-text text-transparent mb-6">
            Edit Data KIA
        </h2>
        
        <!-- Notifikasi sukses -->
        @if (session('success'))
            <div class="p-4 mb-4 text-green-800 bg-green-100 rounded-xl border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('kia.update', $kia->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Data Dasar -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Nomor KIA</label>
                    <input type="text" name="nomor_kia"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        value="{{ old('nomor_kia', $kia->nomor_kia) }}" required>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Nama Anak</label>
                    <input type="text" name="nama_anak"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        value="{{ old('nama_anak', $kia->nama_anak) }}" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        value="{{ old('tempat_lahir', $kia->tempat_lahir) }}" required>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        value="{{ old('tanggal_lahir', $kia->tanggal_lahir) }}" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Jenis Kelamin</label>
                    <select name="jenis_kelamin"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <option value="L" {{ $kia->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $kia->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Status KIA</label>
                    <select name="status"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500" required>
                        <option value="aktif" {{ old('status', $kia->status) == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="non_aktif" {{ old('status', $kia->status) == 'non_aktif' ? 'selected' : '' }}>
                            Non Aktif
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Pilih "Aktif" jika KIA masih berlaku</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Kecamatan</label>
                    <select name="kecamatan"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <option value="Kejaksan" {{ $kia->kecamatan == 'Kejaksan' ? 'selected' : '' }}>Kejaksan</option>
                        <option value="Lemahwungkuk" {{ $kia->kecamatan == 'Lemahwungkuk' ? 'selected' : '' }}>Lemahwungkuk</option>
                        <option value="Pekalipan" {{ $kia->kecamatan == 'Pekalipan' ? 'selected' : '' }}>Pekalipan</option>
                        <option value="Kesambi" {{ $kia->kecamatan == 'Kesambi' ? 'selected' : '' }}>Kesambi</option>
                        <option value="Harjamukti" {{ $kia->kecamatan == 'Harjamukti' ? 'selected' : '' }}>Harjamukti</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Kelurahan</label>
                    <select name="kelurahan"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <option value="Kalijaga" {{ $kia->kelurahan == 'Kalijaga' ? 'selected' : '' }}>Kalijaga</option>
                        <option value="Harjamukti" {{ $kia->kelurahan == 'Harjamukti' ? 'selected' : '' }}>Harjamukti</option>
                        <option value="Kecapi" {{ $kia->kelurahan == 'Kecapi' ? 'selected' : '' }}>Kecapi</option>
                        <option value="Larangan" {{ $kia->kelurahan == 'Larangan' ? 'selected' : '' }}>Larangan</option>
                        <option value="Argasunya" {{ $kia->kelurahan == 'Argasunya' ? 'selected' : '' }}>Argasunya</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Alamat Lengkap</label>
                <textarea name="alamat" rows="3"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    required>{{ old('alamat', $kia->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Nama Ibu</label>
                    <input type="text" name="nama_ibu"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        value="{{ old('nama_ibu', $kia->nama_ibu) }}" required>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Nama Ayah</label>
                    <input type="text" name="nama_ayah"
                        class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                        value="{{ old('nama_ayah', $kia->nama_ayah) }}" required>
                </div>
            </div>

            <!-- Foto Anak -->
            <div>
                <label class="text-sm font-semibold text-gray-700">Foto Anak</label>
                <input type="file" name="foto_anak"
                    class="w-full mt-2 p-3 border rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    accept="image/*">

                @if ($kia->foto_anak)
                    <div class="mt-3">
                        <p class="text-sm mb-1 text-gray-600">Foto Saat Ini:</p>
                        <img src="{{ asset('storage/' . $kia->foto_anak) }}" alt="Foto Anak"
                            class="h-32 w-32 object-cover rounded-xl shadow border">
                    </div>
                @endif
            </div>

            <!-- === BAGIAN PERPANJANGAN === -->
            <div class="border-2 border-yellow-200 rounded-2xl p-6 bg-yellow-50 mt-8">
                <div class="flex items-center mb-4">
                    <div class="p-2 bg-yellow-100 rounded-lg mr-3">
                        <i class="fas fa-sync-alt text-yellow-600 text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">🔄 Perpanjangan Masa Berlaku</h3>
                </div>
                
                <!-- Checkbox Perpanjang -->
                <div class="flex items-center mb-4">
                    <input type="checkbox" name="perpanjang" id="perpanjang" value="1" 
                           class="w-5 h-5 text-primary-600 rounded focus:ring-primary-500">
                    <label for="perpanjang" class="ml-3 text-gray-700 font-medium cursor-pointer">
                        <span class="text-primary-600 font-bold">✓ Centang untuk memperpanjang 5 tahun</span>
                        <p class="text-sm text-gray-600 mt-1">
                            Masa berlaku akan ditambah <strong>5 tahun</strong> dari tanggal kadaluarsa sebelumnya
                        </p>
                    </label>
                </div>

                <!-- Info Masa Berlaku -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="bg-white p-4 rounded-xl border">
                        <p class="text-sm font-medium text-gray-600 mb-2">Masa Berlaku Saat Ini</p>
                        <div class="flex items-center">
                            <div class="p-2 rounded-lg mr-3 
                                @if($kia->masa_berlaku && now()->gt($kia->masa_berlaku)) 
                                    bg-red-100 text-red-600
                                @else
                                    bg-green-100 text-green-600
                                @endif">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div>
                                <p class="text-lg font-bold">
                                    @if($kia->masa_berlaku)
                                        {{ \Carbon\Carbon::parse($kia->masa_berlaku)->format('d/m/Y') }}
                                    @else
                                        <span class="text-gray-400">Belum diatur</span>
                                    @endif
                                </p>
                                @if($kia->masa_berlaku)
                                    @if(now()->gt($kia->masa_berlaku))
                                        <span class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded-full">
                                            ❌ Sudah Kadaluarsa
                                        </span>
                                    @else
                                        <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">
                                            ✅ Masih Berlaku
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl border">
                        <p class="text-sm font-medium text-gray-600 mb-2">Setelah Perpanjangan</p>
                        <div class="flex items-center">
                            <div class="p-2 rounded-lg mr-3 bg-blue-100 text-blue-600">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div>
                                <p id="setelah-perpanjangan" class="text-lg font-bold text-blue-600">
                                    @if($kia->masa_berlaku)
                                        {{ \Carbon\Carbon::parse($kia->masa_berlaku)->addYears(5)->format('d/m/Y') }}
                                    @else
                                        {{ now()->addYears(5)->format('d/m/Y') }}
                                    @endif
                                </p>
                                <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full" id="status-perpanjangan">
                                    📅 5 tahun tambahan
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Note -->
                <div class="mt-4 p-3 bg-blue-50 rounded-xl border border-blue-100">
                    <p class="text-sm text-blue-700 flex items-start">
                        <i class="fas fa-info-circle mt-1 mr-2"></i>
                        <span>
                            <strong>Catatan:</strong> Jika dicentang, masa berlaku akan diperpanjang otomatis saat data disimpan.
                            Status akan otomatis menjadi "Aktif" setelah perpanjangan.
                        </span>
                    </p>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-6 flex justify-between items-center">
                <a href="{{ route('kia') }}"
                    class="px-6 py-3 bg-gray-300 rounded-xl font-semibold hover:bg-gray-400 transition shadow">
                    Batal
                </a>
                
                <button type="submit"
                    class="px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold shadow-lg hover:bg-purple-700 transition flex items-center">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- JavaScript Sederhana -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxPerpanjang = document.getElementById('perpanjang');
        const setelahPerpanjangan = document.getElementById('setelah-perpanjangan');
        const statusPerpanjangan = document.getElementById('status-perpanjangan');
        
        function updatePreview() {
            const masaBerlakuLama = "{{ $kia->masa_berlaku }}";
            let tanggalBaru;
            
            if (checkboxPerpanjang.checked) {
                if (masaBerlakuLama) {
                    // Hitung dari masa berlaku lama
                    const tanggalLama = new Date(masaBerlakuLama);
                    tanggalLama.setFullYear(tanggalLama.getFullYear() + 5);
                    tanggalBaru = tanggalLama;
                } else {
                    // Jika belum ada masa berlaku, hitung dari sekarang
                    const sekarang = new Date();
                    sekarang.setFullYear(sekarang.getFullYear() + 5);
                    tanggalBaru = sekarang;
                }
                
                // Format tanggal
                const hari = String(tanggalBaru.getDate()).padStart(2, '0');
                const bulan = String(tanggalBaru.getMonth() + 1).padStart(2, '0');
                const tahun = tanggalBaru.getFullYear();
                
                setelahPerpanjangan.textContent = `${hari}/${bulan}/${tahun}`;
                setelahPerpanjangan.classList.remove('text-gray-400');
                setelahPerpanjangan.classList.add('text-green-600');
                statusPerpanjangan.textContent = '✅ Akan diperpanjang';
                statusPerpanjangan.className = 'text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full';
            } else {
                // Reset ke keadaan semula
                if (masaBerlakuLama) {
                    const tanggal = new Date(masaBerlakuLama);
                    const hari = String(tanggal.getDate()).padStart(2, '0');
                    const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
                    const tahun = tanggal.getFullYear();
                    setelahPerpanjangan.textContent = `${hari}/${bulan}/${tahun}`;
                } else {
                    setelahPerpanjangan.textContent = 'Belum diatur';
                    setelahPerpanjangan.classList.add('text-gray-400');
                }
                setelahPerpanjangan.classList.remove('text-green-600');
                statusPerpanjangan.textContent = '📅 5 tahun tambahan';
                statusPerpanjangan.className = 'text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full';
            }
        }
        
        // Event listener
        checkboxPerpanjang.addEventListener('change', updatePreview);
        
        // Juga update status dropdown jika dicentang
        checkboxPerpanjang.addEventListener('change', function() {
            const statusSelect = document.querySelector('select[name="status"]');
            if (this.checked) {
                // Otomatis set ke aktif jika dicentang
                statusSelect.value = 'aktif';
            }
        });
        
        // Inisialisasi awal
        updatePreview();
    });
    </script>
@endsection