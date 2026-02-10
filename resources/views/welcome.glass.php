<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hexa Framework</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,600,700&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }

        .hexa-gradient {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        .bg-grid {
            background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px);
            background-size: 30px 30px;
        }

        @media (prefers-color-scheme: dark) {
            .bg-grid {
                background-image: radial-gradient(circle, #374151 1px, transparent 1px);
            }
        }
    </style>
</head>

<body
    class="antialiased selection:bg-indigo-500 selection:text-white bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 bg-grid">
    <div class="relative flex flex-col items-center justify-center min-h-screen p-6">

        <div class="absolute top-0 right-0 p-8 space-x-6 text-sm font-medium">
            <a href="#" class="hover:text-indigo-500 transition-colors">Documentation</a>
            <a href="#" class="hover:text-indigo-500 transition-colors">GitHub</a>
        </div>

        <main class="text-center">
            <div class="relative inline-block mb-10">
                <div
                    class="hexa-gradient h-28 w-28 rounded-[2rem] rotate-12 flex items-center justify-center shadow-2xl shadow-indigo-500/40">
                    <span class="text-white text-6xl font-black -rotate-12">H</span>
                </div>
            </div>

            <h1 class="text-6xl md:text-8xl font-black tracking-tighter mb-4">
                HEXA<span class="text-indigo-500">.</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-500 dark:text-gray-400 font-light max-w-xl mx-auto leading-relaxed">
                The minimal PHP framework for <span
                    class="italic font-medium text-gray-900 dark:text-white underline decoration-indigo-500">speed
                    seekers</span> and clean coders.
            </p>

            <div
                class="mt-12 p-1 bg-gray-900 rounded-2xl shadow-2xl overflow-hidden max-w-md mx-auto border border-white/10">
                <div class="bg-gray-800/50 p-4 flex items-center space-x-2">
                    <div class="flex space-x-1">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    </div>
                    <span class="text-xs text-gray-500 font-mono">terminal — hexa cli</span>
                </div>
                <div class="p-6 text-left font-mono text-sm">
                    <p class="text-green-400">$ php hexa start</p>
                    <p class="text-gray-400">INFO: Server running on http://localhost:8000</p>
                    <p class="text-indigo-400 mt-2">$ php hexa make:model Task -m</p>
                    <p class="text-gray-400">DONE: Model & Migration created.</p>
                </div>
            </div>
        </main>

        <footer class="mt-20 text-sm text-gray-400 font-medium">
            Built with <span class="text-red-500">♥</span> using Hexa v1.0
        </footer>
    </div>
</body>

</html>