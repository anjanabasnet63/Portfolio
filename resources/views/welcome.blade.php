<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Premium Portfolio - Professional Developer Portfolio">
    <title>anjana-basnet</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'space': ['Space Grotesk', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#00E5FF',
                        secondary: '#8B5CF6',
                        dark: {
                            DEFAULT: '#000000',
                            100: '#0F0F0F',
                            200: '#111111',
                            300: '#222222',
                        }
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'spin-slow': 'spin 3s linear infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 20px rgba(0, 229, 255, 0.5)' },
                            '100%': { boxShadow: '0 0 40px rgba(0, 229, 255, 0.8)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <style>        
        body {
            font-family: 'Space Grotesk', sans-serif;
        }
        
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #000000;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #00E5FF, #8B5CF6);
            border-radius: 3px;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .glass-card {
            background: rgba(17, 17, 17, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(0, 229, 255, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 229, 255, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #00E5FF, #8B5CF6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gradient-border {
            position: relative;
            background: linear-gradient(135deg, #00E5FF, #8B5CF6);
            padding: 2px;
            border-radius: 24px;
        }
        
        .gradient-border-inner {
            background: #111111;
            border-radius: 22px;
            height: 100%;
        }
        
        .animated-grid {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }
        
        @keyframes gridMove {
            0% { transform: perspective(500px) rotateX(60deg) translateY(0); }
            100% { transform: perspective(500px) rotateX(60deg) translateY(50px); }
        }
        
        .typing-cursor {
            animation: blink 1s step-end infinite;
        }
        
        @keyframes blink {
            50% { opacity: 0; }
        }
        
        .project-card:hover .project-image img {
            transform: scale(1.1);
        }
        
        .certificate-card:hover .certificate-overlay {
            opacity: 1;
        }
        
        .nav-blur {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
        }
        
        .magnetic-btn {
            transition: transform 0.3s ease;
        }
        
        .progress-bar {
            transition: width 1.5s ease-in-out;
        }
        
        @keyframes shine {
            0% { left: -100%; }
            100% { left: 200%; }
        }
        
        .shine-effect {
            position: relative;
            overflow: hidden;
        }
        
        .shine-effect::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: shine 3s infinite;
        }
    </style>
</head>
<body class="bg-black text-white overflow-x-hidden">
    
    <!-- Custom Cursor -->
    <div class="custom-cursor hidden lg:block"></div>
    <div class="cursor-follower hidden lg:block"></div>
    
    <!-- Loading Screen -->
    <div id="loader" class="fixed inset-0 z-[100] bg-black flex items-center justify-center">
        <div class="text-center">
            <div class="w-16 h-16 border-4 border-cyan-400 border-t-transparent rounded-full animate-spin mx-auto mb-8"></div>
            <h2 class="text-2xl font-bold gradient-text">Loading...</h2>
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content" class="hidden">
        
        <!-- Navigation -->
        <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 lg:h-20">
                    <!-- Logo -->
                    <a href="#home" class="flex-shrink-0">
                        <h1 class="text-xl lg:text-2xl font-bold gradient-text">Portfolio.</h1>
                    </a>

                    <!-- Desktop Navigation -->
                    <div class="hidden lg:flex items-center space-x-1">
                        <a href="#home" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">Home</a>
                        <a href="#about" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">About</a>
                        <a href="#skills" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">Skills</a>
                        <a href="#projects" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">Projects</a>
                        <a href="#experience" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">Experience</a>
                        <a href="#education" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">Education</a>
                        <a href="#certificates" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">Certificates</a>
                        <a href="#contact" class="nav-link px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors duration-300">Contact</a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="lg:hidden relative w-10 h-10 focus:outline-none">
                        <span class="block w-6 h-0.5 bg-white transition-all duration-300 absolute top-4 left-2"></span>
                        <span class="block w-6 h-0.5 bg-white transition-all duration-300 absolute top-5 left-2"></span>
                        <span class="block w-6 h-0.5 bg-white transition-all duration-300 absolute top-6 left-2"></span>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="lg:hidden hidden bg-black/95 backdrop-blur-xl border-t border-white/10">
                <div class="container mx-auto px-4 py-4">
                    <div class="flex flex-col space-y-2">
                        <a href="#home" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">Home</a>
                        <a href="#about" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">About</a>
                        <a href="#skills" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">Skills</a>
                        <a href="#projects" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">Projects</a>
                        <a href="#experience" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">Experience</a>
                        <a href="#education" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">Education</a>
                        <a href="#certificates" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">Certificates</a>
                        <a href="#contact" class="mobile-link px-4 py-3 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-white/5 rounded-xl transition-all">Contact</a>
                    </div>
                </div>
            </div>
        </nav>

            @yield('content')
        <!-- Footer -->
        <footer class="relative bg-black border-t border-white/10">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                    <!-- Brand -->
                    <div class="sm:col-span-2 lg:col-span-1">
                        <h3 class="text-2xl font-bold gradient-text mb-4">Portfolio.</h3>
                        <p class="text-gray-400 text-sm">Creating exceptional digital experiences with modern technologies.</p>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="font-semibold mb-4">Quick Links</h4>
                        <ul class="space-y-2">
                            <li><a href="#home" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">Home</a></li>
                            <li><a href="#about" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">About</a></li>
                            <li><a href="#projects" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">Projects</a></li>
                            <li><a href="#contact" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">Contact</a></li>
                        </ul>
                    </div>

                    <!-- Services -->
                    <div>
                        <h4 class="font-semibold mb-4">Services</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">Web Development</a></li>
                            <li><a href="#" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">UI/UX Design</a></li>
                            <li><a href="#" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">API Development</a></li>
                            <li><a href="#" class="text-gray-400 text-sm hover:text-cyan-400 transition-colors">Consultation</a></li>
                        </ul>
                    </div>

                    <!-- Social -->
                    <div>
                        <h4 class="font-semibold mb-4">Follow Me</h4>
                        <div class="flex space-x-3">
                            <a href="https://github.com/anjanabasnet63" class="w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/anjanaa-basnet-668659418/" class="w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="border-t border-white/10 pt-8 flex flex-col sm:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">&copy; 2024 Portfolio. All rights reserved.</p>
                    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                            class="mt-4 sm:mt-0 w-10 h-10 glass-effect rounded-xl flex items-center justify-center hover:bg-cyan-400/20 transition-all group">
                        <i class="fas fa-arrow-up group-hover:-translate-y-1 transition-transform"></i>
                    </button>
                </div>
            </div>
        </footer>
    </div>

    <!-- GSAP Animations Script -->
    <script>
        // Wait for DOM to load
        document.addEventListener('DOMContentLoaded', () => {
            
            // Hide loader and show content
            gsap.to('#loader', {
                opacity: 0,
                duration: 0.3,
                delay: 1,
                onComplete: () => {
                    document.getElementById('loader').style.display = 'none';
                    document.getElementById('main-content').classList.remove('hidden');
                    initAnimations();
                }
            });

            function initAnimations() {
                // Register ScrollTrigger
                gsap.registerPlugin(ScrollTrigger);

               
                // Navbar Scroll Effect
                const navbar = document.getElementById('navbar');
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 50) {
                        navbar.classList.add('nav-blur', 'border-b', 'border-white/10');
                    } else {
                        navbar.classList.remove('nav-blur', 'border-b', 'border-white/10');
                    }
                });

                // Mobile Menu Toggle
                const mobileMenuBtn = document.getElementById('mobile-menu-btn');
                const mobileMenu = document.getElementById('mobile-menu');
                const menuSpans = mobileMenuBtn.querySelectorAll('span');
                
                mobileMenuBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                    
                    // Animate hamburger
                    if (!mobileMenu.classList.contains('hidden')) {
                        menuSpans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                        menuSpans[1].style.opacity = '0';
                        menuSpans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
                    } else {
                        menuSpans[0].style.transform = 'rotate(0) translate(0, 0)';
                        menuSpans[1].style.opacity = '1';
                        menuSpans[2].style.transform = 'rotate(0) translate(0, 0)';
                    }
                });

                // Close mobile menu on link click
                document.querySelectorAll('.mobile-link').forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        menuSpans[0].style.transform = 'rotate(0) translate(0, 0)';
                        menuSpans[1].style.opacity = '1';
                        menuSpans[2].style.transform = 'rotate(0) translate(0, 0)';
                    });
                });

                // Typing Effect
                const texts = [ 'Web Developer', 'Laravel Developer', 'Python Beginner'];
                let textIndex = 0;
                let charIndex = 0;
                let isDeleting = false;
                const typingElement = document.getElementById('typing-text');
                
                function type() {
                    const currentText = texts[textIndex];
                    
                    if (isDeleting) {
                        typingElement.textContent = currentText.substring(0, charIndex - 1);
                        charIndex--;
                    } else {
                        typingElement.textContent = currentText.substring(0, charIndex + 1);
                        charIndex++;
                    }
                    
                    if (!isDeleting && charIndex === currentText.length) {
                        setTimeout(() => isDeleting = true, 2000);
                    } else if (isDeleting && charIndex === 0) {
                        isDeleting = false;
                        textIndex = (textIndex + 1) % texts.length;
                    }
                    
                    const speed = isDeleting ? 50 : 100;
                    setTimeout(type, speed);
                }
                
                if (typingElement) {
                    type();
                }

                // Hero Animations
                const tl = gsap.timeline();
                tl.from('.hero-content > *', {
                    y: 50,
                    opacity: 0,
                    duration: 1,
                    stagger: 0.2,
                    ease: 'power3.out'
                });

                // Floating animation for profile image
                gsap.to('.floating', {
                    y: -20,
                    duration: 2,
                    repeat: -1,
                    yoyo: true,
                    ease: 'power1.inOut'
                });

                // Scroll Animations
                gsap.utils.toArray('.glass-card').forEach((card, index) => {
                    gsap.from(card, {
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 85%',
                            toggleActions: 'play none none reverse'
                        },
                        y: 60,
                        opacity: 0,
                        duration: 0.4,
                        delay: index * 0.1,
                        ease: 'power3.out'
                    });
                });

                // Timeline animations
                gsap.utils.toArray('.timeline-item').forEach((item, index) => {
                    const isLeft = index % 2 === 0;
                    gsap.from(item, {
                        scrollTrigger: {
                            trigger: item,
                            start: 'top 80%'
                        },
                        x: window.innerWidth > 1024 ? (isLeft ? -100 : 100) : 50,
                        opacity: 0,
                        duration: 1,
                        ease: 'power3.out'
                    });
                });

                // Skill Progress Bars Animation
                gsap.utils.toArray('.skill-progress').forEach((progress) => {
                    const target = progress.getAttribute('data-progress');
                    gsap.to(progress, {
                        scrollTrigger: {
                            trigger: progress,
                            start: 'top 90%'
                        },
                        width: target + '%',
                        duration: 0.5,
                        ease: 'power3.out'
                    });
                });

                // Counter Animation
                gsap.utils.toArray('.counter').forEach((counter) => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    gsap.to(counter, {
                        scrollTrigger: {
                            trigger: counter,
                            start: 'top 90%'
                        },
                        innerText: target,
                        duration: 1,
                        snap: { innerText: 1 },
                        ease: 'power3.out'
                    });
                });

                // Project Filter
                const filterBtns = document.querySelectorAll('.filter-btn');
                const projectCards = document.querySelectorAll('.project-card');

                filterBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        // Update active button
                        filterBtns.forEach(b => b.classList.remove('active', 'bg-cyan-400/20'));
                        btn.classList.add('active', 'bg-cyan-400/20');
                        
                        const filter = btn.getAttribute('data-filter');
                        
                        projectCards.forEach(card => {
                            if (filter === 'all' || card.getAttribute('data-category') === filter) {
                                gsap.to(card, {
                                    scale: 0.8,
                                    opacity: 1,
                                    duration: 0.3,
                                    ease: 'power3.out',
                                    display: 'block'
                                });
                            } else {
                                gsap.to(card, {
                                    scale: 0.8,
                                    opacity: 0,
                                    duration: 0.3,
                                    ease: 'power3.out',
                                    display: 'none'
                                });
                            }
                        });
                    });
                });

                // Contact Form
                const contactForm = document.getElementById('contactForm');
                if (contactForm) {
                    contactForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        
                        // Show success message (simulated)
                        const btn = contactForm.querySelector('button');
                        const originalText = btn.innerHTML;
                        
                        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
                        btn.disabled = true;
                        
                        setTimeout(() => {
                            btn.innerHTML = '<i class="fas fa-check mr-2"></i> Message Sent!';
                            btn.classList.add('bg-green-500');
                            
                            setTimeout(() => {
                                btn.innerHTML = originalText;
                                btn.disabled = false;
                                btn.classList.remove('bg-green-500');
                                contactForm.reset();
                            }, 2000);
                        }, 1500);
                    });
                }

                // Magnetic Buttons
                document.querySelectorAll('.magnetic-btn').forEach(btn => {
                    btn.addEventListener('mousemove', (e) => {
                        const rect = btn.getBoundingClientRect();
                        const x = e.clientX - rect.left - rect.width / 2;
                        const y = e.clientY - rect.top - rect.height / 2;
                        gsap.to(btn, {
                            x: x * 0.3,
                            y: y * 0.3,
                            duration: 0.3
                        });
                    });
                    
                    btn.addEventListener('mouseleave', () => {
                        gsap.to(btn, {
                            x: 0,
                            y: 0,
                            duration: 0.3
                        });
                    });
                });

                // Smooth Scroll
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function (e) {
                        e.preventDefault();
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>