<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Muhammad Krisna Faridiwa - Junior Web Programmer & UI/UX Designer">
    <meta name="keywords" content="Web Developer, UI/UX Designer, Laravel, Tailwind CSS">
    <meta name="author" content="Muhammad Krisna Faridiwa">
    
    <title>{{ $profile?->name ?? 'Portfolio' }} - Web Developer & UI/UX Designer</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1A1A1A;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #3B82F6;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #2563EB;
        }
        
        /* Typing Effect */
        .typing-text {
            border-right: 3px solid #3B82F6;
            white-space: nowrap;
            overflow: hidden;
            animation: blink-caret 0.75s step-end infinite;
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: #3B82F6; }
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-[#0A0A0A] text-white antialiased">
    
    <!-- Navbar -->
    @include('frontend.layouts.navbar')
    
    <!-- Main Content -->
    <main class="min-h-screen">
        
        <!-- Hero Section -->
        <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">
            <!-- Background Gradient -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-transparent to-purple-900/20"></div>
            
            <!-- Animated Circles -->
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
            
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div data-aos="fade-up">
                    @if($profile)
                        <h2 class="text-gray-400 text-lg md:text-xl mb-4">Hi There! 👋 I'm</h2>
                        <h1 class="text-5xl md:text-7xl font-bold mb-6">
                            <span class="text-white typing-text">{{ $profile->name }}</span>
                        </h1>
                        <p class="text-2xl md:text-3xl text-blue-500 font-semibold mb-8">
                            {{ $profile->role }}
                        </p>
                        <p class="text-gray-300 text-lg md:text-xl max-w-3xl mx-auto mb-12 leading-relaxed">
                            {{ $profile->description }}
                        </p>
                    @endif
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="#projects" 
                           class="group relative px-8 py-4 bg-blue-600 text-white rounded-lg font-semibold overflow-hidden transition-all duration-300 hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/50 hover:-translate-y-1">
                            <span class="relative z-10 flex items-center gap-2">
                                View My Projects
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                            </span>
                        </a>
                        <a href="#contact" 
                           class="group relative px-8 py-4 bg-gray-800 text-white rounded-lg font-semibold overflow-hidden transition-all duration-300 hover:bg-gray-700 hover:shadow-lg hover:shadow-gray-500/50 hover:-translate-y-1">
                            <span class="relative z-10 flex items-center gap-2">
                                Contact Me
                                <i class="fas fa-envelope group-hover:translate-x-1 transition-transform duration-300"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- About Section -->
        @if($about)
        <section id="about" class="py-20 bg-[#0A0A0A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">
                        About <span class="text-blue-500">Me</span>
                    </h2>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                        {{ $about->description }}
                    </p>
                </div>

                @if($about->photo)
                <div class="flex justify-center">
                    <img src="{{ $about->photo_url }}" alt="About Me" class="rounded-lg shadow-lg w-1/2">
                </div>
                @endif
            </div>
        </section>
        @endif
        
        <!-- Skills Section -->
        @if($skills->count() > 0)
        <section id="skills" class="py-20 bg-[#0A0A0A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">
                        My <span class="text-blue-500">Skills</span>
                    </h2>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                        Technologies and tools I use to bring ideas to life
                    </p>
                </div>
                
                <!-- Group Skills by Category -->
                @php
                    $skillsByCategory = $skills->groupBy('category');
                @endphp
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                    @foreach($skillsByCategory as $category => $categorySkills)
                        <div data-aos="fade-{{ $loop->iteration % 2 == 0 ? 'left' : 'right' }}">
                            <h3 class="text-2xl font-bold mb-6 text-blue-500 flex items-center gap-2">
                                <i class="fas fa-code"></i> {{ $category }}
                            </h3>
                            
                            @foreach($categorySkills as $skill)
                            <div class="mb-6">
                                <div class="flex justify-between mb-2 items-center">
                                    <div class="flex items-center gap-2">
                                        @if($skill->icon)
                                            <i class="{{ $skill->icon }} text-blue-500"></i>
                                        @endif
                                        <span class="text-white font-semibold">{{ $skill->name }}</span>
                                    </div>
                                    <span class="text-gray-400">{{ $skill->percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-full rounded-full" style="width: {{ $skill->percentage }}%"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
        
        <!-- Projects Section -->
        @if($projects->count() > 0)
        <section id="projects" class="py-20 bg-[#1A1A1A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">
                        My <span class="text-blue-500">Projects</span>
                    </h2>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                        Here are some of my recent projects
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($projects as $project)
                    <div class="group bg-[#0A0A0A] rounded-xl overflow-hidden border border-gray-800 hover:border-blue-500 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-500/20" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="relative h-56 bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center overflow-hidden">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <i class="fas fa-laptop-code text-8xl text-white/20 group-hover:scale-110 transition-transform duration-500"></i>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 group-hover:text-blue-500 transition-colors duration-300">
                                {{ $project->title }}
                            </h3>
                            <p class="text-gray-400 mb-4 line-clamp-2">
                                {{ $project->description }}
                            </p>
                            @if($project->technologies)
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach(is_array($project->technologies) ? $project->technologies : [$project->technologies] as $tech)
                                <span class="px-3 py-1 bg-blue-500/10 text-blue-400 text-xs rounded-full border border-blue-500/20">{{ $tech }}</span>
                                @endforeach
                            </div>
                            @endif
                            <div class="flex gap-4">
                                @if($project->demo_link)
                                <a href="{{ $project->demo_link }}" target="_blank" class="flex items-center gap-2 text-blue-500 hover:text-blue-400 transition-colors duration-300">
                                    <i class="fas fa-external-link-alt"></i>
                                    <span class="text-sm font-medium">Live Demo</span>
                                </a>
                                @endif
                                @if($project->github_link)
                                <a href="{{ $project->github_link }}" target="_blank" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors duration-300">
                                    <i class="fab fa-github"></i>
                                    <span class="text-sm font-medium">GitHub</span>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
        
        <!-- Education Section -->
        @if($educations->count() > 0)
        <section id="education" class="py-20 bg-[#0A0A0A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">
                        My <span class="text-blue-500">Education</span>
                    </h2>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                        My timeline academic
                    </p>
                </div>
                
                <!-- Timeline -->
                <div class="relative">
                    <!-- Vertical Line -->
                    <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-gradient-to-b from-blue-500 via-purple-500 to-pink-500 hidden md:block"></div>
                    
                    <!-- Timeline Items -->
                    <div class="space-y-12">
                        @foreach($educations as $education)
                        <div class="relative" data-aos="fade-{{ $loop->iteration % 2 == 0 ? 'left' : 'right' }}">
                            <div class="flex items-center {{ $loop->iteration % 2 == 0 ? 'justify-start md:w-1/2 md:ml-auto pl-8' : 'justify-end md:w-1/2 pr-8' }}">
                                <div class="bg-[#1A1A1A] p-6 rounded-xl border border-gray-800 hover:border-blue-500 transition-all duration-300 w-full">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-12 h-12 bg-blue-500/10 rounded-full flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-graduation-cap text-blue-500 text-xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold">{{ $education->institution ?? $education->school }}</h3>
                                            <p class="text-gray-400 text-sm">{{ $education->year_start ?? $education->start_year }} - {{ $education->year_end ?? $education->end_year }}</p>
                                        </div>
                                    </div>
                                    @if($education->degree || $education->level)
                                    <p class="text-gray-300 mb-2">
                                        <span class="font-semibold text-blue-500">Jurusan/Degree:</span> {{ $education->degree ?? $education->level }}
                                    </p>
                                    @endif
                                    @if($education->description)
                                    <p class="text-gray-400 text-sm">
                                        {{ $education->description }}
                                    </p>
                                    @endif
                                </div>
                            </div>
                            <!-- Timeline Dot -->
                            <div class="absolute left-1/2 top-6 transform -translate-x-1/2 w-6 h-6 bg-blue-500 rounded-full border-4 border-[#0A0A0A] z-10 hidden md:block"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif
        
        <!-- Contact Section -->
        @if($contactLinks->count() > 0)
        <section id="contact" class="py-20 bg-[#1A1A1A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">
                        Contact <span class="text-blue-500">Me</span>
                    </h2>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                        Feel free to reach out to me through any of these platforms
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($contactLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" class="group" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="bg-[#0A0A0A] p-8 rounded-xl border border-gray-800 hover:border-blue-500 transition-all duration-300 hover:-translate-y-2 text-center hover:shadow-xl h-full">
                            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-blue-500 to-purple-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                @if($link->icon)
                                    <i class="{{ $link->icon }} text-white text-3xl"></i>
                                @else
                                    <i class="fas fa-link text-white text-3xl"></i>
                                @endif
                            </div>
                            <h3 class="text-xl font-bold mb-2 group-hover:text-blue-500 transition-colors duration-300">{{ ucfirst($link->platform) }}</h3>
                            <p class="text-gray-400 text-sm truncate">{{ str_replace(['https://', 'http://', 'www.'], '', $link->url) }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
        
    </main>
    
    <!-- Footer -->
    @include('frontend.layouts.footer')
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
</body>
</html>
