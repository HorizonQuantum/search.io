<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem KTP & KIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-pink-400 via-pink-500 to-purple-600 min-h-screen flex items-center justify-center p-4">
    <!-- Background Animation -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -inset-10 opacity-20">
            <div class="absolute top-1/4 left-1/4 w-32 h-32 bg-white rounded-full animate-pulse"></div>
            <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-pink-200 rounded-full animate-bounce"></div>
            <div class="absolute bottom-1/4 left-1/3 w-28 h-28 bg-purple-200 rounded-full animate-pulse delay-1000"></div>
            <div class="absolute bottom-1/3 right-1/3 w-20 h-20 bg-white rounded-full animate-bounce delay-500"></div>
        </div>
    </div>

    <div class="max-w-md w-full space-y-8 bg-white/95 backdrop-blur-lg rounded-3xl shadow-2xl p-10 transform transition-all duration-500">
        <!-- Header -->
        <div class="text-center">
            <div class="mx-auto h-20 w-20 bg-gradient-to-br from-pink-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 transform transition-transform duration-500 hover:rotate-12 hover:scale-110 shadow-lg">
                <i class="fas fa-id-card-alt text-white text-3xl"></i>
            </div>
            <h2 class="text-4xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent mb-3">
                Selamat Datang
            </h2>
            <p class="text-gray-600 text-lg">Masuk ke sistem administrasi</p>
        </div>

        <!-- Login Form -->
        <form href="{{ route('login.post') }}" class="mt-10 space-y-7" action="#" method="POST">
            @csrf
            
            <div class="space-y-5">
                <!-- Email Input -->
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

                <!-- Password Input -->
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
                            placeholder="Masukkan kata sandi"
                        >
                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center toggle-password transform transition-transform duration-300 hover:scale-110">
                            <i class="fas fa-eye text-gray-400 hover:text-pink-500 transition-colors duration-300"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
                <label class="flex items-center space-x-2 cursor-pointer group">
                    <div class="relative">
                        <input type="checkbox" name="remember" class="sr-only peer">
                        <div class="w-5 h-5 bg-gray-200 rounded peer-checked:bg-gradient-to-r peer-checked:from-pink-500 peer-checked:to-purple-600 transition-colors duration-300"></div>
                        <i class="fas fa-check text-white text-xs absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity duration-300"></i>
                    </div>
                    <span class="text-sm text-gray-600 group-hover:text-gray-800 transition-colors duration-300">Ingat saya</span>
                </label>
                <a href="#" class="text-sm font-semibold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent hover:from-pink-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105">
                    Lupa kata sandi?
                </a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="group relative w-full flex justify-center py-4 px-6 border border-transparent text-lg font-bold rounded-xl text-white bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 focus:outline-none focus:ring-4 focus:ring-pink-200 transform transition-all duration-500 hover:scale-105 hover:shadow-2xl shadow-lg overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                <span class="relative flex items-center">
                    <i class="fas fa-sign-in-alt mr-3 transform group-hover:scale-110 transition-transform duration-300"></i>
                    Masuk
                </span>
            </button>

            <!-- Register Link -->
            <div class="text-center pt-4">
                <p class="text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent hover:from-pink-700 hover:to-purple-700 transition-all duration-300 ml-1 transform hover:scale-105 inline-block">
                        Daftar sekarang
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

        // Custom checkbox interaction
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    this.parentElement.classList.add('ring-2', 'ring-pink-200');
                } else {
                    this.parentElement.classList.remove('ring-2', 'ring-pink-200');
                }
            });
        });
    </script>
</body>
</html>