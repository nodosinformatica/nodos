<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Nodos Electrónica e Informática'; ?></title>
    <meta name="description" content="<?php echo $page_description ?? 'Nodos Electrónica e Informática - Laboratorio de electrónica y servicio técnico informático. Reparación de equipos, diagnóstico profesional y soluciones tecnológicas.'; ?>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#0f1d3d',
                        },
                        accent: {
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                        },
                        nodos: {
                            dark: '#0a0e1a',
                            darker: '#060a14',
                            card: '#111827',
                            border: '#1e293b',
                            text: '#94a3b8',
                            light: '#f1f5f9',
                        }
                    },
                    fontFamily: {
                        heading: ['Outfit', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0e1a; }
        ::-webkit-scrollbar-thumb { background: #1e40af; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #2563eb; }
        
        /* Hamburger animation */
        .hamburger-line {
            transition: all 0.3s ease;
        }
        .hamburger-active .hamburger-line:nth-child(1) {
            transform: translateY(8px) rotate(45deg);
        }
        .hamburger-active .hamburger-line:nth-child(2) {
            opacity: 0;
        }
        .hamburger-active .hamburger-line:nth-child(3) {
            transform: translateY(-8px) rotate(-45deg);
        }
        
        /* Mobile menu */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        /* Smooth scroll */
        html { scroll-behavior: smooth; }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6, #0ea5e9, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Card hover glow */
        .card-glow {
            transition: all 0.4s ease;
        }
        .card-glow:hover {
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.15);
        }
        
        /* Gradient border */
        .gradient-border-top {
            position: relative;
        }
        .gradient-border-top::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #1e40af, #3b82f6, #0ea5e9, #38bdf8, #3b82f6, #1e40af);
        }
        
        /* Pulse animation for scroll indicator */
        @keyframes scrollPulse {
            0%, 100% { transform: translateY(0); opacity: 1; }
            50% { transform: translateY(10px); opacity: 0.5; }
        }
        .scroll-indicator {
            animation: scrollPulse 2s ease-in-out infinite;
        }
        
        /* Fade in animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
    </style>
</head>
<body class="bg-nodos-dark text-white font-body">

    <!-- ==================== HEADER ==================== -->
    <header id="main-header" class="fixed top-0 left-0 w-full z-50 transition-all duration-500">
        <div class="bg-nodos-dark/80 backdrop-blur-xl border-b border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    
                    <!-- Logo -->
                    <a href="index" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary-600 to-accent-500 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-microchip text-white text-lg"></i>
                        </div>
                        <div class="font-heading">
                            <span class="text-xl font-bold text-white">NODOS</span>
                            <span class="text-xl font-bold gradient-text"> ELECTRÓNICA</span>
                            <span class="hidden sm:inline text-xs text-nodos-text block -mt-1 tracking-[0.2em] uppercase">Informática</span>
                        </div>
                    </a>
                    
                    <!-- Desktop Navigation -->
                    <nav class="hidden lg:flex items-center gap-8">
                        <a href="index" class="relative text-sm font-medium <?php echo ($current_page ?? '') === 'inicio' ? 'text-accent-400' : 'text-nodos-text'; ?> hover:text-accent-400 transition-colors duration-300 group">
                            Inicio
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-accent-400 group-hover:w-full transition-all duration-300"></span>
                        </a>
                        <a href="servicios" class="relative text-sm font-medium <?php echo ($current_page ?? '') === 'servicios' ? 'text-accent-400' : 'text-nodos-text'; ?> hover:text-accent-400 transition-colors duration-300 group">
                            Servicios
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-accent-400 group-hover:w-full transition-all duration-300"></span>
                        </a>
                        <a href="contacto" class="relative text-sm font-medium <?php echo ($current_page ?? '') === 'contacto' ? 'text-accent-400' : 'text-nodos-text'; ?> hover:text-accent-400 transition-colors duration-300 group">
                            Contacto
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-accent-400 group-hover:w-full transition-all duration-300"></span>
                        </a>
                    </nav>
                    
                    <!-- CTA Button + Hamburger -->
                    <div class="flex items-center gap-4">
                        <a href="contacto" class="hidden md:inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-primary-600 to-accent-500 text-white text-sm font-semibold rounded-lg hover:scale-105 hover:shadow-lg hover:shadow-primary-600/25 transition-all duration-300">
                            <i class="fas fa-headset text-xs"></i>
                            Solicitar Turno
                        </a>
                        
                        <!-- Hamburger Button -->
                        <button id="hamburger-btn" class="lg:hidden flex flex-col items-center justify-center w-10 h-10 gap-1.5" aria-label="Menú">
                            <span class="hamburger-line w-6 h-0.5 bg-white rounded-full"></span>
                            <span class="hamburger-line w-6 h-0.5 bg-white rounded-full"></span>
                            <span class="hamburger-line w-6 h-0.5 bg-white rounded-full"></span>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Gradient decorative line -->
            <div class="h-[2px] bg-gradient-to-r from-transparent via-primary-600 to-transparent opacity-50"></div>
        </div>
    </header>
    
    <!-- ==================== MOBILE MENU ==================== -->
    <div id="mobile-menu" class="mobile-menu fixed inset-0 z-40 lg:hidden">
        <div class="absolute inset-0 bg-nodos-darker/95 backdrop-blur-xl"></div>
        <div class="relative flex flex-col items-center justify-center h-full gap-8">
            <a href="index" class="text-3xl font-heading font-bold <?php echo ($current_page ?? '') === 'inicio' ? 'gradient-text' : 'text-white'; ?> hover:text-accent-400 transition-colors duration-300">Inicio</a>
            <a href="servicios" class="text-3xl font-heading font-bold <?php echo ($current_page ?? '') === 'servicios' ? 'gradient-text' : 'text-white'; ?> hover:text-accent-400 transition-colors duration-300">Servicios</a>
            <a href="contacto" class="text-3xl font-heading font-bold <?php echo ($current_page ?? '') === 'contacto' ? 'gradient-text' : 'text-white'; ?> hover:text-accent-400 transition-colors duration-300">Contacto</a>
            <a href="contacto" class="mt-4 inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-primary-600 to-accent-500 text-white font-semibold rounded-lg hover:scale-105 transition-all duration-300">
                <i class="fas fa-headset"></i>
                Solicitar Turno
            </a>
        </div>
    </div>
    
    <!-- Mobile Menu Script -->
    <script>
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        hamburgerBtn.addEventListener('click', () => {
            hamburgerBtn.classList.toggle('hamburger-active');
            mobileMenu.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });
        
        // Close mobile menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                hamburgerBtn.classList.remove('hamburger-active');
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
        
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('main-header');
            if (window.scrollY > 100) {
                header.classList.add('shadow-2xl');
            } else {
                header.classList.remove('shadow-2xl');
            }
        });
    </script>

    <!-- Main content wrapper -->
    <main>
