@extends('layouts.app')

@section('title', 'Contact Us - JFM Corporation Sdn Bhd')

@section('content')
<div class="relative w-full min-h-screen bg-black overflow-hidden -mt-16">
    <img src="{{ asset('images/home4.jpg') }}" alt="Slider" class="absolute inset-0 w-full h-full object-cover  opacity-30">
    <div class="relative z-10 flex flex-col min-h-screen">
        <div class="flex-1 flex items-center justify-center pt-10">
            <div id="contact-hero-content" class="text-center text-white px-4 max-w-4xl">
                <p class="text-4xl md:text-6xl font-bold mb-6 fade-in-up">Hubungi Kami</p>
                <p class="text-base md:text-lg text-gray-200 mb-5 fade-in-up">
                Sebarang Pertanyaan sila hubungi kami. Kami di JFM Corporation Sdn Bhd sedia menjawab pertanyaan anda.
                </p>
            </div>
        </div>
        <div class="flex items-center justify-center pb-12">
            <a href="#contact-content" class="group px-8 py-3 bg-transparent rounded-full hover:bg-white transition-colors font-medium text-lg">
                <svg width="25px" height="25px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"><path fill="#ffffff" class="group-hover:fill-black transition-colors" d="M104.704 338.752a64 64 0 0 1 90.496 0l316.8 316.8 316.8-316.8a64 64 0 0 1 90.496 90.496L557.248 791.296a64 64 0 0 1-90.496 0L104.704 429.248a64 64 0 0 1 0-90.496z"/></svg>
            </a>
        </div>
    </div>
</div>

