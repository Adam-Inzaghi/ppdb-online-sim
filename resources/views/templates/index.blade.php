@extends('layouts.main')

@section('content')
<div class="container mx-auto px-6 py-8">
    
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">Daftar Template Desain</h2>
        <a href="{{ route('templates.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Template
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ $message }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Nama Template</th>
                    <th class="py-3 px-6 text-left">Ukuran (cm)</th>
                    <th class="py-3 px-6 text-left">Deskripsi</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($templates as $template)
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="py-3 px-6 text-left whitespace-nowrap">
                        <div class="font-medium">{{ $template->name }}</div>
                    </td>
                    <td class="py-3 px-6 text-left">
                        {{ $template->width_cm }} x {{ $template->height_cm }} cm
                    </td>
                    <td class="py-3 px-6 text-left">
                        {{ $template->description ?? '-' }}
                    </td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('templates.edit', $template->id) }}" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <form action="{{ route('templates.destroy', $template->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus template ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-4 mr-2 transform hover:text-red-500 hover:scale-110 border-none bg-transparent cursor-pointer" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                
                @if($templates->isEmpty())
                <tr>
                    <td colspan="4" class="text-center py-4">Belum ada data template.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection