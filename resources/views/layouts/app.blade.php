<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BeachTodo App')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- ================= HAWAII THEME CONFIG ================= -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        mono: ['Space Mono', 'monospace'],
                        sans: ['Inter', 'ui-sans-serif'],
                    },
                    colors: {
                        'mt-bg-top': '#4fd1c5',      /* tropical ocean blue */
                        'mt-bg-bottom': '#fcd34d',   /* sandy sunset yellow */
                        'mt-surface': '#ffffffcc',    /* glassy surface */
                        'mt-border': '#fde68a',       /* sand border */
                        'mt-text': '#1e3a8a',         /* deep ocean/navy */
                        'mt-muted': '#64748b',        /* seafoam grey */
                        'mt-accent': '#f97316',       /* tropical orange */
                        'mt-accent-dark': '#ea580c',
                        'mt-green': '#10b981',        /* tropical aqua */
                        'mt-red': '#ef4444',          /* coral red */
                    }
                }
            }
        }
    </script>

    <!-- ================= HAWAII THEME CSS ================= -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(
                180deg,
                #4fd1c5,
                #fcd34d
            );
            background-attachment: fixed;
        }

        /* Glassy Navbar */
        .glass {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.35);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        /* Link underline animation */
        .hover-underline {
            position: relative;
        }
        .hover-underline::after {
            content: "";
            position: absolute;
            width: 0;
            height: 2px;
            left: 0;
            bottom: -3px;
            background: currentColor;
            transition: 0.25s;
        }
        .hover-underline:hover::after {
            width: 100%;
        }

        /* Smooth fade alert */
        .alert {
            animation: fadeSlide 0.4s ease-out;
        }
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="text-mt-text">

    <!-- ================= NAVBAR ================= -->
    <nav class="glass fixed top-0 left-0 w-full z-20">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">

            <!-- Logo -->
            <a href="{{ route('todo.index') }}"
               class="font-mono text-xl hover-underline font-semibold flex items-center gap-2 text-mt-text">
                <i class="fa-solid fa-umbrella-beach text-mt-accent"></i>
                BeachTodo
            </a>

            <!-- New List Button -->
            <a href="{{ route('lists.create') }}"
               class="bg-mt-accent text-white px-6 py-2.5 rounded-full font-medium hover:bg-mt-accent-dark transition-all shadow-sm hover:shadow-md flex items-center gap-1">
                <i class="fa-solid fa-plus"></i>
                List Baru
            </a>
        </div>
    </nav>

    <div class="pt-24"></div> <!-- offset navbar -->

    <!-- ================= ALERT ================= -->
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4 alert">
            <div class="bg-mt-green/20 border border-mt-green/40 text-mt-green px-6 py-4 rounded-xl">
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 mt-4 alert">
            <div class="bg-mt-red/20 border border-mt-red/40 text-mt-red px-6 py-4 rounded-xl">
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- ================= MAIN CONTENT ================= -->
    <main class="container mx-auto px-4 py-10">
        <div class="backdrop-blur-xl bg-mt-surface shadow-[0_8px_25px_-8px_rgba(0,0,0,0.15)]
                    rounded-2xl p-8 border border-mt-border">
            @yield('content')
        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="text-center text-mt-muted py-8">
        <p class="text-sm">© 2024 BeachTodo — Dibuat dengan 🌴 Laravel & Tropis</p>
    </footer>

</body>
</html>
