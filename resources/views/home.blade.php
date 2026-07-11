@extends('welcome')

@section('title', 'Home')

@section('content')
        <!-- Hero Section -->
        <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
            <!-- Background Effects -->
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-900/20 via-black to-cyan-900/20"></div>
                <div class="animated-grid absolute inset-0 opacity-10"></div>
                <div class="absolute top-20 left-10 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse-slow"></div>
                <div class="absolute bottom-20 right-10 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 2s;"></div>
            </div>

            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                    <!-- Left Content -->
                    <div class="text-center lg:text-left">
                        <div class="hero-content space-y-6 lg:space-y-8">
                            <div class="inline-flex items-center px-4 py-2 glass-effect rounded-full">
                                <span class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse mr-3"></span>
                                <span class="text-sm font-medium text-gray-300">Welcome to my portfolio</span>
                            </div>
                            
                            <div>
                                <p class="text-lg text-gray-400 mb-2">Hello, I'm</p>
                                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight">
                                    Anjana Basnet 
                                </h1>
                                <div class="text-xl sm:text-2xl lg:text-3xl mt-4">
                                    <span class="text-gray-400">I'm a </span>
                                    <span id="typing-text" class="gradient-text font-semibold"></span>
                                    <span class="typing-cursor text-cyan-400">|</span>
                                </div>
                            </div>
                            
                            <p class="text-gray-400 text-base sm:text-lg max-w-xl mx-auto lg:mx-0">
                                I build modern, responsive, and interactive web applications using Laravel, Tailwind CSS, MySQL, and GSAP. Passionate about clean code, smooth user experiences, and continuously learning new technologies to grow as a developer.
                            </p>
                            
                            <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                                <a href="#contact" class="magnetic-btn group px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-2xl font-semibold text-black hover:scale-105 transition-all duration-300 text-sm sm:text-base">
                                    Let's Talk
                                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform inline-block"></i>
                                </a>
                                <a href="#" class="magnetic-btn px-6 sm:px-8 py-3 sm:py-4 glass-effect rounded-2xl font-semibold text-white hover:bg-white/10 hover:scale-105 transition-all duration-300 text-sm sm:text-base">
                                    <i class="fas fa-download mr-2"></i> Download CV
                                </a>
                            </div>
                            
                            <!-- Social Links -->
                            <div class="flex space-x-4 justify-center lg:justify-start pt-4">
                                <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 hover:border-cyan-400/50 transition-all duration-300 group">
                                    <i class="fab fa-github text-lg group-hover:text-cyan-400 transition-colors"></i>
                                </a>
                                <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 hover:border-cyan-400/50 transition-all duration-300 group">
                                    <i class="fab fa-linkedin-in text-lg group-hover:text-cyan-400 transition-colors"></i>
                                </a>
                                <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 hover:border-cyan-400/50 transition-all duration-300 group">
                                    <i class="fab fa-facebook-f text-lg group-hover:text-cyan-400 transition-colors"></i>
                                </a>
                                <a href="#" class="w-10 h-10 sm:w-12 sm:h-12 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 hover:border-cyan-400/50 transition-all duration-300 group">
                                    <i class="fab fa-instagram text-lg group-hover:text-cyan-400 transition-colors"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Content - Profile Image -->
                    <div class="relative mx-auto lg:mx-0">
                        <div class="relative w-64 h-64 sm:w-80 sm:h-80 lg:w-96 lg:h-96 mx-auto">
                            <div class="absolute inset-0 bg-gradient-to-br from-cyan-400 to-purple-500 rounded-full blur-xl opacity-50 animate-pulse-slow"></div>
                            <div class="relative w-full h-full rounded-full border-2 border-white/20 overflow-hidden floating">
                                <img src="{{ asset('images/anjana.jpeg') }}" 
                                     alt="Profile" 
                                     class="w-full h-full object-cover">
                            </div>
                            <!-- Decorative Elements -->
                            <div class="absolute -top-4 -right-4 w-20 h-20 bg-cyan-400/20 rounded-full blur-xl"></div>
                            <div class="absolute -bottom-4 -left-4 w-20 h-20 bg-purple-500/20 rounded-full blur-xl"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
                <div class="w-6 h-10 border-2 border-white/20 rounded-full flex justify-center">
                    <div class="w-1.5 h-3 bg-cyan-400 rounded-full mt-2 animate-bounce"></div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="relative py-20 lg:py-32 overflow-hidden">
            <div class="absolute inset-0 bg-dark-100"></div>
            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center mb-16 lg:mb-20">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold gradient-text mb-4">About Me</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">Get to know me better</p>
                </div>

                <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center mb-20">
                    <!-- Left: About Text -->
                    <div class="space-y-6">
                        <div class="glass-card p-6 sm:p-8">
                            <h3 class="text-xl sm:text-2xl font-bold mb-4">Who I Am</h3>
                            <p class="text-gray-400 leading-relaxed">
                                Passionate Web Developer and BSc CSIT student with experience in Laravel, Tailwind CSS, MySQL, and GSAP. Skilled in HTML, CSS, JavaScript, C, C++, Java, and C#, while continuously learning Python and modern web development to build responsive and engaging applications.                        </div>
                        <div class="glass-card p-6 sm:p-8">
                            <h3 class="text-xl sm:text-2xl font-bold mb-4">My Story</h3>
                            <p class="text-gray-400 leading-relaxed">
                                My journey as a developer began with curiosity and a desire to create meaningful digital experiences. I enjoy learning new technologies, solving real-world problems, and building modern, responsive websites. Every project is an opportunity for me to learn, improve, and grow as a web developer.                            </p>
                        </div>
                    </div>
                    
                    <!-- Right: Stats -->
                    <div class="grid grid-cols-2 gap-4 sm:gap-6">
                        <div class="glass-card p-6 text-center">
                            <div class="text-3xl sm:text-4xl font-bold gradient-text counter" data-target="15">0</div>
                            <p class="text-gray-400 mt-2 text-sm sm:text-base">Projects Completed</p>
                        </div>
                        <div class="glass-card p-6 text-center">
                            <div class="text-3xl sm:text-4xl font-bold gradient-text counter" data-target="5">0</div>
                            <p class="text-gray-400 mt-2 text-sm sm:text-base">Technologies</p>
                        </div>
                        <div class="glass-card p-6 text-center">
                            <div class="text-3xl sm:text-4xl font-bold gradient-text counter" data-target="2">0</div>
                            <p class="text-gray-400 mt-2 text-sm sm:text-base">Years Experience</p>
                        </div>
                        <div class="glass-card p-6 text-center">
                            <div class="text-3xl sm:text-4xl font-bold gradient-text counter" data-target="10">0</div>
                            <p class="text-gray-400 mt-2 text-sm sm:text-base">Happy Clients</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section id="skills" class="relative py-20 lg:py-32 overflow-hidden">
            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 lg:mb-20">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold gradient-text mb-4">Skills & Technologies</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">Technologies I work with</p>
                </div>

                <!-- Programming Languages -->
                <div class="mb-16">
                    <h3 class="text-xl sm:text-2xl font-bold mb-8 text-center lg:text-left">Programming Languages</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                        <!-- HTML -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fab fa-html5 text-4xl text-orange-500 mb-4"></i>
                            <h4 class="font-semibold mb-3">HTML</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-orange-500 to-red-500 h-2 rounded-full" data-progress="95" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">95%</span>
                        </div>

                        <!-- CSS -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fab fa-css3-alt text-4xl text-blue-500 mb-4"></i>
                            <h4 class="font-semibold mb-3">CSS</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-blue-500 to-cyan-500 h-2 rounded-full" data-progress="90" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">90%</span>
                        </div>

                        <!-- JavaScript -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fab fa-js text-4xl text-yellow-500 mb-4"></i>
                            <h4 class="font-semibold mb-3">JavaScript</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-yellow-500 to-yellow-300 h-2 rounded-full" data-progress="85" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">85%</span>
                        </div>

                        <!-- PHP -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fab fa-php text-4xl text-indigo-500 mb-4"></i>
                            <h4 class="font-semibold mb-3">PHP</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full" data-progress="88" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">88%</span>
                        </div>

                        <!-- Python -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fab fa-python text-4xl text-blue-600 mb-4"></i>
                            <h4 class="font-semibold mb-3">Python</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-blue-600 to-green-500 h-2 rounded-full" data-progress="75" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">75%</span>
                        </div>

                        <!-- SQL -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fas fa-database text-4xl text-gray-400 mb-4"></i>
                            <h4 class="font-semibold mb-3">SQL</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-gray-500 to-gray-300 h-2 rounded-full" data-progress="82" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">82%</span>
                        </div>

                        <!-- C -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fas fa-code text-4xl text-blue-700 mb-4"></i>
                            <h4 class="font-semibold mb-3">C</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-blue-700 to-blue-400 h-2 rounded-full" data-progress="70" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">70%</span>
                        </div>

                        <!-- C++ -->
                        <div class="glass-card p-6 text-center group">
                            <i class="fas fa-code text-4xl text-purple-700 mb-4"></i>
                            <h4 class="font-semibold mb-3">C++</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-purple-700 to-pink-500 h-2 rounded-full" data-progress="65" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">65%</span>
                        </div>
                    </div>
                </div>

                <!-- Frameworks -->
                <div class="mb-16">
                    <h3 class="text-xl sm:text-2xl font-bold mb-8 text-center lg:text-left">Frameworks & Libraries</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-6">
                        <div class="glass-card p-6 text-center">
                            <i class="fab fa-laravel text-4xl text-red-500 mb-4"></i>
                            <h4 class="font-semibold mb-3">Laravel</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-red-500 to-red-400 h-2 rounded-full" data-progress="92" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">92%</span>
                        </div>

                        <div class="glass-card p-6 text-center">
                            <i class="fas fa-wind text-4xl text-cyan-400 mb-4"></i>
                            <h4 class="font-semibold mb-3">Tailwind CSS</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-cyan-400 to-blue-500 h-2 rounded-full" data-progress="90" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">90%</span>
                        </div>

                        <div class="glass-card p-6 text-center">
                            <i class="fab fa-bootstrap text-4xl text-purple-500 mb-4"></i>
                            <h4 class="font-semibold mb-3">Bootstrap</h4>
                            <div class="w-full bg-white/10 rounded-full h-2">
                                <div class="skill-progress bg-gradient-to-r from-purple-500 to-purple-400 h-2 rounded-full" data-progress="85" style="width: 0%"></div>
                            </div>
                            <span class="text-sm text-gray-400 mt-2 block">85%</span>
                        </div>
                    </div>
                </div>

                <!-- Tools -->
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold mb-8 text-center lg:text-left">Tools & Platforms</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">
                        <div class="glass-card p-6 text-center">
                            <i class="fab fa-git-alt text-4xl text-orange-600 mb-4"></i>
                            <h4 class="font-semibold">Git</h4>
                        </div>
                        <div class="glass-card p-6 text-center">
                            <i class="fab fa-github text-4xl text-white mb-4"></i>
                            <h4 class="font-semibold">GitHub</h4>
                        </div>
                        <div class="glass-card p-6 text-center">
                            <i class="fas fa-code text-4xl text-blue-400 mb-4"></i>
                            <h4 class="font-semibold">VS Code</h4>
                        </div>
                        <div class="glass-card p-6 text-center">
                            <i class="fab fa-figma text-4xl text-purple-400 mb-4"></i>
                            <h4 class="font-semibold">Figma</h4>
                        </div>
                        <div class="glass-card p-6 text-center">
                            <i class="fas fa-server text-4xl text-orange-400 mb-4"></i>
                            <h4 class="font-semibold">XAMPP</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="relative py-20 lg:py-32 overflow-hidden bg-dark-100">
            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 lg:mb-20">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold gradient-text mb-4">Featured Projects</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">Some of my recent work</p>
                </div>

                <!-- Filter Buttons -->
                <div class="flex flex-wrap justify-center gap-3 mb-12">
                    <button class="filter-btn active px-6 py-2 glass-effect rounded-xl text-sm font-medium hover:bg-white/10 transition-all" data-filter="all">All</button>
                    <button class="filter-btn px-6 py-2 glass-effect rounded-xl text-sm font-medium hover:bg-white/10 transition-all" data-filter="web">Web Apps</button>
                    <button class="filter-btn px-6 py-2 glass-effect rounded-xl text-sm font-medium hover:bg-white/10 transition-all" data-filter="design">Design</button>
                </div>

                <!-- Projects Grid -->
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    <!-- Project 1 -->
                    <div class="project-card glass-card overflow-hidden group" data-category="web">
                        <div class="project-image relative overflow-hidden h-48 sm:h-56">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" 
                                 alt="Project 1" 
                                 class="w-full h-full object-cover transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                                <div class="flex space-x-3">
                                    <span class="px-3 py-1 bg-cyan-400/20 rounded-full text-xs text-cyan-400">Laravel</span>
                                    <span class="px-3 py-1 bg-purple-500/20 rounded-full text-xs text-purple-400">React</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold mb-2">E-Commerce Platform</h3>
                            <p class="text-gray-400 text-sm mb-4">A full-featured e-commerce platform with payment integration and admin dashboard.</p>
                            <div class="flex space-x-3">
                                <a href="#" class="flex-1 px-4 py-2 glass-effect rounded-xl text-sm text-center hover:bg-cyan-400/20 transition-all">
                                    <i class="fab fa-github mr-2"></i> Code
                                </a>
                                <a href="#" class="flex-1 px-4 py-2 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-xl text-sm text-center text-black font-medium hover:scale-105 transition-transform">
                                    <i class="fas fa-external-link-alt mr-2"></i> Demo
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Project 2 -->
                    <div class="project-card glass-card overflow-hidden group" data-category="mobile">
                        <div class="project-image relative overflow-hidden h-48 sm:h-56">
                            <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&h=400&fit=crop" 
                                 alt="Project 2" 
                                 class="w-full h-full object-cover transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                                <div class="flex space-x-3">
                                    <span class="px-3 py-1 bg-green-500/20 rounded-full text-xs text-green-400">Flutter</span>
                                    <span class="px-3 py-1 bg-blue-500/20 rounded-full text-xs text-blue-400">Firebase</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold mb-2">Task Management App</h3>
                            <p class="text-gray-400 text-sm mb-4">Cross-platform task management app with real-time collaboration features.</p>
                            <div class="flex space-x-3">
                                <a href="#" class="flex-1 px-4 py-2 glass-effect rounded-xl text-sm text-center hover:bg-cyan-400/20 transition-all">
                                    <i class="fab fa-github mr-2"></i> Code
                                </a>
                                <a href="#" class="flex-1 px-4 py-2 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-xl text-sm text-center text-black font-medium hover:scale-105 transition-transform">
                                    <i class="fas fa-external-link-alt mr-2"></i> Demo
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Project 3 -->
                    <div class="project-card glass-card overflow-hidden group" data-category="design">
                        <div class="project-image relative overflow-hidden h-48 sm:h-56">
                            <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?w=600&h=400&fit=crop" 
                                 alt="Project 3" 
                                 class="w-full h-full object-cover transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                                <div class="flex space-x-3">
                                    <span class="px-3 py-1 bg-pink-500/20 rounded-full text-xs text-pink-400">Figma</span>
                                    <span class="px-3 py-1 bg-yellow-500/20 rounded-full text-xs text-yellow-400">UI/UX</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold mb-2">Dashboard UI Kit</h3>
                            <p class="text-gray-400 text-sm mb-4">Modern dashboard design system with 50+ components and dark theme.</p>
                            <div class="flex space-x-3">
                                <a href="#" class="flex-1 px-4 py-2 glass-effect rounded-xl text-sm text-center hover:bg-cyan-400/20 transition-all">
                                    <i class="fab fa-figma mr-2"></i> Design
                                </a>
                                <a href="#" class="flex-1 px-4 py-2 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-xl text-sm text-center text-black font-medium hover:scale-105 transition-transform">
                                    <i class="fas fa-external-link-alt mr-2"></i> Preview
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Experience Section -->
        <section id="experience" class="relative py-20 lg:py-32 overflow-hidden">
            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 lg:mb-20">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold gradient-text mb-4">Work Experience</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">My professional journey</p>
                </div>

                <!-- Timeline -->
                <div class="relative max-w-4xl mx-auto">
                    <!-- Timeline Line -->
                    <div class="absolute left-4 lg:left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-cyan-400 to-purple-500 transform lg:-translate-x-1/2"></div>

                    <!-- Experience Items -->
                    <div class="space-y-12">
                        <!-- Item 1 -->
                        <div class="timeline-item relative pl-12 lg:pl-0">
                            <div class="lg:w-1/2 lg:pr-12 lg:ml-auto">
                                <div class="glass-card p-6 relative">
                                    <div class="absolute left-0 lg:left-auto lg:-right-12 top-6 w-8 h-8 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-full border-4 border-black transform -translate-x-1/2 lg:translate-x-1/2"></div>
                                    <span class="text-cyan-400 text-sm font-semibold">2025 - Present</span>
                                    <h3 class="text-xl font-bold mt-2">Web Developer & Personal Projects</h3>
                                    <p class="text-gray-400 mt-1">AT Solution Nepal</p>
                                    <p class="text-gray-500 text-sm mt-3">Developing responsive web applications and personal portfolio projects using Laravel, Tailwind CSS, MySQL, and GSAP. Continuously improving my skills by building real-world projects and learning modern web development technologies.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="timeline-item relative pl-12 lg:pl-0">
                            <div class="lg:w-1/2 lg:pr-12">
                                <div class="glass-card p-6 relative">
                                    <div class="absolute left-0 lg:left-auto lg:-right-12 top-6 w-8 h-8 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-full border-4 border-black transform -translate-x-1/2 lg:translate-x-1/2"></div>
                                    <span class="text-cyan-400 text-sm font-semibold">2024</span>
                                    <h3 class="text-xl font-bold mt-2">Computer Instructor</h3>
                                    <p class="text-gray-400 mt-1">Letang Multi Technical  College</p>
                                    <p class="text-gray-500 text-sm mt-3">Worked as a Computer Instructor at technical institutes, teaching fundamental computer skills and supporting students in developing practical knowledge through interactive learning sessions.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="timeline-item relative pl-12 lg:pl-0">
                            <div class="lg:w-1/2 lg:pr-12 lg:ml-auto">
                                <div class="glass-card p-6 relative">
                                    <div class="absolute left-0 lg:left-auto lg:-right-12 top-6 w-8 h-8 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-full border-4 border-black transform -translate-x-1/2 lg:translate-x-1/2"></div>
                                    <span class="text-cyan-400 text-sm font-semibold">2023</span>
                                    <h3 class="text-xl font-bold mt-2">Assistant Trainer (OJT)</h3>
                                    <p class="text-gray-400 mt-1">British language & technical institute</p>
                                    <p class="text-gray-500 text-sm mt-3">Assisted instructors during my On-the-Job Training (OJT), helping students understand basic computer concepts and practical applications while gaining hands-on teaching and communication experience.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Education Section -->
        <section id="education" class="relative py-20 lg:py-32 overflow-hidden bg-dark-100">
            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 lg:mb-20">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold gradient-text mb-4">Education</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">My academic background</p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto">
                    <!-- SEE -->
                    <div class="glass-card p-6 text-center group hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:rotate-6 transition-transform">
                            <i class="fas fa-school text-2xl text-black"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2">School Education (SEE)</h3>
                        <p class="text-gray-400 text-sm mb-2">Shree Shanti Bhagawati Secondary School</p>
                        <p class="text-cyan-400 text-sm">2022</p>
                        <p class="text-gray-500 text-xs mt-2">GPA: 3.36/4.0</p>
                    </div>

                    <!-- Higher Secondary -->
                    <div class="glass-card p-6 text-center group hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:rotate-6 transition-transform">
                            <i class="fas fa-building text-2xl text-black"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Higher Secondary (+2)</h3>
                        <p class="text-gray-400 text-sm mb-2">Shree Shanti Bhangawati Secondary School</p>
                        <p class="text-cyan-400 text-sm">2025</p>
                        <p class="text-gray-500 text-xs mt-2">Technical Stream</p>
                    </div>

                    <!-- Bachelor -->
                    <div class="glass-card p-6 text-center group hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:rotate-6 transition-transform">
                            <i class="fas fa-graduation-cap text-2xl text-black"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Bachelor (BSc CSIT)</h3>
                        <p class="text-gray-400 text-sm mb-2">TU University</p>
                        <p class="text-cyan-400 text-sm">2025 - Present</p>
                        <p class="text-gray-500 text-xs mt-2">Computer Science & IT</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Certificates Section -->
        <section id="certificates" class="relative py-20 lg:py-32 overflow-hidden">
            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 lg:mb-20">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold gradient-text mb-4">Certificates</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">My achievements and certifications</p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    <!-- Certificate 1 -->
                    <div class="certificate-card glass-card p-4 group relative shine-effect overflow-hidden">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset('images/bt.jpeg') }}" 
                                 alt="Certificate" 
                                 class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="certificate-overlay absolute inset-0 bg-gradient-to-t from-black/90 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <button class="px-6 py-2 bg-cyan-400 text-black rounded-xl font-medium hover:scale-105 transition-transform">
                                    <i class="fas fa-eye mr-2"></i> View
                                </button>
                            </div>
                        </div>
                        <h3 class="font-bold">Basic Computer Training Certificate</h3>
                        <p class="text-gray-400 text-sm mt-1">British Language & Technical Institute</p>
                        <p class="text-cyan-400 text-xs mt-2">2023</p>
                    </div>

                    <!-- Certificate 2 -->
                    <div class="certificate-card glass-card p-4 group relative shine-effect overflow-hidden">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset('images/mt.jpeg') }}" 
                                 alt="Certificate" 
                                 class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="certificate-overlay absolute inset-0 bg-gradient-to-t from-black/90 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <button class="px-6 py-2 bg-cyan-400 text-black rounded-xl font-medium hover:scale-105 transition-transform">
                                    <i class="fas fa-eye mr-2"></i> View
                                </button>
                            </div>
                        </div>
                        <h3 class="font-bold">Computer Instructor Certificate</h3>
                        <p class="text-gray-400 text-sm mt-1">Letang Technical Institute</p>
                        <p class="text-cyan-400 text-xs mt-2">2024</p>
                    </div>

                    <!-- Certificate 3 -->
                    <div class="certificate-card glass-card p-4 group relative shine-effect overflow-hidden">
                        <div class="relative overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset('images/at.jpeg') }}" 
                                 alt="Certificate" 
                                 class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="certificate-overlay absolute inset-0 bg-gradient-to-t from-black/90 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <button class="px-6 py-2 bg-cyan-400 text-black rounded-xl font-medium hover:scale-105 transition-transform">
                                    <i class="fas fa-eye mr-2"></i> View
                                </button>
                            </div>
                        </div>
                        <h3 class="font-bold">Laravel Development</h3>
                        <p class="text-gray-400 text-sm mt-1">AT Solution</p>
                        <p class="text-cyan-400 text-xs mt-2">2025</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="relative py-20 lg:py-32 overflow-hidden bg-dark-100">
            <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16 lg:mb-20">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold gradient-text mb-4">Get In Touch</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">Let's work together on your next project</p>
                </div>

                <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 max-w-6xl mx-auto">
                    <!-- Left: Contact Info -->
                    <div class="space-y-8">
                        <div class="glass-card p-6 sm:p-8">
                            <h3 class="text-xl sm:text-2xl font-bold mb-6">Contact Information</h3>
                            <div class="space-y-6">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 glass-effect rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-map-marker-alt text-cyan-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold mb-1">Address</h4>
                                        <p class="text-gray-400 text-sm">Biratnagar, Nepal</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 glass-effect rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-envelope text-cyan-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold mb-1">Email</h4>
                                        <p class="text-gray-400 text-sm">anjanaabasnet56@.com</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 glass-effect rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-phone text-cyan-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold mb-1">Phone</h4>
                                        <p class="text-gray-400 text-sm">+977 9742291832</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Social Links -->
                            <div class="flex space-x-4 mt-8">
                                <a href="https://github.com/anjanabasnet63" class="w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all">
                                    <i class="fab fa-github"></i>
                                </a>
                                <a href="https://www.linkedin.com/in/anjanaa-basnet-668659418/" class="w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://www.facebook.com/anjana.basnet.103276" class="w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://www.instagram.com/" class="w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Contact Form -->
                    <div class="glass-card p-6 sm:p-8">
                        <h3 class="text-xl sm:text-2xl font-bold mb-6">Send Message</h3>
                        <form id="contactForm" class="space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Name</label>
                                <input type="text" 
                                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-cyan-400 focus:outline-none transition-colors text-white"
                                       placeholder="Your name"
                                       required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                                <input type="email" 
                                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-cyan-400 focus:outline-none transition-colors text-white"
                                       placeholder="your@email.com"
                                       required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Subject</label>
                                <input type="text" 
                                       class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-cyan-400 focus:outline-none transition-colors text-white"
                                       placeholder="Subject"
                                       required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Message</label>
                                <textarea rows="5" 
                                          class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl focus:border-cyan-400 focus:outline-none transition-colors text-white resize-none"
                                          placeholder="Your message"
                                          required></textarea>
                            </div>
                            <button type="submit" 
                                    class="w-full py-4 bg-gradient-to-r from-cyan-400 to-purple-500 rounded-xl font-semibold text-black hover:scale-105 transition-transform">
                                <i class="fas fa-paper-plane mr-2"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
 @endsection