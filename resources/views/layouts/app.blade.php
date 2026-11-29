<!DOCTYPE html>
<html class="scroll-smooth" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta content="web_standard" name="shell-type" />
    <meta name="description" content="@yield('meta_description', 'Rahmat Tailor - Elegance Tailoring.')" />
    <title>@yield('title', 'Rahmat Tailor')</title>

    <!-- Favicon & App Icon Rahmat Tailor -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo_rahmat_tailor.png') }}?v=2" />
    <link rel="apple-touch-icon" href="{{ asset('images/logo_rahmat_tailor.png') }}?v=2" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <!-- Tailwind Config & Vite Assets (Modular CSS & JS) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="{{ asset('js/tailwind-config.js') }}"></script>
    @vite(['resources/css/style.css', 'resources/js/main.js'])

    @stack('styles')
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface antialiased selection:bg-primary/20 selection:text-charcoal min-h-screen flex flex-col">
    <!-- Navbar Component -->
    @include('layouts.navbar')

    <!-- Main Content Slot -->
    <main class="flex-grow @yield('main_class', 'pt-20 bg-surface')">
        @yield('content')
    </main>

    <!-- Footer Component -->
    @include('layouts.footer')

    <!-- Modal Nota Pelanggan -->
    @auth
        @if(!auth()->user()->isAdmin())
        <div id="modal-nota-pelanggan"
             class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm hidden"
             role="dialog" aria-modal="true" aria-labelledby="nota-title">
            <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-xl shadow-2xl">
                <!-- Header modal -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 no-print">
                    <h2 id="nota-title" class="font-semibold text-gray-900 text-base tracking-wide">Nota Pesanan</h2>
                    <div class="flex items-center gap-2">
                        <button id="nota-print" type="button"
                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#c59b27] text-white rounded-lg text-xs font-bold hover:bg-[#b08a22] transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">print</span>
                            Cetak
                        </button>
                        <button id="nota-close" type="button"
                                class="p-1.5 rounded hover:bg-gray-100 text-gray-500 transition-colors cursor-pointer"
                                aria-label="Tutup nota">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                        </button>
                    </div>
                </div>

                <!-- Isi invoice -->
                <div id="customer-printable-invoice" class="p-6 text-gray-900">
                    <div class="text-center mb-5">
                        <h3 class="text-xl font-bold font-serif">Rahmat Tailor</h3>
                        <p class="text-xs text-gray-500">Bespoke Atelier — Jl. Anila 2 No.9A/47, Malang</p>
                        <p class="text-xs text-gray-500">WhatsApp: +62 896-9475-6666</p>
                    </div>
                    <hr class="border-gray-300 mb-4" />
                    <div id="nota-isi" class="text-sm text-gray-900 space-y-4">
                        <p class="text-gray-500 text-xs">Memuat nota...</p>
                    </div>
                    <p class="text-xs text-gray-400 text-center mt-6">Terima kasih telah mempercayakan busana Anda kepada Rahmat Tailor.</p>
                </div>
            </div>
        </div>
        @endif
    @endauth

    <!-- Page Specific Script Stack -->
    @stack('scripts')
</body>

</html>

