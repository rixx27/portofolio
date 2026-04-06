<nav class="fixed top-0 w-full bg-[#0A0A0A]/80 backdrop-blur-md z-50 border-b border-gray-800" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-2xl font-bold text-white hover:text-blue-500 transition-colors duration-300">
                <span class="text-blue-500">K</span>RISNA
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}#home" class="text-gray-300 hover:text-blue-500 transition-colors duration-300">
                    Home
                </a>
                <a href="{{ route('home') }}#about" class="text-gray-300 hover:text-blue-500 transition-colors duration-300">
                    About
                </a>
                <a href="{{ route('home') }}#skills" class="text-gray-300 hover:text-blue-500 transition-colors duration-300">
                    Skills
                </a>
                <a href="{{ route('home') }}#projects" class="text-gray-300 hover:text-blue-500 transition-colors duration-300">
                    Projects
                </a>
                <a href="{{ route('home') }}#education" class="text-gray-300 hover:text-blue-500 transition-colors duration-300">
                    Education
                </a>
                <a href="{{ route('home') }}#contact" class="text-gray-300 hover:text-blue-500 transition-colors duration-300">
                    Contact
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-300 hover:text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform -translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform -translate-y-2"
         class="md:hidden bg-[#1A1A1A] border-t border-gray-800"
         style="display: none;">
        <div class="px-4 pt-2 pb-4 space-y-2">
            <a href="{{ route('home') }}#home" class="block px-3 py-2 rounded-md text-gray-300 hover:text-blue-500 hover:bg-gray-800 transition-colors duration-300">Home</a>
            <a href="{{ route('home') }}#about" class="block px-3 py-2 rounded-md text-gray-300 hover:text-blue-500 hover:bg-gray-800 transition-colors duration-300">About</a>
            <a href="{{ route('home') }}#skills" class="block px-3 py-2 rounded-md text-gray-300 hover:text-blue-500 hover:bg-gray-800 transition-colors duration-300">Skills</a>
            <a href="{{ route('home') }}#projects" class="block px-3 py-2 rounded-md text-gray-300 hover:text-blue-500 hover:bg-gray-800 transition-colors duration-300">Projects</a>
            <a href="{{ route('home') }}#education" class="block px-3 py-2 rounded-md text-gray-300 hover:text-blue-500 hover:bg-gray-800 transition-colors duration-300">Education</a>
            <a href="{{ route('home') }}#contact" class="block px-3 py-2 rounded-md text-gray-300 hover:text-blue-500 hover:bg-gray-800 transition-colors duration-300">Contact</a>
        </div>
    </div>
</nav>