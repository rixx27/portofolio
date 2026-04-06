<nav class="fixed top-0 w-full bg-[#0A0A0A]/95 backdrop-blur-md z-50 border-b border-gray-800/50 shadow-lg" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo -->
            <div class="div">
                <h2 class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    <span class="text-blue-500">K</span>RISNA
                    <span class="text-blue-500">F</span>ARIDIWA
                </h2>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-1 md:space-x-8">
                <!-- Nav Links -->
                <a href="{{ route('home') }}#home" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Home
                </a>
                <a href="{{ route('home') }}#skills" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Skills
                </a>
                <a href="{{ route('home') }}#projects" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Projects
                </a>
                <a href="{{ route('home') }}#education" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Education
                </a>
                <a href="{{ route('home') }}#contact" class="text-gray-300 hover:text-blue-400 font-medium transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-blue-500/10">
                    Contact
                </a>
                
                <!-- Admin & Auth Links -->
                <div class="hidden sm:flex space-x-2 ml-4 divider divider-neutral divider-horizontal h-6 before:h-full after:h-full"></div>
                
                @auth
                    <a href="/admin/dashboard" class="flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:shadow-emerald-500/30 transition-all duration-300 hover:-translate-y-1">
                        <i class="fas fa-cogs text-sm"></i>
                        <span class="hidden sm:inline">Admin Panel</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:shadow-red-500/30 transition-all duration-300 hover:-translate-y-1 ml-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="hidden sm:inline ml-1">Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:shadow-blue-500/30 transition-all duration-300 hover:-translate-y-1 text-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                @endauth
            </div>
            
            <!-- Mobile toggle -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800/50 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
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
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="md:hidden bg-[#1A1A1A]/95 backdrop-blur-md border-t border-gray-800">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}#home" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium transition-all duration-300">@ Home</a>
            <a href="{{ route('home') }}#skills" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium transition-all duration-300">@ Skills</a>
            <a href="{{ route('home') }}#projects" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium transition-all duration-300">@ Projects</a>
            <a href="{{ route('home') }}#education" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium transition-all duration-300">@ Education</a>
            <a href="{{ route('home') }}#contact" class="block px-3 py-3 rounded-lg text-gray-300 hover:text-blue-400 hover:bg-blue-500/10 font-medium transition-all duration-300">@ Contact</a>
            <div class="px-3 py-3 border-t border-gray-700/50 mt-4">
                @auth
                    <a href="/admin/dashboard" class="flex w-full items-center gap-3 px-4 py-3 bg-blue-600/50 hover:bg-blue-600 text-white font-semibold rounded-xl transition-all duration-300 mb-3">
                        <i class="fas fa-cog text-lg"></i> Admin Panel
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 bg-red-600/50 hover:bg-red-600 text-white font-semibold rounded-xl transition-all duration-300">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="w-full block px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-center transition-all duration-300 mb-2">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
