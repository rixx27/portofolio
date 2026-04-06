@extends('admin.layouts.base')

@section('title', 'Edit Pendidikan')

@section('content')

<div class="fade-in-up">
    <div class="mb-6">
        <a href="{{ route('admin.educations.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Pendidikan
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Data Pendidikan</h1>

        <form action="{{ route('admin.educations.update', $education) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Institution -->
            <div>
                <label for="institution" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-university mr-2"></i>Nama Institusi / Sekolah
                </label>
                <input type="text" id="institution" name="institution" value="{{ old('institution', $education->institution) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('institution') border-red-500 @enderror"
                    placeholder="Contoh: Universitas Indonesia, SMA Negeri 1">
                @error('institution')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Degree -->
            <div>
                <label for="degree" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-graduation-cap mr-2"></i>Gelar / Tingkat Pendidikan
                </label>
                <input type="text" id="degree" name="degree" value="{{ old('degree', $education->degree) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('degree') border-red-500 @enderror"
                    placeholder="Contoh: Sarjana (S1), Diploma (D3), SMA">
                @error('degree')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Major -->
            <div>
                <label for="major" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-book mr-2"></i>Program / Jurusan
                </label>
                <input type="text" id="major" name="major" value="{{ old('major', $education->major) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Contoh: Teknik Informatika, Ilmu Komputer">
                @error('major')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Year Range -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Year Start -->
                <div>
                    <label for="year_start" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-check mr-2"></i>Tahun Mulai
                    </label>
                    <input type="text" id="year_start" name="year_start" value="{{ old('year_start', $education->year_start) }}" required maxlength="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('year_start') border-red-500 @enderror"
                        placeholder="2020">
                    @error('year_start')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year End -->
                <div>
                    <label for="year_end" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar-times mr-2"></i>Tahun Selesai
                    </label>
                    <input type="text" id="year_end" name="year_end" value="{{ old('year_end', $education->year_end) }}" maxlength="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="2024 (kosongkan jika masih belajar)">
                    @error('year_end')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-2"></i>Deskripsi (Opsional)
                </label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Informasi tambahan tentang pendidikan Anda...">{{ old('description', $education->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Order -->
            <div>
                <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-sort-numeric-up mr-2"></i>Urutan
                </label>
                <input type="number" id="order" name="order" value="{{ old('order', $education->order) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="1">
                @error('order')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.educations.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i>Update Pendidikan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
