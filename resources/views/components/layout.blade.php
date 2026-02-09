<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SKIKS ADU' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">
    
    <nav class="bg-white/80 sticky top-0 z-50 border-b border-slate-200 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-center h-16 items-center"> <a href="/" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center shadow-lg shadow-blue-200">
                    <span class="text-white font-bold text-xl">S</span>
                </div>
                <span class="text-xl font-bold tracking-tight">SKIKS<span class="text-blue-600">ADU</span></span>
            </a>
        </div>
    </div>
</nav>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-white border-t border-slate-200 py-8 mt-20">
        <div class="text-center text-slate-400 text-sm">
            &copy; 2026 SKIKS ADU. Elevating School Facilities.
        </div>
    </footer>
</body>
</html>