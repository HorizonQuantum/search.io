<!-- Sidebar -->
<div class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-white to-primary-50 shadow-2xl transform transition-transform duration-300 lg:translate-x-0 -translate-x-full"
    id="sidebar">
    <!-- Logo -->
    <div class="flex items-center justify-center p-6 border-b border-primary-100">
        <div class="flex items-center space-x-3">
            <div
                class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-id-card-alt text-white text-lg"></i>
            </div>
            <div>
                <h1
                    class="text-xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">
                    Sistem KTP/KIA</h1>
                <p class="text-xs text-gray-500">Administrator</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-8 px-4 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-xl transform transition-all duration-300 hover:scale-105 hover:shadow-md hover:bg-white hover:text-primary-600">
            <i class="fas fa-chart-pie w-5 text-center"></i>
            <span class="font-semibold">Dashboard</span>
        </a>

        <!-- Form Terdata -->
        <a href="{{ route('form') }}"
            class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-xl transform transition-all duration-300 hover:scale-105 hover:shadow-md hover:bg-white hover:text-primary-600">
            <i class="fas fa-print w-5 text-center"></i>
            <span>Form Terdata</span>
        </a>

        <!-- Data KTP -->
        <a href="{{ route('ktp') }}"
            class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-xl transform transition-all duration-300 hover:scale-105 hover:shadow-md hover:bg-white hover:text-primary-600">
            <i class="fas fa-id-card w-5 text-center"></i>
            <span>Data KTP</span>
        </a>

        <!-- Data KIA -->
        <a href="{{ route('kia') }}"
            class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-xl transform transition-all duration-300 hover:scale-105 hover:shadow-md hover:bg-white hover:text-primary-600">
            <i class="fas fa-baby w-5 text-center"></i>
            <span>Data KIA</span>
        </a>

        <!-- Cetak Laporan -->
        <a href="{{ route('reports.index') }}"
            class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-xl transform transition-all duration-300 hover:scale-105 hover:shadow-md hover:bg-white hover:text-primary-600">
            <i class="fas fa-file-pdf mr-3"></i>
            <span>Cetak Laporan</span>
        </a>

        <!-- Profile -->
        <a href="{{ route('profile') }}"
            class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-xl transform transition-all duration-300 hover:scale-105 hover:shadow-md hover:bg-white hover:text-primary-600">
            <i class="fas fa-user w-5 text-center"></i>
            <span>Profile</span>
        </a>

        <!-- Logout -->
        <a href="{{ route('login') }}"
            class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-xl transform transition-all duration-300 hover:scale-105 hover:shadow-md hover:bg-red-50 hover:text-red-600 w-full text-left">
            <i class="fas fa-sign-out-alt w-5 text-center"></i>
            <span>Logout</span>
        </a>
    </nav>
</div>
