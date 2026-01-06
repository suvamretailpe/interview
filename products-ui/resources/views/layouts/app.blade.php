<!DOCTYPE html>

<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>@yield("title", "Products")</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script id="tailwind-config">
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        colors: {
                            "primary": "#6e19e6",
                            "background-light": "#f7f6f8",
                            "background-dark": "#181121",
                            "surface-light": "#ffffff",
                            "surface-dark": "#231b2e",
                        },
                        fontFamily: {
                            "display": ["Inter", "sans-serif"]
                        },
                        borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                    },
                },
            }
        </script>
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }

            /* Custom scrollbar for better aesthetic */
            ::-webkit-scrollbar {
                width: 8px;
            }

            ::-webkit-scrollbar-track {
                background: transparent;
            }

            ::-webkit-scrollbar-thumb {
                background: #d1d5db;
                border-radius: 4px;
            }

            ::-webkit-scrollbar-thumb:hover {
                background: #9ca3af;
            }
        </style>
    </head>

    <body class="bg-background-light dark:bg-background-dark text-[#130e1b] dark:text-gray-100 min-h-screen flex flex-col font-display transition-colors duration-200">
{{--        @include('partials.navbar')--}}

        <!-- Main Layout -->
        <main class="flex-1 overflow-x-hidden">
            <div class="mx-auto flex max-w-7xl flex-col p-6 lg:p-10">
                @yield("content")
            </div>
        </main>

        @include('partials.footer')

        @stack('scripts')
    </body>
</html>
