<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem KTP & KIA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-purple-500 via-pink-500 to-red-500 min-h-screen flex items-center justify-center p-4">
    <!-- Background Animation -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -inset-10 opacity-20">
            <div class="absolute top-1/4 left-1/4 w-40 h-40 bg-white/30 rounded-full animate-pulse"></div>
            <div class="absolute top-1/3 right-1/4 w-32 h-32 bg-pink-300/30 rounded-full animate-bounce delay-300"></div>
            <div class="absolute bottom-1/4 left-1/3 w-36 h-36 bg-purple-300/30 rounded-full animate-pulse delay-700"></div>
            <div class="absolute bottom-1/3 right-1/3 w-28 h-28 bg-white/30 rounded-full animate-bounce delay-1000"></div>
        </div>
    </div>

    <div class="max-w-lg w-full space-y-8 bg-white/95 backdrop-blur-lg rounded-3xl shadow-2xl p-10 transform transition-all duration-500">
        <!-- Header -->
        <div class="text-center">
            <div class="mx-auto h-20 w-20 bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center mb-6 transform transition-transform duration-500 hover:rotate-12 hover:scale-110 shadow-lg">
                <i class="fas fa-user-plus text-white text-3xl"></i>
            </div>
            <h2 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-3">
                Buat Akun Baru
            </h2>
            <p class="text-gray-600 text-lg">Daftar untuk akses sistem administrasi</p>
        </div>

        <!-- Register Form -->
        <form href="{{ route('register.post') }}" class="mt-10 space-y-7" action="#" method="POST">
            @csrf
            
            <div class="space-y-5">
                <!-- Nama Lengkap -->
                <div class="group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2 ml-1">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-transform duration-300 group-focus-within:scale-110">
                            <i class="fas fa-user text-pink-500 group-focus-within:text-purple-600 transition-colors duration-300"></i>
                        </div>
                        <input 
                            type="text" 
                            name="name" 
                            required
                            class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-pink-200 focus:border-transparent transition-all duration-300 outline-none bg-gray-50/50 hover:bg-white focus:bg-white focus:shadow-lg"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}"
                        >
                    </div>
                </div>

                <!-- Email -->
                <div class="group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2 ml-1">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-transform duration-300 group-focus-within:scale-110">
                            <i class="fas fa-envelope text-pink-500 group-focus-within:text-purple-600 transition-colors duration-300"></i>
                        </div>
                        <input 
                            type="email" 
                            name="email" 
                            required
                            class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-pink-200 focus:border-transparent transition-all duration-300 outline-none bg-gray-50/50 hover:bg-white focus:bg-white focus:shadow-lg"
                            placeholder="email@example.com"
                            value="{{ old('email') }}"
                        >
                    </div>
                </div>

                <!-- Password -->
                <div class="group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2 ml-1">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-transform duration-300 group-focus-within:scale-110">
                            <i class="fas fa-lock text-pink-500 group-focus-within:text-purple-600 transition-colors duration-300"></i>
                        </div>
                        <input 
                            type="password" 
                            name="password" 
                            required
                            class="w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-pink-200 focus:border-transparent transition-all duration-300 outline-none bg-gray-50/50 hover:bg-white focus:bg-white focus:shadow-lg"
                            placeholder="Buat kata sandi"
                        >
                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center toggle-password transform transition-transform duration-300 hover:scale-110">
                            <i class="fas fa-eye text-gray-400 hover:text-pink-500 transition-colors duration-300"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2 ml-1">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-transform duration-300 group-focus-within:scale-110">
                            <i class="fas fa-lock text-pink-500 group-focus-within:text-purple-600 transition-colors duration-300"></i>
                        </div>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            required
                            class="w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-pink-200 focus:border-transparent transition-all duration-300 outline-none bg-gray-50/50 hover:bg-white focus:bg-white focus:shadow-lg"
                            placeholder="Ulangi kata sandi"
                        >
                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center toggle-password transform transition-transform duration-300 hover:scale-110">
                            <i class="fas fa-eye text-gray-400 hover:text-pink-500 transition-colors duration-300"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Terms Agreement -->
            <label class="flex items-start space-x-3 cursor-pointer group">
                <div class="relative mt-1">
                    <input type="checkbox" name="terms" required class="sr-only peer">
                    <div class="w-5 h-5 bg-gray-200 rounded peer-checked:bg-gradient-to-r peer-checked:from-pink-500 peer-checked:to-purple-600 transition-colors duration-300"></div>
                    <i class="fas fa-check text-white text-xs absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity duration-300"></i>
                </div>
                <span class="text-sm text-gray-600 flex-1">
                    Saya menyetujui 
                    <a href="#" class="font-semibold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent hover:from-pink-700 hover:to-purple-700 transition-all duration-300">
                        syarat dan ketentuan
                    </a>
                    yang berlaku
                </span>
            </label>

            <!-- Submit Button -->
            <button type="submit" class="group relative w-full flex justify-center py-4 px-6 border border-transparent text-lg font-bold rounded-xl text-white bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 focus:outline-none focus:ring-4 focus:ring-purple-200 transform transition-all duration-500 hover:scale-105 hover:shadow-2xl shadow-lg overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                <span class="relative flex items-center">
                    <i class="fas fa-user-plus mr-3 transform group-hover:scale-110 transition-transform duration-300"></i>
                    Daftar Sekarang
                </span>
            </button>

            <!-- Login Link -->
            <div class="text-center pt-4">
                <p class="text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent hover:from-purple-700 hover:to-pink-700 transition-all duration-300 ml-1 transform hover:scale-105 inline-block">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </form>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="mt-6 p-4 bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 rounded-lg transform transition-all duration-500">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
                    <span class="text-red-700 font-medium">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                    icon.classList.add('text-purple-600');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                    icon.classList.remove('text-purple-600');
                }
            });
        });

        // Add input validation styling
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.length > 0) {
                    this.classList.add('border-green-200');
                    this.classList.remove('border-gray-200');
                } else {
                    this.classList.remove('border-green-200');
                    this.classList.add('border-gray-200');
                }
            });
        });
    </script>
</body>
</html>