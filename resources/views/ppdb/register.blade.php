@extends('layouts.main')

@section('content')
<div class="container mx-auto px-6 py-12">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-lg border-t-4 border-blue-900">
        
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Formulir Pendaftaran Siswa Baru</h2>
        <p class="text-gray-500 mb-8">Mohon isi data diri dengan benar dan lengkap.</p>

        <form action="{{ route('ppdb.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">NISN</label>
                    <input type="number" name="nisn" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Nilai Rata-rata Rapor</label>
                    <input type="number" step="0.01" name="nilai_rata_rata" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" placeholder="0.00" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Email</label>
                    <input type="email" name="email" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">No. WhatsApp</label>
                    <input type="text" name="no_hp" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" class="w-full border p-2 rounded focus:ring focus:ring-blue-200" required></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-900 text-white font-bold py-3 rounded-lg hover:bg-blue-800 transition">
                Kirim Pendaftaran
            </button>
        </form>
    </div>
</div>
@endsection