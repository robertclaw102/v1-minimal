<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jeremy Nikolic')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">
    <nav class="max-w-3xl mx-auto px-6 py-8">
        <div class="flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 3L31.258 10.5V26.5L18 34L4.742 26.5V10.5L18 3Z" stroke="#1a1a1a" stroke-width="1.5" fill="none"/>
                    <text x="18" y="22" text-anchor="middle" font-family="Inter" font-size="12" font-weight="600" fill="#1a1a1a">JN</text>
                </svg>
            </a>
            <div class="flex items-center gap-8 text-sm font-medium">
                <a href="/experience" class="hover:text-gray-600 transition-colors">Experience</a>
                <a href="/now" class="hover:text-gray-600 transition-colors">Now</a>
                <a href="/articles" class="hover:text-gray-600 transition-colors">Ideas</a>
                <a href="/contact" class="hover:text-gray-600 transition-colors">Contact</a>
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6">
        @yield('content')
    </main>

    <footer class="max-w-3xl mx-auto px-6 py-16 mt-24">
        <div class="flex items-center justify-between text-sm text-gray-400">
            <svg width="24" height="24" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 3L31.258 10.5V26.5L18 34L4.742 26.5V10.5L18 3Z" stroke="currentColor" stroke-width="1.5" fill="none"/>
            </svg>
            <p>&copy; {{ date('Y') }} Jeremy Nikolic</p>
        </div>
    </footer>
</body>
</html>
