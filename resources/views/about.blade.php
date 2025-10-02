@extends('layouts.app')

@section('content')
<div class="bg-green-50 min-h-screen">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-100 to-green-200 py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-green-700 mb-4">About MealKits</h1>
            <p class="text-xl text-gray-600">Learn more about our story and mission</p>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/home') }}" class="text-2xl font-bold text-green-600">MealKits</a>
            <div class="space-x-6">
                <a href="{{ url('/home') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Home</a>
                <a href="{{ url('/about') }}" class="text-lg text-green-600 font-semibold">About Us</a>
                <a href="{{ url('/meals') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Meals</a>
                <a href="{{ url('/recipes') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Recipes</a>
                <a href="{{ url('/cart') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Cart</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="text-lg text-blue-600 hover:text-blue-800 transition font-semibold">Admin</a>
                @endif
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-lg text-red-600 hover:text-red-800 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- About Content -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        <!-- Our Story Section -->
        <section class="mb-16">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-green-600 mb-6 text-center">Our Story</h2>
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <div>
                        <p class="text-lg text-gray-700 leading-relaxed mb-4">
                            MealKits was founded with a simple mission: to make cooking at home easier, healthier, and more enjoyable for everyone. We believe that great meals bring people together and create lasting memories.
                        </p>
                        <p class="text-lg text-gray-700 leading-relaxed">
                            Our journey began when we realized that many people wanted to cook nutritious, delicious meals at home but were held back by the time and effort required for meal planning, grocery shopping, and recipe research.
                        </p>
                    </div>
                    <div class="bg-gradient-to-r from-green-100 to-green-200 rounded-lg p-8 text-center">
                        <h3 class="text-2xl font-bold text-green-700 mb-4">Founded in 2020</h3>
                        <p class="text-gray-600">Starting with just 10 recipes, we now serve thousands of happy customers across the country.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Mission Section -->
        <section class="mb-16">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-green-600 mb-6 text-center">Our Mission</h2>
                <div class="text-center max-w-3xl mx-auto">
                    <p class="text-xl text-gray-700 leading-relaxed mb-6">
                        To bring the joy of cooking to your home with fresh, pre-measured ingredients and easy-to-follow recipes that save you time while delivering restaurant-quality meals.
                    </p>
                    <div class="grid md:grid-cols-3 gap-6 mt-8">
                        <div class="text-center">
                            <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl">🥗</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Fresh Ingredients</h4>
                            <p class="text-gray-600">Sourced from trusted suppliers and delivered fresh to your door.</p>
                        </div>
                        <div class="text-center">
                            <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl">👨‍🍳</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Expert Recipes</h4>
                            <p class="text-gray-600">Created by professional chefs and tested by home cooks.</p>
                        </div>
                        <div class="text-center">
                            <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl">⏰</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Time-Saving</h4>
                            <p class="text-gray-600">Pre-measured portions and clear instructions save you time.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Values Section -->
        <section class="mb-16">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-green-600 mb-8 text-center">Our Values</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800 mb-3">Quality</h4>
                        <p class="text-gray-600">We never compromise on the quality of our ingredients or recipes.</p>
                    </div>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800 mb-3">Sustainability</h4>
                        <p class="text-gray-600">Committed to environmentally responsible sourcing and packaging.</p>
                    </div>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800 mb-3">Innovation</h4>
                        <p class="text-gray-600">Constantly improving our service and expanding our recipe collection.</p>
                    </div>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800 mb-3">Community</h4>
                        <p class="text-gray-600">Building a community of home cooks who love great food.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Back to Home Button -->
        <div class="text-center">
            <a href="{{ url('/home') }}" class="bg-white text-black border-2 border-green-600 py-3 px-8 rounded-lg hover:bg-green-50 transition text-lg font-semibold">
                Back to Home
            </a>
        </div>
    </div>
</div>

<!-- Logout Form (Hidden) -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

@endsection