<div id="contact-content" class="py-20 bg-gray-100 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="md:flex grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white p-6 rounded-lg md:w-1/3 w-full shadow-md fade-in-up">
                <h3 class="text-3xl font-semibold mb-4 text-gray-700 text-center">Maklumat Lokasi</h3>
                
                <p class="text-gray-600 text-lg leading-relaxed flex items-center gap-2 mb-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                        <path d="M3 5.5C3 14.0604 9.93959 21 18.5 21C18.8862 21 19.2691 20.9859 19.6483 20.9581C20.0834 20.9262 20.3009 20.9103 20.499 20.7963C20.663 20.7019 20.8185 20.5345 20.9007 20.364C21 20.1582 21 19.9181 21 19.438V16.6207C21 16.2169 21 16.015 20.9335 15.842C20.8749 15.6891 20.7795 15.553 20.6559 15.4456C20.516 15.324 20.3262 15.255 19.9468 15.117L16.74 13.9509C16.2985 13.7904 16.0777 13.7101 15.8683 13.7237C15.6836 13.7357 15.5059 13.7988 15.3549 13.9058C15.1837 14.0271 15.0629 14.2285 14.8212 14.6314L14 16C11.3501 14.7999 9.2019 12.6489 8 10L9.36863 9.17882C9.77145 8.93713 9.97286 8.81628 10.0942 8.64506C10.2012 8.49408 10.2643 8.31637 10.2763 8.1317C10.2899 7.92227 10.2096 7.70153 10.0491 7.26005L8.88299 4.05321C8.745 3.67376 8.67601 3.48403 8.55442 3.3441C8.44701 3.22049 8.31089 3.12515 8.15802 3.06645C7.98496 3 7.78308 3 7.37932 3H4.56201C4.08188 3 3.84181 3 3.63598 3.09925C3.4655 3.18146 3.29814 3.33701 3.2037 3.50103C3.08968 3.69907 3.07375 3.91662 3.04189 4.35173C3.01413 4.73086 3 5.11378 3 5.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>No. Telefon: +60 19-393 7156</span>
                </p>
                <p class="text-gray-600 text-lg leading-relaxed flex items-center gap-2 mb-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                        <path d="M4 7.00005L10.2 11.65C11.2667 12.45 12.7333 12.45 13.8 11.65L20 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <span>E-mel: <a href="mailto:info@jfmcorporation.com.my" class="text-indigo-600 hover:underline">info@jfmcorporation.com.my</a></span>
                </p>
                <p class="text-gray-600 text-lg leading-relaxed flex items-start gap-2 mt-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mt-0.5">
                        <path d="M12 21C15.5 17.4 19 14.1764 19 10.2C19 6.22355 15.866 3 12 3C8.13401 3 5 6.22355 5 10.2C5 14.1764 8.5 17.4 12 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 13C13.6569 13 15 11.6569 15 10C15 8.34315 13.6569 7 12 7C10.3431 7 9 8.34315 9 10C9 11.6569 10.3431 13 12 13Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>15, Jalan Resam 13, Taman Bukit Tiram, 81800 Ulu Tiram, Johor</span>
                </p>
                <br>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d838.4280951172974!2d103.8144175854799!3d1.6021204820578576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da6f3171d01307%3A0x1ee811361164b85e!2s15%2C%20Jalan%20Resam%2013%2C%20Taman%20Bukit%20Tiram%2C%2081800%20Ulu%20Tiram%2C%20Johor%20Darul%20Ta&#39;zim!5e0!3m2!1sen!2smy!4v1766031071605!5m2!1sen!2smy" width="350" height="350" style="border:0;" class="rounded-lg" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="bg-white p-6 rounded-lg md:w-2/3 w-full shadow-md fade-in-up">
                <h3 class="text-3xl font-semibold mb-4 text-gray-700 text-center">Borang Hubungi</h3>
                
                <form action="{{ route('contactus.store') }}" method="POST">
                    @csrf
                    <!--<iframe src="https://docs.google.com/forms/d/e/1FAIpQLSfyJJG0sVN548tkPd0dn_4uq40JRQSEnkcP0ub-I9gF-E6j8Q/viewform?embedded=true" width="640" height="3621" frameborder="0" marginheight="0" marginwidth="0">Loading…</iframe>-->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-black @error('name') border-red-500 @enderror" placeholder="Nama" required>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 text-sm font-bold mb-2">E-mel</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-black @error('email') border-red-500 @enderror" placeholder="E-mel" required>
                    </div>
                    <div class="mb-4">
                        <label for="pnumber" class="block text-gray-700 text-sm font-bold mb-2">No. Telefon</label>
                        <input type="text" id="pnumber" name="pnumber" value="{{ old('pnumber') }}" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-black @error('pnumber') border-red-500 @enderror" placeholder="No. Telefon" required>
                    </div>
                    <div class="mb-4">
                        <label for="message" class="block text-gray-700 text-sm font-bold mb-2">Mesej</label>
                        <textarea id="message" name="message" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-black @error('message') border-red-500 @enderror" placeholder="Mesej" style="height: 155px;" required>{{ old('message') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <button type="submit" class="w-full px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-black">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

<!-- Popup Modal -->
<div id="messageModal" class="fixed inset-0 z-50 hidden items-center justify-center" style="display: none; background-color: rgba(0, 0, 0, 0.5);">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <div id="modalIcon" class="flex justify-center mb-4">
                <!-- Success Icon -->
                <div id="successIcon" class="hidden">
                    <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <!-- Error Icon -->
                <div id="errorIcon" class="hidden">
                    <svg class="w-16 h-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <h3 id="modalTitle" class="text-2xl font-bold text-center mb-4"></h3>
            <p id="modalMessage" class="text-gray-700 text-center mb-6"></p>
            <div id="modalErrors" class="hidden mb-6">
                <ul id="errorList" class="list-disc list-inside text-red-700 text-sm"></ul>
            </div>
            <button id="closeModal" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-800 transition-colors duration-300">
                OK
            </button>
        </div>
    </div>
</div>

