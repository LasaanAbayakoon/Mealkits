@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
    <div class="w-full max-w-sm">
        <div class="bg-white rounded-xl shadow-xl p-6">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-green-600 mb-1">🍽️ MealKits</h1>
                <h2 class="text-lg text-gray-700">Join MealKits</h2>
                <p class="text-gray-500 text-sm mt-1">Create your account and start cooking</p>
            </div>
            
            <form method="POST" action="{{ route('register') }}" class="space-y-3">
                @csrf
                <div>
                    <input type="text" name="name" placeholder="👤 Full Name" required autofocus 
                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                           value="{{ old('name') }}">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <input type="email" name="email" placeholder="📧 Email" required 
                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                           value="{{ old('email') }}">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <input type="password" name="password" placeholder="🔒 Password" required 
                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <input type="password" name="password_confirmation" placeholder="🔐 Confirm Password" required 
                           class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                </div>
                
                <button type="submit" 
                        class="w-full bg-green-600 text-white py-2.5 px-4 rounded-lg hover:bg-green-700 transition duration-200 font-medium text-sm">
                    🚀 Create Account
                </button>
            </form>
            
            <div class="text-center mt-4">
                <p class="text-gray-600 text-sm">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-green-600 hover:text-green-800 font-medium">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
