@extends('admin.layouts.base')

@section('title', 'Profil / About')

@section('content')

<div class="fade-in-up">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Profil & About</h1>

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Side - Photo -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <label class="block text-sm font-medium text-gray-700 mb-4">
                            <i class="fas fa-user-circle mr-2"></i>Foto Profil
                        </label>

                        <div class="mb-4">
                            @if($profile && $profile->photo)
                                <img src="{{ asset('storage/' . $profile->photo) }}" alt="Profile" class="w-full h-auto rounded-lg object-cover">
                                <p class="text-xs text-gray-500 mt-2 text-center">Foto saat ini</p>
                            @else
                                <div class="w-full aspect-square bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-user-slash text-gray-400 text-5xl"></i>
                                </div>
                            @endif
                        </div>

                        <input type="file" name="photo" accept="image/*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('photo') border-red-500 @enderror">
                        <p class="text-xs text-gray-500 mt-2">Maksimal 2MB (JPEG, PNG, WebP)</p>
                        @error('photo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- CV File -->
                    <div class="bg-gray-50 rounded-lg p-6 mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-4">
                            <i class="fas fa-file-pdf mr-2"></i>File CV/Resume (PDF)
                        </label>

                        @if($profile && $profile->cv_file)
                            <div class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                                <a href="{{ asset('storage/' . $profile->cv_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800 flex items-center">
                                    <i class="fas fa-download mr-2"></i>Download CV
                                </a>
                            </div>
                        @endif

                        <input type="file" name="cv_file" accept=".pdf"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('cv_file') border-red-500 @enderror">
                        <p class="text-xs text-gray-500 mt-2">Maksimal 5MB (Format PDF)</p>
                        @error('cv_file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Side - Information -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-heading mr-2"></i>Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $profile->name ?? '') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                            placeholder="Nama Anda">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-briefcase mr-2"></i>Profesi / Gelar
                        </label>
                        <input type="text" id="role" name="role" value="{{ old('role', $profile->role ?? '') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('role') border-red-500 @enderror"
                            placeholder="Contoh: Full Stack Developer, UI/UX Designer">
                        @error('role')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-file-alt mr-2"></i>Tentang Saya
                        </label>
                        <textarea id="description" name="description" rows="8" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                            placeholder="Ceritakan tentang diri Anda, pengalaman, dan tujuan Anda...">{{ old('description', $profile->description ?? '') }}</textarea>
                        <p class="text-xs text-gray-500 mt-2">Deskripsi ini akan ditampilkan di halaman about/profil Anda</p>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Save Button -->
                    <div class="pt-6 border-t border-gray-200">
                        <button type="submit" class="w-full md:w-auto px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-600 mr-3 mt-1"></i>
                <div>
                    <h3 class="text-blue-900 font-semibold mb-2">Tips untuk Profil Terbaik</h3>
                    <ul class="text-blue-800 text-sm space-y-1">
                        <li>✓ Gunakan foto profil yang profesional dan jelas</li>
                        <li>✓ Jelaskan keahlian dan pengalaman Anda dengan detail</li>
                        <li>✓ Sertakan CV/Resume dalam format PDF</li>
                        <li>✓ Update profil secara berkala untuk informasi terbaru</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Photo Button -->
    <div class="mt-6">
        @if($profile && $profile->photo)
            <button type="button" class="w-full md:w-auto px-8 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center justify-center">
                <i class="fas fa-trash mr-2"></i>Hapus Foto Profil
            </button>
        @endif
    </div>

    <!-- Delete CV File Button -->
    <div class="mt-6">
        @if($profile && $profile->cv_file)
            <button type="button" class="w-full md:w-auto px-8 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center justify-center">
                <i class="fas fa-trash mr-2"></i>Hapus File CV
            </button>
        @endif
    </div>
</div>

@endsection

<?php
Storage::disk('public')->delete($profile->photo);
?>
