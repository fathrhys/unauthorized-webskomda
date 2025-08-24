<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Telkom Sidoarjo</title>

    {{-- 1. Google Fonts (Poppins) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- 2. Tailwind CSS Play CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- 3. Konfigurasi Custom untuk Tailwind --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif']
                    },
                    colors: {
                        'brand-red': '#A41D21',
                        'brand-darkred': '#8A171A',
                        'brand-softbg': '#FDFBFC',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FDFBFC;
        }
    </style>
</head>
<body class="text-gray-800">

    {{-- Nanti kita akan buat header terpisah --}}
    {{-- @include('partials.header') --}}

    <main>
        @yield('content')
    </main>

    {{-- Nanti kita akan buat footer terpisah --}}
    {{-- @include('partials.footer') --}}

</body>
</html>