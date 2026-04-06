<footer class="bg-[#1A1A1A] border-t border-gray-800 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            
            <!-- About Section -->
            <div>
                <h3 class="text-xl font-bold text-white mb-4">
                    <span class="text-blue-500">K</span>RISNA
                </h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Junior Web Programmer & UI/UX Designer yang fokus pada pengembangan web modern, clean UI, dan user experience yang baik.
                </p>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}#home" class="text-gray-400 hover:text-blue-500 transition-colors duration-300 text-sm">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#about" class="text-gray-400 hover:text-blue-500 transition-colors duration-300 text-sm">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>About
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#projects" class="text-gray-400 hover:text-blue-500 transition-colors duration-300 text-sm">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>Projects
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#contact" class="text-gray-400 hover:text-blue-500 transition-colors duration-300 text-sm">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>Contact
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Social Media -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Connect With Me</h4>
                <div class="flex space-x-4">
                    <a href="https://www.instagram.com/ikrissnafrd_?igsh=MXV0YXk5c3JsajZkYg==" target="_blank" class="group">
                        <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center group-hover:bg-gradient-to-r group-hover:from-purple-500 group-hover:to-pink-500 transition-all duration-300">
                            <i class="fab fa-instagram text-gray-400 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                    </a>
                    <a href="https://wa.me/62895326373695" target="_blank" class="group">
                        <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center group-hover:bg-green-500 transition-all duration-300">
                            <i class="fab fa-whatsapp text-gray-400 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                    </a>
                    <a href="mailto:mkrisna188@gmail.com" class="group">
                        <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center group-hover:bg-blue-500 transition-all duration-300">
                            <i class="fas fa-envelope text-gray-400 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                    </a>
                    <a href="https://github.com/rixx27" target="_blank" class="group">
                        <div class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center group-hover:bg-gray-700 transition-all duration-300">
                            <i class="fab fa-github text-gray-400 group-hover:text-white transition-colors duration-300"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gray-800 pt-6 text-center">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} <span class="text-blue-500 font-semibold">Muhammad Krisna Faridiwa</span>. All rights reserved.
            </p>
            <p class="text-gray-500 text-xs mt-2">
                Made with <i class="fas fa-heart text-red-500 animate-pulse"></i> using Laravel & Tailwind CSS
            </p>
        </div>
    </div>
</footer>