@extends('admin.app')

@section('content')
    <div class="flex justify-between">
        <div class="mb-8">
            <h1
                class="text-3xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent mb-2">
                Selamat Datang, {{ Auth::user()->name }}! 👋
            </h1>
            <p class="text-gray-600">Berikut adalah ringkasan data sistem KTP dan KIA</p>
        </div>

        <!-- Search System -->
        <form action="{{ route('dashboard.search') }}" method="GET" class="max-w-xl mb-8">
            <div class="relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari KTP / KIA..."
                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl bg-gray-50
            focus:ring-primary-500 focus:border-primary-500 shadow-sm">

                <span class="absolute left-4 top-3.5 text-gray-400">
                    <i class="fa fa-search"></i>
                </span>
            </div>
        </form>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-rowss-3 gap-6">
        <!-- Left Column - Stats Grid (2/3 width) -->
        <div class="lg:row-span-2">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <!-- Total KTP -->
                <div
                    class="bg-gradient-to-br from-white to-primary-50 rounded-2xl p-6 shadow-lg border border-primary-100 transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Data KTP</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $ktpCount }}</p>
                            <p class="text-sm text-green-600 mt-1 flex items-center">
                                <i class="fas fa-arrow-up mr-1"></i>
                                +12% dari bulan lalu
                            </p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-id-card text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total KIA -->
                <div
                    class="bg-gradient-to-br from-white to-purple-50 rounded-2xl p-6 shadow-lg border border-purple-100 transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Data KIA</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $kiaCount }}</p>
                            <p class="text-sm text-green-600 mt-1 flex items-center">
                                <i class="fas fa-arrow-up mr-1"></i>
                                +8% dari bulan lalu
                            </p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-baby text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Data Baru Bulan Ini -->
                <div
                    class="bg-gradient-to-br from-white to-pink-50 rounded-2xl p-6 shadow-lg border border-pink-100 transform transition-all duration-500 hover:scale-105 hover:shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Data Baru</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalBerkas }}</p>
                            <p class="text-sm text-blue-600 mt-1 flex items-center">
                                <i class="fas fa-calendar mr-1"></i>
                                Bulan ini
                            </p>
                        </div>
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-chart-line text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Recent Activity (1/3 width) -->
            <div class="lg:col-span-1">
                <!-- Recent Activity -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-primary-100 h-full">
                    <div class="flex items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terbaru</h3>
                    </div>
                    <div class="space-y-4">
                        <!-- Activity Item -->
                        <div
                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-primary-50 transition-colors duration-300">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-plus text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">Data KTP baru ditambahkan</p>
                                <p class="text-xs text-gray-500">{{ $newKtp }}</p>
                            </div>
                        </div>

                        <!-- Activity Item -->
                        <div
                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-primary-50 transition-colors duration-300">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-print text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">Data KTP baru diubah</p>
                                <p class="text-xs text-gray-500">{{ $editKtp }}</p>
                            </div>
                        </div>

                        <!-- Activity Item -->
                        <div
                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-primary-50 transition-colors duration-300">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-plus text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">Data KTP baru ditambahkan</p>
                                <p class="text-xs text-gray-500">{{ $newKia }}</p>
                            </div>
                        </div>

                        <!-- Activity Item -->
                        <div
                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-primary-50 transition-colors duration-300">
                            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-print text-orange-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">Data KIA baru diubah</p>
                                <p class="text-xs text-gray-500">{{ $editKia }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
