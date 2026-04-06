@extends('admin.layouts.base')

@section('title', 'Tambah Skill Baru')

@section('content')

<div class="fade-in-up">
    <div class="mb-6">
        <a href="{{ route('admin.skills.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Skills
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Tambah Skill Baru</h1>

        <form action="{{ route('admin.skills.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-code mr-2"></i>Nama Skill
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                    placeholder="Contoh: PHP, React, Python">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-layer-group mr-2"></i>Kategori
                </label>
                <select id="category" name="category" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('category') border-red-500 @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Frontend" {{ old('category') === 'Frontend' ? 'selected' : '' }}>Frontend</option>
                    <option value="Backend" {{ old('category') === 'Backend' ? 'selected' : '' }}>Backend</option>
                    <option value="Design" {{ old('category') === 'Design' ? 'selected' : '' }}>Design</option>
                    <option value="Tools" {{ old('category') === 'Tools' ? 'selected' : '' }}>Tools</option>
                    <option value="Database" {{ old('category') === 'Database' ? 'selected' : '' }}>Database</option>
                </select>
                @error('category')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Percentage -->
            <div>
                <label for="percentage" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-chart-pie mr-2"></i>Persentase Keahlian
                </label>
                <div class="flex items-center space-x-4">
                    <input type="range" id="percentage" name="percentage" min="0" max="100" value="{{ old('percentage', 50) }}"
                        class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer"
                        oninput="document.getElementById('percentageValue').textContent = this.value + '%'">
                    <span id="percentageValue" class="text-lg font-semibold text-blue-600 w-12">{{ old('percentage', 50) }}%</span>
                </div>
                @error('percentage')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Icon -->
            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-icons mr-2"></i>Icon (Font Awesome Class)
                </label>
                <input type="text" id="icon" name="icon" value="{{ old('icon') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Contoh: fab fa-php, fab fa-react, fab fa-python">
                <p class="text-sm text-gray-500 mt-2">Lihat <a href="https://fontawesome.com/icons" target="_blank" class="text-blue-600 hover:text-blue-800">Font Awesome Icons</a></p>
                @error('icon')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Order -->
            <div>
                <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-sort-numeric-up mr-2"></i>Urutan
                </label>
                <input type="number" id="order" name="order" value="{{ old('order', 0) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="0">
                @error('order')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.skills.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i>Simpan Skill
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
