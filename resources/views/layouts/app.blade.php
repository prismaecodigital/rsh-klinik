<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="keywords" content="{{ $seo['keywords'] }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-slate-800 font-sans antialiased relative">

    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-brand opacity-10 blur-[120px] rounded-full"></div>
        <div class="absolute top-[40%] right-[-5%] w-[400px] h-[400px] bg-brand opacity-[0.08] blur-[100px] rounded-full"></div>
    </div>

    <x-layout.nav :links="$navLinks" :cta="$navCta" :brand-name="$brandName" />

    @yield('content')

    <x-layout.footer :brand-name="$brandName" :year="$year" />

    <x-layout.mobile-action-bar :tel-url="$contact['telUrl']" :whatsapp-url="$contact['whatsappUrl']" />
</body>

</html>
