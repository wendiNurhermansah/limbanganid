@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <h2 class="text-2xl font-bold mb-6 text-center">Lupa Password</h2>

    @if(session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <p class="text-gray-text mb-4">Masukkan email Anda untuk menerima tautan reset password</p>

        <div>
            <label class="block text-gray-text font-bold mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-primary-blue" required>
        </div>

        <button type="submit" class="w-full btn-primary text-center">
            Kirim Tautan Reset
        </button>
    </form>

    <p class="text-center text-gray-text mt-6">
        <a href="{{ route('login') }}" class="text-primary-blue hover:text-dark-blue font-bold">Kembali ke Login</a>
    </p>
@endsection
