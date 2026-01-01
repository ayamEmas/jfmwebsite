@extends('layouts.app')

@section('title', 'About Us - JFM Corporation Sdn Bhd')

@section('content')
<div class="relative w-full min-h-screen bg-black overflow-hidden -mt-16">
    <img src="{{ asset('images/about1.jpg') }}" alt="Slider" class="-scale-x-100 absolute inset-0 w-full h-full md:object-cover object-cover opacity-30">
    <div class="relative z-10 flex flex-col min-h-screen">
        <div class="flex-1 flex items-center justify-center pt-10">
            <div id="welcome-content" class="text-center text-white px-4 max-w-4xl">
                <p class="text-4xl md:text-6xl font-bold mb-6 fade-in-up">Pengenalan Syarikat</p>
                <p class="text-2xl md:text-2xl mb-4 font-bold text-white fade-in-up">
                    JFM Corporation Sdn Bhd
                </p>
            </div>
        </div>
        <div class="flex items-center justify-center pb-12">
            <a href="#pengenalan" class="group px-8 py-3 bg-transparent rounded-full hover:bg-white transition-colors font-medium text-lg">
                <svg width="25px" height="25px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"><path fill="#ffffff" class="group-hover:fill-black transition-colors" d="M104.704 338.752a64 64 0 0 1 90.496 0l316.8 316.8 316.8-316.8a64 64 0 0 1 90.496 90.496L557.248 791.296a64 64 0 0 1-90.496 0L104.704 429.248a64 64 0 0 1 0-90.496z"/></svg>
            </a>
        </div>
    </div>
</div>

<div id="pengenalan" class="relative py-20 bg-white scroll-mt-20 overflow-hidden">
    <img src="{{ asset('images/home2.png') }}" alt="Pengenalan" class="absolute inset-0 w-full h-full object-cover">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-left mb-12 text-gray-800 fade-in-right">Pengenalan</h2>
        
        <p class="text-gray-700 text-lg leading-relaxed md:w-155 w-full pb-5 text-justify fade-in-right">
            JFM Corporation Sdn Bhd (Sebelum ini dikenali sebagai Qul
            Corporation Sdn Bhd) telah ditubuhkan pada 4 March 2009
            dengan niat dan keazaman menyahut seruan kerajaan bagi
            mengharungi era globalisasi.
            JFM Corporation Sdn Bhd (Sebelum ini dikenali sebagai Qul
            Corporation Sdn Bhd) yang beralamat di 15, Jalan Resam 13, 
            Taman Bukit Tiram, 81800 Ulu Tiram, Johor. Asas JFM
            Corporation Sdn Bhd (Sebelum ini dikenali sebagai Qul
            Corporation Sdn Bhd) ditubuhkan berdasarkan kerja kejuruteraan
            awam, binaan dan seni taman, pembekalan bahan binaan,
            pembersihan kawasan, dan juga pada sistem penyaliran dan
            saliran.
            <br><br>
            JFM Corporation Sdn Bhd (Sebelum ini dikenali sebagai Qul
            Corporation Sdn Bhd) juga telah merangka beberapa dasar bagi
            memastikan segala aktiviti perniagaan yang telah dijalankan dapat
            diterima dengan baik.<br>
            Antaranya ialah :<br>
        </p>
        <ul class="list-disc list-outside text-gray-700 text-lg leading-relaxed md:w-155 w-full pb-5 text-justify fade-in-right pl-6 md:pl-8">
            <li class="mb-2">Pengawalan perkhidmatan yang baik.</li>
            <li class="mb-2">Pengutamaan kepada kualiti kerja yang dilakukan bagi memuaskan pihak pelanggan.</li>
            <li class="mb-2">Menitik beratkan kehendak pelanggan.</li>
            <li class="mb-2">Menyediakan keperluan tenaga kerja yang mahir.</li>
        </ul>
        <p class="text-gray-700 text-lg leading-relaxed md:w-155 w-full pb-5 text-justify fade-in-right">
            Untuk menuju kecemerlangan dan misi syarikat, kakitangan berkelayakan, bermotivasi tinggi, dan memberi perkhidmatan professional kepada pihak pelanggan amatlah diutamakan.
        </p>
    </div>
