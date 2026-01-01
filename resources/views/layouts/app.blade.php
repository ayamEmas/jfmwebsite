<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>
    
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    {{-- CSRF Token for API requests --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @yield('head')
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
        <nav id="navbar" class="fixed top-0 left-0 right-0 bg-transparent z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div id="navbarlogo" class="flex justify-between items-center h-25 md:h-40 transition-all duration-500">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">
                            <img id="imglogo" src="{{ asset('images/jfm-logo.png') }}" alt="Logo" class="h-20 w-25 md:h-50 md:w-55 transition-all duration-500">
                        </a>
                    </div>
                    
                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="nav-link text-white hover:text-indigo-300 hover:underline underline-offset-8 px-3 py-2 rounded-md text-lg font-medium transition-colors">Laman Utama</a>
                        <a href="{{ route('aboutus') }}" class="nav-link text-white hover:text-indigo-300 hover:underline underline-offset-8 px-3 py-2 rounded-md text-lg font-medium transition-colors">Pengenalan Syarikat</a>
                        <a href="{{ route('home') }}#services" class="nav-link text-white hover:text-indigo-300 hover:underline underline-offset-8 px-3 py-2 rounded-md text-lg font-medium transition-colors">Perkhidmatan Kami</a>
                        <a href="{{ route('contactus') }}" class="nav-link text-white hover:text-indigo-300 hover:underline underline-offset-8 px-3 py-2 rounded-md text-lg font-medium transition-colors">Hubungi Kami</a>
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="md:hidden text-white focus:outline-none focus:ring-2 focus:ring-white rounded-md p-2">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                
            </div>
        </nav>

    {{-- Mobile Sidebar Overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden md:hidden transition-opacity duration-300" style="background-color: rgba(0, 0, 0, 0.3);"></div>
    
    {{-- Mobile Sidebar --}}
    <div id="mobile-sidebar" class="fixed top-0 right-0 h-full w-64 bg-white shadow-xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out md:hidden overflow-y-auto">
        <div class="flex flex-col h-full relative">
            <div class="flex justify-between items-center p-4 border-b sticky top-0 bg-white z-10">
                <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">
                    <img src="{{ asset('images/jfm-logo.png') }}" alt="Logo" class="h-8 w-auto">
                </a>
                <button id="sidebar-close-button" class="text-gray-700 hover:text-gray-900 focus:outline-none p-2">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2 relative z-10">
                <a href="{{ route('home') }}" class="mobile-nav-link block text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-4 py-3 rounded-md text-lg font-medium transition-colors relative z-20">Laman Utama</a>
                <a href="{{ route('aboutus') }}" class="mobile-nav-link block text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-4 py-3 rounded-md text-lg font-medium transition-colors relative z-20">Pengenalan Syarikat</a>
                <a href="{{ route('home') }}#services" class="mobile-nav-link block text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-4 py-3 rounded-md text-lg font-medium transition-colors relative z-20">Perkhidmatan Kami</a>
                <a href="{{ route('contactus') }}" class="mobile-nav-link block text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-4 py-3 rounded-md text-lg font-medium transition-colors relative z-20">Hubungi Kami</a>
            </nav>
        </div>
    </div>

    {{-- Main Content --}}
    <main class="pt-16">
        @yield('content')
    </main>

    {{-- Chatbot --}}
    @include('layouts.chatbot')

    {{-- Scroll Script for Navbar --}}
    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebarCloseButton = document.getElementById('sidebar-close-button');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
        
        function openSidebar() {
            if (mobileSidebar) {
                mobileSidebar.classList.remove('translate-x-full');
                mobileSidebar.style.visibility = 'visible';
            }
            if (sidebarOverlay) {
                sidebarOverlay.classList.remove('hidden');
            }
            document.body.style.overflow = 'hidden';
        }
        
        function closeSidebar() {
            if (mobileSidebar) {
                mobileSidebar.classList.add('translate-x-full');
            }
            if (sidebarOverlay) {
                sidebarOverlay.classList.add('hidden');
            }
            document.body.style.overflow = '';
        }
        
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', function() {
                openSidebar();
            });
        }
        
        if (sidebarCloseButton) {
            sidebarCloseButton.addEventListener('click', function() {
                closeSidebar();
            });
        }
        

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                closeSidebar();
            });
        }
        
        // Close sidebar when clicking on a link
        mobileNavLinks.forEach(link => {
            link.addEventListener('click', function() {
                closeSidebar();
            });
        });
        
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            const navLinks = document.querySelectorAll('.nav-link');
            const imglogo = document.getElementById('imglogo');
            const navbarlogo = document.getElementById('navbarlogo');
            const isMobile = window.innerWidth < 768;
            
            if (window.scrollY > 50) {
                if (!isMobile) {
                    if (imglogo) {
                        imglogo.classList.remove('md:h-50','md:w-55');
                        imglogo.classList.add('md:h-25','md:w-30');
                    }
                    if (navbarlogo) {
                        navbarlogo.classList.remove('md:h-40');
                        navbarlogo.classList.add('md:h-20');
                    }
                }
                navbar.classList.remove('bg-transparent');
                navbar.classList.add('bg-white', 'shadow-md');
                navLinks.forEach(link => {
                    link.classList.remove('text-white', 'hover:text-indigo-300');
                    link.classList.add('text-gray-700', 'hover:text-indigo-600');
                });
                if (mobileMenuButton) {
                    mobileMenuButton.classList.remove('text-white');
                    mobileMenuButton.classList.add('text-gray-700');
                }
            } else {
                if (!isMobile) {
                    if (imglogo) {
                        imglogo.classList.remove('md:h-25','md:w-30');
                        imglogo.classList.add('md:h-50','md:w-55');
                    }
                    if (navbarlogo) {
                        navbarlogo.classList.remove('md:h-20');
                        navbarlogo.classList.add('md:h-40');
                    }
                }
                navbar.classList.remove('bg-white', 'shadow-md');
                navbar.classList.add('bg-transparent');
                navLinks.forEach(link => {
                    link.classList.remove('text-gray-700', 'hover:text-indigo-600');
                    link.classList.add('text-white', 'hover:text-indigo-300');
                });
                // Update mobile menu button color
                if (mobileMenuButton) {
                    mobileMenuButton.classList.remove('text-gray-700');
                    mobileMenuButton.classList.add('text-white');
                }
            }
        });
        
        // Set initial state on page load
        window.addEventListener('load', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            if (window.scrollY <= 50) {
                navLinks.forEach(link => {
                    link.classList.add('text-white', 'hover:text-indigo-300');
                });
            }
        });
    </script>
</body>
</html>