<style>
    .fade-in-up {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 1s ease-out, transform 1s ease-out;
    }
    
    .fade-in-up.animate {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<script>
    // Fade in animation for Contact Us hero section
    document.addEventListener('DOMContentLoaded', function() {
        const contactHeroContent = document.getElementById('contact-hero-content');
        const heroAnimatedElements = contactHeroContent?.querySelectorAll('.fade-in-up');
        
        if (heroAnimatedElements && heroAnimatedElements.length > 0) {
            const heroObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Add animation with staggered delay for each element
                        heroAnimatedElements.forEach((element, index) => {
                            setTimeout(() => {
                                element.classList.add('animate');
                            }, index * 200); // 200ms delay between each element
                        });
                        // Stop observing after animation triggers once
                        heroObserver.unobserve(contactHeroContent);
                    }
                });
            }, {
                threshold: 0.1, // Trigger when 10% of the section is visible
                rootMargin: '0px'
            });
            
            heroObserver.observe(contactHeroContent);
        }
        
        // Fade in animation for Contact Us content boxes
        const contactContentSection = document.querySelector('.py-20.bg-gray-100');
        const contentAnimatedElements = contactContentSection?.querySelectorAll('.fade-in-up');
        
        if (contentAnimatedElements && contentAnimatedElements.length > 0) {
            const contentObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Add animation with staggered delay for each box
                        contentAnimatedElements.forEach((element, index) => {
                            setTimeout(() => {
                                element.classList.add('animate');
                            }, index * 200); // 200ms delay between each box
                        });
                        // Stop observing after animation triggers once
                        contentObserver.unobserve(contactContentSection);
                    }
                });
            }, {
                threshold: 0.1, // Trigger when 10% of the section is visible
                rootMargin: '0px'
            });
            
            contentObserver.observe(contactContentSection);
        }

        // Popup Modal functionality
        const modal = document.getElementById('messageModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const modalErrors = document.getElementById('modalErrors');
        const errorList = document.getElementById('errorList');
        const successIcon = document.getElementById('successIcon');
        const errorIcon = document.getElementById('errorIcon');
        const closeModalBtn = document.getElementById('closeModal');

        // Check if modal elements exist
        if (modal && modalTitle && modalMessage && successIcon && errorIcon && closeModalBtn) {
            function showModal(title, message, type, errors = null) {
                modalTitle.textContent = title;
                modalMessage.textContent = message;
                
                // Reset icons
                successIcon.classList.add('hidden');
                errorIcon.classList.add('hidden');
                if (modalErrors) modalErrors.classList.add('hidden');
                
                if (type === 'success') {
                    successIcon.classList.remove('hidden');
                    modalTitle.className = 'text-2xl font-bold text-center mb-4 text-green-600';
                } else {
                    errorIcon.classList.remove('hidden');
                    modalTitle.className = 'text-2xl font-bold text-center mb-4 text-red-600';
                    
                    if (errors && errors.length > 0 && errorList && modalErrors) {
                        errorList.innerHTML = '';
                        errors.forEach(error => {
                            const li = document.createElement('li');
                            li.textContent = error;
                            errorList.appendChild(li);
                        });
                        modalErrors.classList.remove('hidden');
                    }
                }
                
                modal.style.display = 'flex';
            }

            // Close modal
            closeModalBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });

            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.style.display === 'flex') {
                    modal.style.display = 'none';
                }
            });

            /* eslint-disable */
            /* @ts-ignore */
            @if(session('success'))
                showModal('Berjaya!', {!! json_encode(session('success')) !!}, 'success');
            @endif

            @if(session('error'))
                showModal('Error!', {!! json_encode(session('error')) !!}, 'error');
            @endif

            @if($errors->any())
                var validationErrors = {!! json_encode($errors->all()) !!};
                showModal('Error Pengesahan', 'Sila betulkan error berikut:', 'error', validationErrors);
            @endif
            /* eslint-enable */
        }
    });
</script>

@endsection