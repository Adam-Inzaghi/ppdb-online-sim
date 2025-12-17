<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - Kab. Bengkulu Tengah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-blue-900 text-white shadow-lg relative z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            
            <div class="flex items-center gap-3">
                <img src="https://smpn2sigi.sch.id/wp-content/uploads/2025/06/Logo-Tut-Wuri-Handayani-PNG-Warna.png" alt="Logo Pendidikan" class="h-12 w-12 drop-shadow-md filter brightness-100">
                <div>
                    <h1 class="text-lg md:text-xl font-bold leading-tight">PPDB ONLINE</h1>
                    <p class="text-xs text-blue-200">Kab. Bengkulu Tengah</p>
                </div>
            </div>

            <div class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">
                    Beranda
                </a>
                <a href="{{ route('ppdb.register') }}" class="hover:text-yellow-400 transition">
                    Daftar Baru
                </a>
                <a href="{{ route('ppdb.admin') }}" class="hover:text-yellow-400 transition">
                    Panel Admin
                </a>
            </div>

            <div>
                @auth
                    <div class="flex items-center gap-4">
                        <span class="text-sm hidden md:block">Halo, {{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-full transition text-sm">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-bold py-2 px-6 rounded-full transition text-sm">
                        Login Admin
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-blue-900 text-white py-6 mt-12">
        <div class="container mx-auto px-6 text-center">
            <p class="text-sm">&copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Bengkulu Tengah. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>