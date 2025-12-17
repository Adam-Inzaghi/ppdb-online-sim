@extends('layouts.main')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 md:mb-0">Dashboard Admin</h2>
        
        <form action="{{ route('ppdb.admin') }}" method="GET" class="flex w-full md:w-1/3">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="w-full border border-gray-300 rounded-l-lg px-4 py-2 focus:outline-none focus:border-blue-500" 
                   placeholder="Cari Nama / Sekolah / No. Daftar...">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700 transition">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-blue-900 text-white uppercase text-sm">
                    <th class="py-3 px-4 text-left">No. Daftar</th>
                    <th class="py-3 px-4 text-left">Nama Siswa</th>
                    <th class="py-3 px-4 text-left">Nilai</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
                @forelse($students as $siswa)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-3 px-4 font-bold text-blue-600">{{ $siswa->no_daftar }}</td>
                    <td class="py-3 px-4">
                        <div class="font-bold text-gray-800">{{ $siswa->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">{{ $siswa->asal_sekolah }}</div>
                    </td>
                    <td class="py-3 px-4 font-semibold">{{ $siswa->nilai_rata_rata }}</td>
                    <td class="py-3 px-4 text-center">
                        @if($siswa->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-bold border border-yellow-200">Menunggu</span>
                        @elseif($siswa->status == 'valid')
                            <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-bold border border-green-200">Valid</span>
                        @else
                            <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-bold border border-red-200">Ditolak</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-center whitespace-nowrap">
                        <a href="{{ route('ppdb.cetak', $siswa->id) }}" target="_blank" class="inline-block bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600 mr-1 shadow" title="Cetak Bukti">
                            <i class="fa-solid fa-print"></i>
                        </a>

                        @if($siswa->status == 'pending')
                            <a href="{{ route('ppdb.verifikasi', [$siswa->id, 'valid']) }}" class="inline-block bg-green-500 text-white px-3 py-1 rounded text-xs hover:bg-green-600 mr-1 shadow" onclick="return confirm('Terima siswa ini?')">
                                <i class="fa-solid fa-check"></i>
                            </a>
                            <a href="{{ route('ppdb.verifikasi', [$siswa->id, 'rejected']) }}" class="inline-block bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600 shadow" onclick="return confirm('Tolak siswa ini?')">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-400">
                        <i class="fa-regular fa-folder-open text-4xl mb-2"></i>
                        <p>Data tidak ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $students->links() }}
    </div>
</div>
@endsection