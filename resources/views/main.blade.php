@extends('layouts.app')

@section('title', 'Home - JFM Corporation Sdn Bhd')

@section('content')
<div id="realmainaa" class="relative w-full min-h-screen bg-black overflow-hidden -mt-16">
    <!-- Slide 1 -->
    <div class="slide active absolute inset-0 transition-opacity duration-1000">
        <img src="{{ asset('images/home1.jpg') }}" alt="Slide 1" class="absolute inset-0 w-full h-full md:object-fill object-cover opacity-30">
        <div class="relative z-10 flex flex-col min-h-screen">
            <div class="flex-1 flex items-center justify-center pt-10">
                <div class="text-center text-white px-4 max-w-4xl">
                    <p class="text-4xl md:text-6xl font-bold mb-6 fade-in-up" style="line-height: 1.15; padding-bottom: 0.5rem; overflow: visible;">Selamat Datang</p>
                    <p class="text-2xl md:text-2xl mb-4 font-bold text-white fade-in-up">
                        JFM Corporation Sdn Bhd
                    </p>
                    <p class="text-base md:text-lg text-gray-200 mb-5 fade-in-up">
                        Syarikat pembinaan dan pembangunan yang mengkhusus dalam projek perumahan, komersial dan infrastruktur di Malaysia.
                    </p>
                    <div class="flex items-center justify-center pb-12">
                        <a href="/about" class="group px-8 py-3 bg-transparent rounded-lg border hover:bg-white transition-colors duration-300 font-medium text-lg fade-in-up text-white hover:text-black">
                            Pengenalan Syarikat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2 -->
    <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0">
        <img src="{{ asset('images/tender1.jpg') }}" alt="Slide 2" class="absolute inset-0 w-full h-full md:object-fill object-cover opacity-30">
        <div class="relative z-10 flex flex-col min-h-screen">
            <div class="flex-1 flex items-center justify-center pt-10">
                <div class="text-center text-white px-4 max-w-4xl">
                    <p class="text-4xl md:text-6xl font-bold mb-6 fade-in-up" style="line-height: 1.15; padding-bottom: 0.5rem; overflow: visible;">Projek Berkualiti</p>
                    <p class="text-base md:text-lg text-gray-200 mb-5 fade-in-up">
                        Berpengalaman dalam menyiapkan projek-projek infrastruktur dan pembinaan yang berkualiti tinggi.
                    </p>
                    <div class="flex items-center justify-center pb-12">
                        <a href="#services" class="group px-8 py-3 bg-transparent rounded-lg border hover:bg-white transition-colors duration-300 font-medium text-lg fade-in-up text-white hover:text-black">
                            Perkhidmatan Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3 -->
    <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0">
        <img src="{{ asset('images/home7.jpg') }}" alt="Slide 3" class="absolute inset-0 w-full h-full md:object-fill object-cover opacity-30">
        <div class="relative z-10 flex flex-col min-h-screen">
            <div class="flex-1 flex items-center justify-center pt-10">
                <div class="text-center text-white px-4 max-w-4xl">
                    <p class="text-4xl md:text-6xl font-bold mb-6 fade-in-up" style="line-height: 1.15; padding-bottom: 0.5rem; overflow: visible;">Follow kami di Facebook</p>
                    <p class="text-base md:text-lg text-gray-200 mb-5 fade-in-up">
                        Follow kami di Facebook untuk mendapatkan update terkini tentang projek dan perkhidmatan kami.
                    </p>
                    <div class="flex items-center justify-center pb-12">
                        <a href="https://www.facebook.com/profile.php?id=61580917336618#" target="_blank" class="group flex items-center px-8 py-3 bg-transparent rounded-lg border hover:bg-white transition-colors duration-300 font-medium text-lg fade-in-up text-white hover:text-black">
                            <svg width="25px" height="25px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="group-hover:fill-black transition-colors">
                                <path fill="#ffffff" class="group-hover:fill-blue-600 transition-colors" d="M12 2.03998C6.5 2.03998 2 6.52998 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.84998C10.44 7.33998 11.93 5.95998 14.22 5.95998C15.31 5.95998 16.45 6.14998 16.45 6.14998V8.61998H15.19C13.95 8.61998 13.56 9.38998 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96C15.9164 21.5878 18.0622 20.3855 19.6099 18.57C21.1576 16.7546 22.0054 14.4456 22 12.06C22 6.52998 17.5 2.03998 12 2.03998Z"/>
                            </svg>
                            <span class="ml-2">Halaman Facebook</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide Indicators -->
    <div class="absolute bottom-24 left-1/2 transform -translate-x-1/2 z-20 flex space-x-3 mb-5">
        <button class="indicator active w-3 h-3 rounded-full bg-white/50 transition-all duration-300" data-slide="0"></button>
        <button class="indicator w-3 h-3 rounded-full bg-white/50 transition-all duration-300" data-slide="1"></button>
        <button class="indicator w-3 h-3 rounded-full bg-white/50 transition-all duration-300" data-slide="2"></button>
    </div>
