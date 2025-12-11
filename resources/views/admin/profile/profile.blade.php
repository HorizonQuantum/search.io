@extends('admin.app')

@section('content')
    <div class="max-w-4xl mx-auto mt-8 md:mt-12">

        {{-- Wrapper Card --}}
        <div class="bg-white shadow-xl rounded-2xl p-6 md:p-10 border border-gray-100">

            {{-- Title --}}
            <h2 class="text-2xl md:text-3xl font-bold mb-6 text-gray-800">My Profile</h2>

            {{-- Success message --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- Error messages --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Profile Section --}}
            <div class="flex flex-col md:flex-row items-center md:items-start space-y-8 md:space-y-0 md:space-x-10 mb-10 p-6 bg-gray-50 rounded-2xl">

                {{-- Profile Photo Section --}}
                <div class="text-center md:text-left">
                    {{-- Photo Upload Form --}}
                    <form id="photoForm" action="{{ route('profile.update.photo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')
                        
                        {{-- Profile Image Container --}}
                        <div class="relative group cursor-pointer">
                            {{-- Profile Image --}}
                            <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden shadow-lg border-4 border-white">
                                @if (Auth::user()->profile_photo)
                                    <img id="profilePreview" src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                         class="w-full h-full object-cover group-hover:opacity-80 transition-opacity duration-300">
                                @else
                                    <div id="profilePreview" class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center group-hover:opacity-80 transition-opacity duration-300">
                                        <span class="text-white font-bold text-4xl md:text-5xl">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                
                                {{-- Overlay on hover --}}
                                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="text-white font-semibold text-sm">Ubah Foto</span>
                                </div>
                            </div>
                            
                            {{-- Hidden file input --}}
                            <input type="file" id="profilePhotoInput" name="profile_photo" accept="image/*" 
                                   class="hidden" onchange="previewImage(event)">
                        </div>

                        {{-- Upload Button --}}
                        <button type="submit" id="uploadBtn" 
                                class="mt-4 px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-sm hidden">
                            Upload Foto Baru
                        </button>
                        
                        {{-- Cancel Button --}}
                        <button type="button" id="cancelBtn" 
                                class="mt-4 px-5 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-colors duration-200 shadow-sm ml-2 hidden">
                            Batal
                        </button>
                    </form>
                    
                    <p class="text-sm text-gray-500 mt-2">Klik gambar untuk mengganti foto</p>
                </div>

                {{-- User Info --}}
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900">{{ $name }}</h3>
                    <p class="text-gray-600 mt-2">{{ $email }}</p>
                    <div class="mt-4 space-y-2">
                        <p class="text-sm text-gray-500 flex items-center justify-center md:justify-start">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            Terdaftar pada {{ $created_at->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-sm text-gray-500 flex items-center justify-center md:justify-start">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Administrator
                        </p>
                    </div>
                </div>
            </div>

            <hr class="my-8">

            {{-- Update Data Form --}}
            <div class="bg-gray-50 p-6 rounded-2xl">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">Informasi Akun</h3>
                
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('POST')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Name --}}
                        <div>
                            <label class="block font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                                required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                                required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="button" onclick="window.location.reload()" 
                                class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200 mr-3">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition duration-200 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        // Function to preview selected image
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('profilePreview');
            const uploadBtn = document.getElementById('uploadBtn');
            const cancelBtn = document.getElementById('cancelBtn');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    // Create new image element
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-full object-cover';
                    img.id = 'profilePreview';
                    
                    // Replace existing content
                    const container = preview.parentElement;
                    container.innerHTML = '';
                    container.appendChild(img);
                    
                    // Add overlay
                    const overlay = document.createElement('div');
                    overlay.className = 'absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300';
                    overlay.innerHTML = '<span class="text-white font-semibold text-sm">Ubah Foto</span>';
                    container.appendChild(overlay);
                    
                    // Show buttons
                    uploadBtn.classList.remove('hidden');
                    cancelBtn.classList.remove('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Click image to open file dialog
        document.addEventListener('DOMContentLoaded', function() {
            const photoContainer = document.querySelector('.relative.group');
            const fileInput = document.getElementById('profilePhotoInput');
            const cancelBtn = document.getElementById('cancelBtn');
            const uploadBtn = document.getElementById('uploadBtn');
            
            photoContainer.addEventListener('click', function() {
                fileInput.click();
            });
            
            // Cancel button handler
            cancelBtn.addEventListener('click', function() {
                fileInput.value = '';
                uploadBtn.classList.add('hidden');
                cancelBtn.classList.add('hidden');
                // Reload to show original image
                window.location.reload();
            });
            
            // Auto-submit form when file is selected (optional)
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    // Optionally auto-submit:
                    // document.getElementById('photoForm').submit();
                }
            });
        });
    </script>

    <style>
        .relative.group {
            transition: all 0.3s ease;
        }
        
        .relative.group:hover {
            transform: scale(1.02);
        }
        
        input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }
    </style>
@endsection