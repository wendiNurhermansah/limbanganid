@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <h2 class="text-2xl font-bold mb-6 text-center">Reset Password</h2>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="block text-gray-text font-bold mb-2">Email</label>
            <input type="email" name="email" value="{{ $request->email }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-primary-blue" required>
        </div>

        <div>
            <label class="block text-gray-text font-bold mb-2">Password Baru</label>
            <input type="password" name="password" 
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-primary-blue" required>
        </div>

        <div>
            <label class="block text-gray-text font-bold mb-2">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" 
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-primary-blue" required>
        </div>

        <button type="submit" class="w-full btn-primary text-center">
            Reset Password
        </button>
    </form>
@endsection
