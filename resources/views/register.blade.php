@extends('layouts.register')

@section('content')
    @csrf

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="Misal: Budi Santoso">
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Anda</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="nama@example.com">
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
        <input type="password" name="password" id="password" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="Minimal 8 karakter">
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="Ulangi kata sandi di atas">
    </div>

    <button type="submit" class="w-full bg-gray-900 hover:bg-blue-600 text-white font-semibold py-3 rounded-xl transition-colors mt-4 shadow-md">
        Daftar
    </button>
@endsection