</div>

<div class="absolute bottom-12 left-1/2 transform -translate-x-1/2 z-20 flex items-center justify-center">
        <a href="#services" class="group px-8 py-3 bg-transparent rounded-full hover:bg-white transition-colors font-medium text-lg">
            <svg width="25px" height="25px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" class="group-hover:fill-black transition-colors" d="M104.704 338.752a64 64 0 0 1 90.496 0l316.8 316.8 316.8-316.8a64 64 0 0 1 90.496 90.496L557.248 791.296a64 64 0 0 1-90.496 0L104.704 429.248a64 64 0 0 1 0-90.496z"/>
            </svg>
        </a>
</div>

<div id="services" class="py-20 bg-gray-50 scroll-mt-20 relative overflow-hidden">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-800 fade-in-up">Perkhidmatan Kami</h2>
        
        <div class="flex flex-col md:flex-row gap-6 mb-6">
            <div class="group relative bg-black border-2 border-gray-200 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow fade-in-up flex-1 min-h-[280px] flex flex-col overflow-hidden">
                <img src="{{ asset('images/service1.jpg') }}" alt="Service 1 Background" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-105 overflow-hidden transition-opacity transition-transform duration-300" style="transform: translate3d(0, 0, 0);">
                <div class="relative z-10 flex flex-col items-center justify-center h-full">
                    <h3 class="text-2xl font-semibold mb-4 text-white group-hover:translate-y-[-10px] transition-transform duration-300">Kejuteraan Awam</h3>
                    <p class="text-white leading-relaxed slide-up-hover text-center">
                        Menyediakan perkhidmatan kejuruteraan awam yang komprehensif termasuk pembinaan jalan raya, jambatan, sistem saliran, dan infrastruktur awam yang lain dengan piawaian kualiti tertinggi.
                    </p>
                </div>
            </div>
            <div class="group relative bg-black border-2 border-gray-200 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow fade-in-up flex-1 min-h-[280px] flex flex-col overflow-hidden">
                <img src="{{ asset('images/service2.jpg') }}" alt="Service 2 Background" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-105 overflow-hidden transition-opacity transition-transform duration-300" style="transform: translate3d(0, 0, 0);">
                <div class="relative z-10 flex flex-col items-center justify-center h-full">
                    <h3 class="text-2xl font-semibold mb-4 text-white group-hover:translate-y-[-10px] transition-transform duration-300">Binaan dan Seni Taman</h3>
                    <p class="text-white leading-relaxed slide-up-hover text-center">
                        Pakar dalam pembinaan dan reka bentuk landskap yang indah, termasuk penanaman pokok, sistem pengairan, dan penciptaan ruang hijau yang menarik untuk projek perumahan dan komersial.
                    </p>
                </div>
            </div>
            <div class="group relative bg-black border-2 border-gray-200 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow fade-in-up flex-1 min-h-[280px] flex flex-col overflow-hidden">
                <img src="{{ asset('images/service3.jpg') }}" alt="Service 3 Background" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-105 overflow-hidden transition-opacity transition-transform duration-300" style="transform: translate3d(0, 0, 0);">
                <div class="relative z-10 flex flex-col items-center justify-center h-full">
                    <h3 class="text-2xl font-semibold mb-4 text-white group-hover:translate-y-[-10px] transition-transform duration-300">Pembekalan Bahan Binaan</h3>
                    <p class="text-white leading-relaxed slide-up-hover text-center">
                        Menyediakan pelbagai bahan binaan berkualiti yang diperlukan untuk projek pembinaan dengan harga yang berpatutan.
                    </p>
                </div>
            </div>
        </div>
        <div class="flex flex-col md:flex-row gap-6">
            <div class="group relative bg-black border-2 border-gray-200 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow fade-in-up md:flex-[1.5] min-h-[280px] flex flex-col overflow-hidden">
                <img src="{{ asset('images/service4.jpg') }}" alt="Service 4 Background" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-105 overflow-hidden transition-opacity transition-transform duration-300" style="transform: translate3d(0, 0, 0);">
                <div class="relative z-10 flex flex-col items-center justify-center h-full">
                    <h3 class="text-2xl font-semibold mb-4 text-white group-hover:translate-y-[-10px] transition-transform duration-300">Pembersihan Kawasan</h3>
                    <p class="text-white leading-relaxed slide-up-hover text-center">
                        Menawarkan perkhidmatan pembersihan kawasan yang profesional untuk tapak pembinaan, kawasan perumahan, dan projek komersial dengan peralatan moden dan kakitangan terlatih.
                    </p>
                </div>
            </div>
            <div class="group relative bg-black border-2 border-gray-200 p-8 rounded-lg shadow-lg hover:shadow-xl transition-shadow fade-in-up md:flex-[1.5] min-h-[280px] flex flex-col overflow-hidden">
                <img src="{{ asset('images/service5.jpg') }}" alt="Service 5 Background" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-105 overflow-hidden transition-opacity transition-transform duration-300" style="transform: translate3d(0, 0, 0);">
                <div class="relative z-10 flex flex-col items-center justify-center h-full">
                    <h3 class="text-2xl font-semibold mb-4 text-white group-hover:translate-y-[-10px] transition-transform duration-300">Sistem Pengaliran dan Saliran</h3>
                    <p class="text-white leading-relaxed slide-up-hover text-center">
                        Pakar dalam reka bentuk, pembinaan, dan penyelenggaraan sistem pengaliran air dan saliran yang cekap untuk mengelakkan banjir dan memastikan pengurusan air yang berkesan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="whychooseus" class="py-20 bg-white scroll-mt-20 relative overflow-hidden">
    <img src="{{ asset('images/bg1.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover opacity-20">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-6 text-gray-800 fade-in-up">Kenapa Pilih Kami?</h2>
        <p class="text-center text-gray-600 mb-12 max-w-3xl mx-auto fade-in-up">
            JFM Corporation Sdn Bhd telah merangka beberapa dasar bagi memastikan segala aktiviti perniagaan yang telah dijalankan dapat diterima dengan baik.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 fade-in-up border-l-4 border-blue-600">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Pengawalan Perkhidmatan yang Baik</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Kami memastikan setiap perkhidmatan yang disediakan dikawal dengan teliti untuk memenuhi piawaian kualiti tertinggi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 fade-in-up border-l-4 border-blue-600">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Pengutamaan Kualiti Kerja</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Kami mengutamakan kualiti kerja yang dilakukan bagi memuaskan pihak pelanggan dalam setiap projek yang dijalankan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 fade-in-up border-l-4 border-blue-600">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Menitik Beratkan Kehendak Pelanggan</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Keperluan dan kehendak pelanggan adalah keutamaan kami dalam setiap perkhidmatan yang diberikan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 fade-in-up border-l-4 border-blue-600">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Tenaga Kerja yang Mahir</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Kami menyediakan keperluan tenaga kerja yang mahir, berkelayakan, dan bermotivasi tinggi untuk memberikan perkhidmatan profesional.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 p-8 rounded-lg border border-blue-200 fade-in-up">
            <p class="text-center text-gray-700 leading-relaxed text-lg">
                Untuk menuju kecemerlangan dan misi syarikat, kakitangan berkelayakan, bermotivasi tinggi, dan memberi perkhidmatan profesional kepada pihak pelanggan amatlah diutamakan.
            </p>
        </div>
    </div>