</div>

<div id="latarbelakang" class="relative py-20 bg-gray-800 scroll-mt-20 overflow-hidden">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-left mb-8 text-white fade-in-right">Latar Belakang</h2>
        
        <div class="bg-white rounded-lg shadow-lg p-8 md:p-12 fade-in-right">
            <div class="space-y-6">
                <p class="text-gray-700 text-lg leading-relaxed w-full text-justify">
                    JFM Corporation Sdn Bhd (Sebelum ini dikenali sebagai Qul Corporation Sdn Bhd) dimiliki dan ditadbir sepenuhnya oleh bumiputera yang didaftarkan di Suruhanjaya Syarikat Malaysia (SSM). Syarikat ini juga telah mendapat pengiktirafan dari Lembaga Pembangunan Industri Pembinaan Malaysia (CIDB) serta Kementerian Kewangan Malaysia (KKM).
                </p>
                
                <p class="text-gray-700 text-lg leading-relaxed w-full text-justify">
                    Pada 04hb Mac 2009, syarikat ini adalah sebuah syarikat berhad menurut syer dan bahawa syarikat ini dimiliki 66% oleh Puan Zainon Binti Hurep @ Surip manakala 34% oleh Encik Abdullah Mansor Bin Haji Mohd Arshad.
                    Selain itu, Syarikat JFM Corporation Sdn Bhd (Sebelum ini dikenali sebagai Qul Corporation Sdn Bhd) juga mempunyai anak syarikat lain iaitu Darul Kasih Enterprise, Tuahrich Enterprise, Syahan Enterprise, Cekal Kifli Enterprise, Selatan Bina, Qul Trading & Transportation Resources yang bersama-sama menjalankan perniagaan dalam bidang pembinaan.
                </p>
                
                <p class="text-gray-700 text-lg leading-relaxed w-full text-justify">
                    Bagi memantapkan lagi produktiviti syarikat, beberapa orang pekerja yang mempunyai kemahiran berbeza dalam bidang masing-masing telah dilantik untuk memantapkan lagi pentadbiran dan pengurusan pihak syarikat.
                </p>
            </div>
        </div>
    </div>
</div>

