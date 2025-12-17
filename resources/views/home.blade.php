@extends('layouts.main')

@section('content')

<section class="bg-blue-800 text-white py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 30px 30px;"></div>
    
    <div class="container mx-auto px-6 text-center relative z-10">
        <h2 class="text-lg text-yellow-400 font-semibold mb-2">Penerimaan Peserta Didik Baru</h2>
<h1 class="text-4xl md:text-5xl font-bold mb-4">SMK DIGITAL INDONESIA</h1>
<p class="text-blue-100 max-w-2xl mx-auto mb-8">
    Bergabunglah bersama kami untuk masa depan yang lebih cerah. 
    Daftar sekarang secara online, mudah, dan transparan.
</p>

<div class="mt-8">
    <a href="{{ route('ppdb.register') }}" class="bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-bold py-3 px-8 rounded-full shadow-lg transform hover:scale-105 transition text-lg">
        Daftar Sekarang <i class="fa-solid fa-arrow-right ml-2"></i>
    </a>
</div>
    </div>

    <form action="{{ route('ppdb.cari') }}" method="GET" class="max-w-xl mx-auto bg-white p-2 rounded-full flex shadow-lg mt-8 relative z-20">
    <input type="text" name="q" placeholder="Masukkan Nomor Pendaftaran (Contoh: REG-2024001)..." class="flex-1 px-6 py-2 rounded-l-full text-gray-700 focus:outline-none" required>
    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-bold px-8 py-2 rounded-full transition">
        Cari
    </button>
</form>

@if(session('error'))
    <div class="max-w-xl mx-auto mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative z-20 text-center">
        {{ session('error') }}
    </div>
@endif
    
    <div class="absolute bottom-0 w-full leading-none">
        <svg class="block w-full h-12 md:h-24" viewBox="0 0 1440 320" preserveAspectRatio="none">
            <path fill="#f9fafb" d="M0,224L1440,32L1440,320L0,320Z"></path>
        </svg>
    </div>

    <br>
</section>

<section class="py-12 bg-gray-50 -mt-20 relative z-30">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-20 h-20 bg-white shadow-md rounded-full flex items-center justify-center mx-auto mb-6 text-blue-900 text-3xl">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Zonasi</h3>
                <p class="text-gray-500 text-xs px-2 leading-relaxed">
                    Diperuntukkan bagi siswa dengan jarak terdekat
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-20 h-20 bg-white shadow-md rounded-full flex items-center justify-center mx-auto mb-6 text-blue-900 text-3xl">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Afirmasi</h3>
                <p class="text-gray-500 text-xs px-2 leading-relaxed">
                    Diperuntukkan bagi siswa yang kurang mampu
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-20 h-20 bg-white shadow-md rounded-full flex items-center justify-center mx-auto mb-6 text-blue-900 text-3xl">
                    <i class="fa-solid fa-medal"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Prestasi</h3>
                <p class="text-gray-500 text-xs px-2 leading-relaxed">
                    Diperuntukkan bagi siswa yang memiliki prestasi
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-20 h-20 bg-white shadow-md rounded-full flex items-center justify-center mx-auto mb-6 text-blue-900 text-3xl">
                    <i class="fa-solid fa-shuffle"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Mutasi</h3>
                <p class="text-gray-500 text-xs px-2 leading-relaxed">
                    Diperuntukkan bagi siswa yang berdomisili luar kota
                </p>
            </div>

        </div>
    </div>
</section>

@endsection