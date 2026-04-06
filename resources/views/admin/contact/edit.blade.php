@extends('admin.layouts.base')

@section('title', 'Edit Kontak Link')

@section('content')

<div class="fade-in-up">
    <div class="mb-6">
        <a href="{{ route('admin.contacts.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Kontak Link
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Kontak Link</h1>

        <form action="{{ route('admin.contacts.update', $contact) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Platform -->
            <div>
                <label for="platform" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-globe mr-2"></i>Platform
                </label>
                <select id="platform" name="platform" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('platform') border-red-500 @enderror"
                    onchange="updateIcon()">
                    <option value="">-- Pilih Platform --</option>
                    <option value="Email" {{ old('platform', $contact->platform) === 'Email' ? 'selected' : '' }}>Email</option>
                    <option value="WhatsApp" {{ old('platform', $contact->platform) === 'WhatsApp' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="Instagram" {{ old('platform', $contact->platform) === 'Instagram' ? 'selected' : '' }}>Instagram</option>
                    <option value="GitHub" {{ old('platform', $contact->platform) === 'GitHub' ? 'selected' : '' }}>GitHub</option>
                    <option value="LinkedIn" {{ old('platform', $contact->platform) === 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                    <option value="Twitter" {{ old('platform', $contact->platform) === 'Twitter' ? 'selected' : '' }}>Twitter / X</option>
                    <option value="Facebook" {{ old('platform', $contact->platform) === 'Facebook' ? 'selected' : '' }}>Facebook</option>
                    <option value="YouTube" {{ old('platform', $contact->platform) === 'YouTube' ? 'selected' : '' }}>YouTube</option>
                    <option value="Telegram" {{ old('platform', $contact->platform) === 'Telegram' ? 'selected' : '' }}>Telegram</option>
                </select>
                @error('platform')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- URL -->
            <div>
                <label for="url" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-link mr-2"></i>URL
                </label>
                <input type="url" id="url" name="url" value="{{ old('url', $contact->url) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('url') border-red-500 @enderror"
                    placeholder="https://...">
                @error('url')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Icon -->
            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-icons mr-2"></i>Icon (Font Awesome Class)
                </label>
                <div class="flex items-center space-x-4">
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $contact->icon) }}"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Contoh: fab fa-github, fab fa-linkedin">
                    @if($contact->icon)
                        <i id="iconPreview" class="{{ $contact->icon }} text-2xl text-blue-600"></i>
                    @endif
                </div>
                @error('icon')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Active Status -->
            <div class="flex items-center">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $contact->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer">
                <label for="is_active" class="ml-3 text-sm font-medium text-gray-700 cursor-pointer">
                    <i class="fas fa-check-circle mr-2 text-green-600"></i>Aktifkan Link
                </label>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.contacts.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i>Update Link
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const platformIcons = {
        'Email': 'fas fa-envelope',
        'WhatsApp': 'fab fa-whatsapp',
        'Instagram': 'fab fa-instagram',
        'GitHub': 'fab fa-github',
        'LinkedIn': 'fab fa-linkedin',
        'Twitter': 'fab fa-twitter',
        'Facebook': 'fab fa-facebook',
        'YouTube': 'fab fa-youtube',
        'Telegram': 'fab fa-telegram',
    };

    function updateIcon() {
        const platform = document.getElementById('platform').value;
        const iconInput = document.getElementById('icon');
        
        if (platformIcons[platform]) {
            iconInput.value = platformIcons[platform];
            updateIconPreview();
        }
    }

    function updateIconPreview() {
        const icon = document.getElementById('icon').value;
        let preview = document.getElementById('iconPreview');
        
        if (!preview) {
            const i = document.createElement('i');
            i.id = 'iconPreview';
            i.className = icon + ' text-2xl text-blue-600';
            document.getElementById('icon').parentElement.appendChild(i);
        } else {
            preview.className = icon + ' text-2xl text-blue-600';
        }
    }

    document.getElementById('icon').addEventListener('input', updateIconPreview);
</script>
@endpush

@endsection
