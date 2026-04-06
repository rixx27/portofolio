@extends('admin.layouts.base')

@section('title', 'Edit Project')

@section('content')

<div class="fade-in-up">
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Projects
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Project</h1>

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-heading mr-2"></i>Judul Project
                </label>
                <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                    placeholder="Nama project Anda">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-file-alt mr-2"></i>Deskripsi
                </label>
                <textarea id="description" name="description" rows="5" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                    placeholder="Jelaskan project Anda secara detail">{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-image mr-2"></i>Gambar Project
                </label>
                <div class="flex items-start space-x-4">
                    <div class="flex-1">
                        <input type="file" id="image" name="image" accept="image/*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('image') border-red-500 @enderror">
                        <p class="text-sm text-gray-500 mt-2">Maksimal 2MB (JPEG, PNG, WebP)</p>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        @if($project->image)
                            <div class="flex flex-col items-center">
                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-32 h-32 object-cover rounded-lg">
                                <p class="text-xs text-gray-500 mt-2">Gambar saat ini</p>
                            </div>
                        @else
                            <div class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-4xl"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Technologies -->
            <div>
                <label for="technologies" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-laptop-code mr-2"></i>Teknologi (pisahkan dengan koma)
                </label>
                <input type="text" id="technologies" name="technologies" 
                    value="{{ old('technologies', is_array($project->technologies) ? implode(', ', $project->technologies) : $project->technologies) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    placeholder="React, Tailwind CSS, Laravel, MySQL">
                @error('technologies')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Links -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Demo Link -->
                <div>
                    <label for="demo_link" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-globe mr-2"></i>Link Demo
                    </label>
                    <input type="url" id="demo_link" name="demo_link" value="{{ old('demo_link', $project->demo_link) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="https://example.com">
                    @error('demo_link')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- GitHub Link -->
                <div>
                    <label for="github_link" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fab fa-github mr-2"></i>Link GitHub
                    </label>
                    <input type="url" id="github_link" name="github_link" value="{{ old('github_link', $project->github_link) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="https://github.com/username/repo">
                    @error('github_link')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Featured & Order -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Featured -->
                <div class="flex items-center">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ $project->is_featured ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer">
                    <label for="is_featured" class="ml-3 text-sm font-medium text-gray-700 cursor-pointer">
                        <i class="fas fa-star mr-2 text-yellow-500"></i>Jadikan Project Unggulan
                    </label>
                </div>

                <!-- Order -->
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sort-numeric-up mr-2"></i>Urutan
                    </label>
                    <input type="number" id="order" name="order" value="{{ old('order', $project->order) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="1">
                    @error('order')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.projects.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i>Update Project
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                // Create a preview element
                let preview = document.querySelector('[data-preview="true"]');
                if (!preview) {
                    const figDiv = document.createElement('div');
                    figDiv.className = 'flex flex-col items-center';
                    figDiv.setAttribute('data-preview', 'true');
                    const img = document.createElement('img');
                    img.className = 'w-32 h-32 object-cover rounded-lg';
                    img.src = event.target.result;
                    const p = document.createElement('p');
                    p.className = 'text-xs text-gray-500 mt-2';
                    p.textContent = 'Preview gambar baru';
                    figDiv.appendChild(img);
                    figDiv.appendChild(p);
                    document.querySelector('[data-preview="true"]') || document.querySelector('input[name="image"]').parentElement.appendChild(figDiv);
                } else {
                    preview.querySelector('img').src = event.target.result;
                    preview.querySelector('p').textContent = 'Preview gambar baru';
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush

@endsection
