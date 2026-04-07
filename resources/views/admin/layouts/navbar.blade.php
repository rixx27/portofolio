<nav class="fixed top-0 w-full bg-gray-900/95 backdrop-blur-md z-50 border-b border-gray-800/50 shadow-lg" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/admin/dashboard" class="text-gray-300 hover:text-blue-400 font-bold transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    <i class="fas fa-cog mr-2 text-blue-400"></i>
                    Admin Panel
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-1 md:space-x-8">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Dashboard
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Profile
                </a>
                <a href="{{ route('admin.projects.index') }}" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Projects
                </a>
                <a href="{{ route('admin.skills.index') }}" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Skills
                </a>
                <a href="{{ route('admin.educations.index') }}" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Education
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Contacts
                </a>
            </div>
            
            <!-- Right Menu -->
            <div class="flex items-center gap-4">
                <!-- Home -->
                <a href="/" class="text-gray-300 hover:text-white transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-gray-700">
                    <i class="fas fa-home"></i>
                </a>
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-600/80 hover:bg-red-600 text-white font-semibold rounded-xl transition-all duration-300 hover:shadow-lg">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
            
            <!-- Mobile toggle -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-700 transition-all duration-300">
                <svg class="w-6 h-6" x-show="!mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg class="w-6 h-6" x-show="mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-gray-900/95 border-t border-gray-800 backdrop-blur-md">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium">@ Dashboard</a>
            <a href="{{ route('admin.profile.edit') }}" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium">@ Profile</a>
            <a href="{{ route('admin.projects.index') }}" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium">@ Projects</a>
            <a href="{{ route('admin.skills.index') }}" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium">@ Skills</a>
            <a href="{{ route('admin.educations.index') }}" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium">@ Education</a>
            <a href="{{ route('admin.contacts.index') }}" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium">@ Contacts</a>
        </div>
    </div>
</nav> 
