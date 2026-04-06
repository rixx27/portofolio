@extends('admin.layouts.base')

@section('title', 'Dashboard')

@section('content')

<div class="fade-in-up">
    <!-- Welcome Message -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang Kembali! 👋</h1>
        <p class="text-gray-600">Kelola konten portfolio Anda dengan mudah.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Total Projects -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Projects</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_projects'] }}</h3>
                </div>
                <div class="bg-blue-100 p-4 rounded-full">
                    <i class="fas fa-folder text-blue-500 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mt-4 inline-flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <!-- Total Skills -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Skills</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_skills'] }}</h3>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    <i class="fas fa-code text-green-500 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.skills.index') }}" class="text-green-600 hover:text-green-800 text-sm mt-4 inline-flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <!-- Total Education -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Pendidikan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_education'] }}</h3>
                </div>
                <div class="bg-purple-100 p-4 rounded-full">
                    <i class="fas fa-graduation-cap text-purple-500 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.educations.index') }}" class="text-purple-600 hover:text-purple-800 text-sm mt-4 inline-flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <!-- Total Contact Links -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Kontak Link</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_contact_links'] }}</h3>
                </div>
                <div class="bg-orange-100 p-4 rounded-full">
                    <i class="fas fa-link text-orange-500 text-2xl"></i>
                </div>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="text-orange-600 hover:text-orange-800 text-sm mt-4 inline-flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
    </div>

    <!-- Recent Projects Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Project Terbaru</h2>
            <a href="{{ route('admin.projects.create') }}" class="text-blue-600 hover:text-blue-800 text-sm flex items-center">
                <i class="fas fa-plus mr-2"></i>Tambah Project
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentProjects as $project)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($project->image)
                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-10 h-10 rounded object-cover mr-3">
                                @endif
                                <div class="text-sm font-medium text-gray-900">{{ $project->title }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($project->is_featured)
                            <span class="px-3 py-1 text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-star mr-1"></i>Unggulan
                            </span>
                            @else
                            <span class="px-3 py-1 text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                Regular
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $project->created_at->diffForHumans() }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Belum ada project. <a href="{{ route('admin.projects.create') }}" class="text-blue-600 hover:text-blue-800">Buat project pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
        <a href="{{ route('admin.profile.index') }}" class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border border-blue-200">
            <i class="fas fa-user text-3xl text-blue-600 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Edit Profil</h3>
            <p class="text-gray-600 text-sm">Update informasi dan foto profil Anda</p>
        </a>

        <a href="{{ route('admin.projects.index') }}" class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border border-green-200">
            <i class="fas fa-folder text-3xl text-green-600 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Kelola Projects</h3>
            <p class="text-gray-600 text-sm">Tambah, ubah, atau hapus project Anda</p>
        </a>

        <a href="{{ route('admin.skills.index') }}" class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border border-purple-200">
            <i class="fas fa-code text-3xl text-purple-600 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Kelola Skills</h3>
            <p class="text-gray-600 text-sm">Kelola skill dan keahlian Anda</p>
        </a>

        <a href="{{ route('admin.educations.index') }}" class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border border-orange-200">
            <i class="fas fa-graduation-cap text-3xl text-orange-600 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Pendidikan</h3>
            <p class="text-gray-600 text-sm">Kelola riwayat pendidikan Anda</p>
        </a>

        <a href="{{ route('admin.contacts.index') }}" class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border border-red-200">
            <i class="fas fa-link text-3xl text-red-600 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Kontak Link</h3>
            <p class="text-gray-600 text-sm">Kelola link media sosial dan kontak</p>
        </a>

        <a href="{{ route('home') }}" class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border border-indigo-200">
            <i class="fas fa-globe text-3xl text-indigo-600 mb-3"></i>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Lihat Website</h3>
            <p class="text-gray-600 text-sm">Kunjungi website portfolio Anda</p>
        </a>
    </div>
</div>

@endsection