</div>

<div class="relative scroll-mt-20 overflow-hidden contact-section" style="min-height: var(--contact-section-height, 600px); padding-top: var(--contact-section-padding-top, 5rem); padding-bottom: var(--contact-section-padding-bottom, 5rem);">
    <div class="absolute inset-0 bg-black">
        <div class="opacity-50">
            <img src="{{ asset('images/tender1.jpg') }}" alt="Pengenalan" class="absolute inset-0 w-full h-full object-cover">
        </div>
    </div>

    <div class="relative z-10" style="margin-top: var(--contact-section-content-margin-top, 0);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="block bg-white rounded-lg shadow-lg overflow-hidden" style="min-height: var(--contact-section-panel-height, auto);">
                <div class="md:flex">
                    <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                        <h2 class="text-4xl font-bold text-left mb-6 text-gray-900">Hubungi Kami</h2>
                        <p class="text-gray-800 text-lg leading-relaxed w-full pb-5 text-justify">
                            Sebarang Pertanyaan sila hubungi kami. Kami di JFM Corporation Sdn Bhd sedia menjawab pertanyaan anda.
                        </p>
                        <a href="{{ route('contactus') }}" class="mt-4 flex items-center w-40 h-13 justify-center rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-800 transition-colors duration-300">
                            <span>Hubungi Kami</span>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    <div class="md:w-1/2 h-64 md:h-auto relative overflow-hidden">
                        <img src="{{ asset('images/home4.jpg') }}" alt="Contact Us" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

