<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ruang Serumpun - Ruang Perdamaian Nusantara')</title>

    {{-- Google Fonts & Font Awesome (pertahankan link yang sudah ada di filemu) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/navbar.js'])
</head>

<body
    class="bg-[#F5F2E9] dark:bg-[#12161c] text-[#1b212a] dark:text-slate-100 antialiased transition-colors duration-300">
    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />
    <x-search-modal />

    @stack('scripts')
</body>

</html>
