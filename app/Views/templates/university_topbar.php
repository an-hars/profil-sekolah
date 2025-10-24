<nav class="bg-white shadow-lg sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo/Brand (Menggunakan Primary Color) -->
            <a class="flex-shrink-0 text-xl font-extrabold text-primary-color tracking-wide" href="<?= base_url('/') ?>">
                TK
            </a>
            
            <!-- Tombol Mobile (Disembunyikan, Tailwind handles responsiveness) -->
            <div class="md:hidden">
                <button type="button" class="text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-accent-color rounded-md p-2">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>

            <!-- Navigasi Utama -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="<?= base_url('/') ?>" class="text-text-dark hover:text-accent-color px-3 py-2 rounded-md font-medium transition duration-150">Home</a>
                    <a href="#" class="text-text-dark hover:text-accent-color px-3 py-2 rounded-md font-medium transition duration-150">Programs</a>
                    <a href="#" class="text-text-dark hover:text-accent-color px-3 py-2 rounded-md font-medium transition duration-150">Events</a>
                    
                    <!-- Tautan Login (GABUNGAN KONFLIK) -->
                    <a href="<?= base_url('login') ?>" class="text-white auth-button px-4 py-2 rounded-lg font-semibold shadow-md hover:shadow-lg transition duration-300">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<header class="hero-section mb-5" style="background-image: url('<?= base_url('images/hero-bg.jpg') ?>');">
    <h1 class="display-5 text-center px-3">Education is the best key to success in life</h1>
</header>