<div id="visi-misi" class="w-screen relative left-1/2 right-1/2 -ml-[51vw] -mr-[50vw] bg-gray-50 md:py-16 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <!-- Image/Box on the left -->
            <div class="order-1 md:order-1 fade-in-up">
                <img src="{{ asset('images/about2.jpg') }}" alt="About Us" class="w-full h-96 rounded-lg object-cover">
            </div>

            <!-- Vision & Mission on the right -->
            <div class="order-2 md:order-2 space-y-8">
                <!-- Vision -->
                <div class="fade-in-up">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Visi</h2>
                    </div>
                    <p class="text-gray-700 leading-relaxed ml-13 text-justify">
                        Menjadikan JFM CORPORATION sebagai peneraju utama dalam sektor pembinaan sekaligus mencipta nama di peringkat global.
                        Dipercayai dalam industri dalam menyampaikan komitmen dengan kecemerlangan dan bernilai dan
                        Merealisasikan dan menjadi peneraju utama serta yang terbaik dalam memenuhi permintaan yang tinggi di pelbagai sektor bagi menyokong pertumbuhan ekonomi negara.
                    </p>
                </div>

                <!-- Mission -->
                <div class="fade-in-up">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Misi</h2>
                    </div>
                    <p class="text-gray-700 leading-relaxed ml-13 text-justify">
                        Mendukung kedudukan sebagai sebuah perniagaan yang menerajui dan mengawal pasaran, kompetitif, bermotivasi dan berintegrasi.
                        Menyediakan dan mengekalkan standard yang tinggi dan prestasi unggul di semua projek yang dijalankan.
                        Menyediakan bahan dan produk pembinaan yang memenuhi kualiti dan spesifikasi dalam industri pembinaan.
                        Menjalankan kerjasama yang saling mengutungkan dan melaksanakan kerja menepati masa tempoh masa.
                    </p>
                </div>
            </div>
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
                        <a href="{{ route('contactus') }}" class="mt-4 flex items-center w-40 h-13 justify-center rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-800">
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
    /* Contact section height adjustment - modify these values to change the section height */
    .contact-section {
        --contact-section-height: 600px; /* Total height of the section (default: 600px) */
        --contact-section-padding-top: 5rem; /* Top padding of the section (default: 5rem / 80px) */
        --contact-section-padding-bottom: 5rem; /* Bottom padding of the section (default: 5rem / 80px) */
        --contact-section-content-margin-top: 0; /* Top margin for content panel (default: 0) */
        --contact-section-panel-height: auto; /* Height of the content panel (default: auto) */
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
        transform: translateY(50px);
        transition: opacity 1s ease-out, transform 1s ease-out;
    }
    
    .fade-in-up.animate {
        opacity: 1;
        transform: translateY(0);
    }
    
    /* Disable animations on mobile */
    @media (max-width: 768px) {
        .fade-in-right,
        .fade-in-up {
            opacity: 1 !important;
            transform: translate(0) !important;
            transition: none !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isMobile = window.innerWidth <= 768;
        
        if (!isMobile) {
            // Fade in animation for welcome section
            const welcomeContent = document.getElementById('welcome-content');
            const welcomeElements = welcomeContent?.querySelectorAll('.fade-in-up');
            
            if (welcomeElements && welcomeElements.length > 0) {
                const welcomeObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            welcomeElements.forEach((element, index) => {
                                setTimeout(() => {
                                    element.classList.add('animate');
                                }, index * 200);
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
            
            // Fade in animation for paragraphs in pengenalan section
            const pengenalanSection = document.getElementById('pengenalan');
            const animatedElements = pengenalanSection?.querySelectorAll('.fade-in-right');
            
            if (animatedElements && animatedElements.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animatedElements.forEach((element, index) => {
                                setTimeout(() => {
                                    element.classList.add('animate');
                                }, index * 200);
                            });
                            observer.unobserve(pengenalanSection);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px'
                });
                
                observer.observe(pengenalanSection);
            }
            
            // Fade in animation for Latar Belakang section
            const latarBelakangSection = document.getElementById('latarbelakang');
            const latarBelakangElements = latarBelakangSection?.querySelectorAll('.fade-in-right');
            
            if (latarBelakangElements && latarBelakangElements.length > 0) {
                const latarBelakangObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            latarBelakangElements.forEach((element, index) => {
                                setTimeout(() => {
                                    element.classList.add('animate');
                                }, index * 200);
                            });
                            latarBelakangObserver.unobserve(latarBelakangSection);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px'
                });
                
                latarBelakangObserver.observe(latarBelakangSection);
            }
            
            // Fade in animation for Visi and Misi section
            const visiMisiSection = document.getElementById('visi-misi');
            const visiMisiElements = visiMisiSection?.querySelectorAll('.fade-in-right, .fade-in-up');
            
            if (visiMisiElements && visiMisiElements.length > 0) {
                const visiMisiObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            visiMisiElements.forEach((element, index) => {
                                setTimeout(() => {
                                    element.classList.add('animate');
                                }, index * 200);
                            });
                            visiMisiObserver.unobserve(visiMisiSection);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px'
                });
                
                visiMisiObserver.observe(visiMisiSection);
            }
        } else {
            // On mobile, make all animated elements visible immediately
            const allAnimatedElements = document.querySelectorAll('.fade-in-right, .fade-in-up');
            allAnimatedElements.forEach(element => {
                element.classList.add('animate');
            });
        }
    });
</script>
@endsection