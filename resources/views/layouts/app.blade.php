<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Rutan Semarang — E-RUSARANG</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&family=Share+Tech&display=swap" rel="stylesheet">

    {{-- Tailwind CSS & FontAwesome --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Alpine JS --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Custom Tailwind Config --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'roboto': ['Roboto', 'sans-serif'],
                        'tech': ['Share Tech', 'sans-serif'],
                    },
                    colors: {
                        'charcoal': '#2D2B29',
                        'gold-rusarang': '#EBB843',
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Animasi Transisi Global */
        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(10px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
        
        html { 
            scroll-behavior: smooth; 
        }

        /* Styling Scrollbar (Opsional agar lebih estetik) */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #2D2B29;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #EBB843;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-white font-roboto text-slate-900 antialiased overflow-x-hidden">

    {{-- Navbar dihapus dari sini agar bisa diatur custom di welcome.blade.php --}}

    <main>
        @yield('content')
    </main>

    {{-- Memanggil Footer Parsial --}}
    @include('partials.footer')

    {{-- Scripts Stack --}}
    @stack('scripts')
    
</body>
</html>