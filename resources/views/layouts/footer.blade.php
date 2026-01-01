<footer class="bg-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Company Info --}}
            <div class="">
                {{-- tktahu letak ke tk logo ni --> <img id="imgfooterlogo" src="{{ asset('images/jfm-logo.png') }}" alt="Logo" class="h-10 w-12 transition-all duration-500">--}}
                
                <h3 class="text-xl font-bold mb-4">JFM Corporation</h3>
                <p class="text-gray-400 text-sm">
                    Syarikat pembinaan dan pembangunan yang mengkhusus dalam projek perumahan, komersial dan infrastruktur di Malaysia.
                </p>
            </div>

            {{-- Quick Links --}}
            <div class="md:flex md:flex-col md:items-center">
                <h3 class="text-lg font-semibold mb-4 pr-4">Pautan Cepat</h3>
                <ul class="space-y-2 text-left">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Laman Utama</a></li>
                    <li><a href="{{ route('aboutus') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Pengenalan Syarikat</a></li>
                    <li><a href="{{ route('contactus') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Hubungi Kami</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="text-lg font-semibold mb-4">Hubungi Kami</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>Email: info@jfmcorporation.com.my</li>
                    <li>Phone: +60 19-393 7156</li>
                    <li>Address: 15-02, Jalan Resam 13, Taman Bukit Tiram. 81800 Ulu Tiram, Johor</li>
                </ul>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="mt-8 pt-8 border-t border-gray-700 text-center text-sm text-gray-400">
            <p>Copyright &copy; {{ date('Y') }} JFM Corporation. </p>
        </div>
    </div>
</footer>
