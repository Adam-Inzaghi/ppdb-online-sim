@extends('layouts.main')

@section('content')
<div class="container mx-auto px-6 py-20">
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-lg border-t-4 border-blue-900">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Login Admin</h2>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
            </div>
            <button type="submit" class="w-full bg-blue-900 text-white font-bold py-2 rounded-lg hover:bg-blue-800 transition">
                Masuk Sistem
            </button>
        </form>
    </div>
</div>
@endsection