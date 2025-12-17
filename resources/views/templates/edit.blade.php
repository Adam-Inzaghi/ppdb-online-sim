@extends('layouts.main')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-md">
        
        <h2 class="text-2xl font-bold text-gray-700 mb-6">Edit Template</h2>

        <form action="{{ route('templates.update', $template->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Template</label>
                <input type="text" name="name" value="{{ $template->name }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
            </div>

            <div class="flex gap-4 mb-4">
                <div class="w-1/2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Lebar (cm)</label>
                    <input type="number" step="0.1" name="width_cm" value="{{ $template->width_cm }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>
                <div class="w-1/2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tinggi (cm)</label>
                    <input type="number" step="0.1" name="height_cm" value="{{ $template->height_cm }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                <textarea name="description" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" rows="3">{{ $template->description }}</textarea>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">URL Contoh Gambar</label>
                <input type="text" name="sample_image" value="{{ $template->sample_image }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('templates.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-bold">Update</button>
            </div>
        </form>

    </div>
</div>
@endsection