<style>
    .slide {
        pointer-events: none;
    }
    
    .slide.active {
        opacity: 1 !important;
        pointer-events: auto;
    }
    
    /* Improve touch experience on mobile */
    @media (max-width: 768px) {
        #realmainaa {
            touch-action: pan-y;
            user-select: none;
            -webkit-user-select: none;
            -webkit-touch-callout: none;
        }
        
        #realmainaa:active {
            cursor: grabbing;
        }
    }
    
    .indicator.active {
        background-color: white;
        transform: scale(1.2);
    }
    
    .fade-in-right {
        opacity: 0;
        transform: translateX(-50px);
        transition: opacity 1s ease-out, transform 1s ease-out;
    }
    
    .fade-in-right.animate {
        opacity: 1;
        transform: translateX(0);
    }
    
    .fade-in-up {
        opacity: 0;
        transform: translate3d(0, 50px, 0);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        contain: layout style paint;
    }
    
    .fade-in-up.animating {
        will-change: transform, opacity;
    }
    
    .fade-in-up.animate {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        will-change: auto;
    }
    
    /* Show text immediately in active slides */
    .slide.active .fade-in-up {
        opacity: 1;
        transform: translateY(0);
    }
    
    .slide-up-hover {
        max-height: 0;
        transform: translate3d(0, 16px, 0);
        transition: max-height 0.3s ease-out, transform 0.3s ease-out;
        overflow: hidden;
    }
    
    .group:hover .slide-up-hover {
        max-height: 200px;
        transform: translate3d(0, 0, 0);
    }
    
    /* Optimize image hover performance */
    .group img {
        will-change: auto;
    }
    
    .group:hover img {
        will-change: transform, opacity;
    }
    
    /* Disable animations on mobile */
    @media (max-width: 768px) {
        .fade-in-up {
            opacity: 1 !important;
            transform: translateY(0) !important;
            transition: none !important;
        }
        
        .slide-up-hover {
            max-height: none !important;
            transform: translateY(0) !important;
            transition: none !important;
            overflow: visible !important;
        }
        
        .group:hover .slide-up-hover {
            max-height: none !important;
            transform: translateY(0) !important;
        }
        
        .group:hover h3 {
            transform: translateY(0) !important;
        }
    }
</style>

<script>
    // Slideshow functionality
    document.addEventListener('DOMContentLoaded', function() {
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const indicators = document.querySelectorAll('.indicator');
        const totalSlides = slides.length;
        let slideInterval = null;
        const SLIDE_DURATION = 7000; // 7 seconds

        function showSlide(index) {
            // Remove active class from all slides and indicators
            slides.forEach(slide => {
                slide.classList.remove('active');
                slide.style.opacity = '0';
            });
            indicators.forEach(indicator => indicator.classList.remove('active'));

            // Add active class to current slide and indicator
            slides[index].classList.add('active');
            slides[index].style.opacity = '1';
            indicators[index].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function startSlideshow() {
            // Clear any existing interval first
            stopSlideshow();
            // Start new interval
            slideInterval = setInterval(nextSlide, SLIDE_DURATION);
        }

        function stopSlideshow() {
            if (slideInterval !== null) {
                clearInterval(slideInterval);
                slideInterval = null;
            }
        }

        function goToSlide(index) {
            currentSlide = index;
            showSlide(currentSlide);
            // Restart the interval from the beginning
            startSlideshow();
        }

        // Add click event to indicators
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => goToSlide(index));
        });

        // Touch/Swipe functionality for mobile devices only
        const isMobile = window.innerWidth <= 768 || 'ontouchstart' in window;
        
        if (isMobile) {
            const slideshowContainer = document.getElementById('realmainaa');
            let touchStartX = 0;
            let touchEndX = 0;
            let isDragging = false;
            const SWIPE_THRESHOLD = 50; // Minimum distance for swipe

            function handleSwipe() {
                const swipeDistance = touchStartX - touchEndX;
                
                if (Math.abs(swipeDistance) > SWIPE_THRESHOLD) {
                    if (swipeDistance > 0) {
                        // Swipe left - go to next slide
                        nextSlide();
                        startSlideshow();
                    } else {
                        // Swipe right - go to previous slide
                        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                        showSlide(currentSlide);
                        startSlideshow();
                    }
                }
            }

            slideshowContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                isDragging = true;
                stopSlideshow(); // Pause auto-advance while dragging
            }, { passive: true });

            slideshowContainer.addEventListener('touchmove', (e) => {
                if (isDragging) {
                    touchEndX = e.changedTouches[0].screenX;
                }
            }, { passive: true });

            slideshowContainer.addEventListener('touchend', (e) => {
                if (isDragging) {
                    touchEndX = e.changedTouches[0].screenX;
                    handleSwipe();
                    isDragging = false;
                }
            }, { passive: true });
        }

        // Start the slideshow
        startSlideshow();
    });

    // Fade in animation for welcome section (skip on mobile)
    document.addEventListener('DOMContentLoaded', function() {
        const isMobile = window.innerWidth <= 768;
        
        if (!isMobile) {
            const welcomeContent = document.getElementById('welcome-content');
            const welcomeElements = welcomeContent?.querySelectorAll('.fade-in-up');
            
            if (welcomeElements && welcomeElements.length > 0) {
                const welcomeObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            welcomeElements.forEach((element, index) => {
                                requestAnimationFrame(() => {
                                    setTimeout(() => {
                                        element.classList.add('animate');
                                    }, index * 100);
                                });
                            });
                            welcomeObserver.unobserve(welcomeContent);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px'
                });
                
                welcomeObserver.observe(welcomeContent);
            }
            
            const servicesSection = document.getElementById('services');
            const servicesElements = servicesSection?.querySelectorAll('.fade-in-up');
            
            if (servicesElements && servicesElements.length > 0) {
                let hasAnimated = false;
                const servicesObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && !hasAnimated) {
                            hasAnimated = true;
                            // Batch animations using requestAnimationFrame for better performance
                            requestAnimationFrame(() => {
                                servicesElements.forEach((element, index) => {
                                    // Add animating class to enable will-change
                                    element.classList.add('animating');
                                    
                                    // Use requestAnimationFrame for each element to spread out the work
                                    requestAnimationFrame(() => {
                                        setTimeout(() => {
                                            element.classList.add('animate');
                                            // Remove animating class after animation completes
                                            setTimeout(() => {
                                                element.classList.remove('animating');
                                            }, 600);
                                        }, index * 50); // Reduced delay for faster animation
                                    });
                                });
                            });
                            servicesObserver.unobserve(servicesSection);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '50px' // Start animation slightly before element is visible
                });
                
                servicesObserver.observe(servicesSection);
            }
            
            const whyChooseUsSection = document.getElementById('whychooseus');
            const whyChooseUsElements = whyChooseUsSection?.querySelectorAll('.fade-in-up');
            
            if (whyChooseUsElements && whyChooseUsElements.length > 0) {
                let hasAnimated = false;
                const whyChooseUsObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && !hasAnimated) {
                            hasAnimated = true;
                            requestAnimationFrame(() => {
                                whyChooseUsElements.forEach((element, index) => {
                                    element.classList.add('animating');
                                    requestAnimationFrame(() => {
                                        setTimeout(() => {
                                            element.classList.add('animate');
                                            setTimeout(() => {
                                                element.classList.remove('animating');
                                            }, 600);
                                        }, index * 50);
                                    });
                                });
                            });
                            whyChooseUsObserver.unobserve(whyChooseUsSection);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '50px'
                });
                
                whyChooseUsObserver.observe(whyChooseUsSection);
            }
        } else {
            const allFadeElements = document.querySelectorAll('.fade-in-up');
            allFadeElements.forEach(element => {
                element.classList.add('animate');
            });
        }
    });
</script>
@endsection