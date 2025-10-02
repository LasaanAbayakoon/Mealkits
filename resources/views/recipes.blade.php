@extends('layouts.app')

@section('content')
<div class="bg-green-50 min-h-screen">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-100 to-green-200 py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-green-700 mb-4">Our Recipes</h1>
            <p class="text-xl text-gray-600">Explore delicious recipes to inspire your next meal</p>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/home') }}" class="text-2xl font-bold text-green-600">MealKits</a>
            <div class="space-x-6">
                <a href="{{ url('/home') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Home</a>
                <a href="{{ url('/about') }}" class="text-lg text-gray-700 hover:text-green-600 transition">About Us</a>
                <a href="{{ url('/meals') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Meals</a>
                <a href="{{ url('/recipes') }}" class="text-lg text-green-600 font-semibold">Recipes</a>
                <a href="{{ url('/cart') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Cart</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="text-lg text-blue-600 hover:text-blue-800 transition font-semibold">Admin</a>
                @endif
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-lg text-red-600 hover:text-red-800 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Recipes Content -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        
        <!-- Random Recipes from API -->
        <section class="mb-16">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-green-600 mb-4">Random Recipe Collection</h2>
                <p class="text-lg text-gray-700">Discover amazing recipes from around the world - refreshed randomly!</p>
                <div class="mt-4">
                    <button onclick="refreshRecipes()" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition-colors duration-300 font-medium" id="refreshBtn">
                        Get New Recipes
                    </button>
                    <p class="text-sm text-gray-600 mt-2">Click to get fresh random recipes from around the world!</p>
                </div>
            </div>

            @if(count($recipes) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-4">
                    @foreach($recipes as $recipe)
                        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col">
                            <!-- Recipe Image -->
                            <div class="meal-card-container bg-gray-100 flex-shrink-0">
                                <img src="{{ $recipe['image'] }}" 
                                     alt="{{ $recipe['name'] }}" 
                                     class="meal-card-image transition-transform duration-300 hover:scale-105"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <!-- Fallback if image fails to load -->
                                <div class="meal-card-container bg-gradient-to-r from-orange-400 to-orange-600 flex items-center justify-center" style="display: none;">
                                    <div class="text-white text-center px-4">
                                        <h4 class="text-lg font-semibold">{{ $recipe['name'] }}</h4>
                                        <p class="text-xs mt-1">Image unavailable</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Recipe Content -->
                            <div class="p-5 flex-grow flex flex-col">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-lg font-semibold text-gray-800 flex-grow pr-2">{{ $recipe['name'] }}</h3>
                                    <div class="flex flex-col space-y-1">
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs text-center">{{ $recipe['category'] }}</span>
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs text-center">{{ $recipe['area'] }}</span>
                                    </div>
                                </div>
                                
                                <!-- Ingredients Preview -->
                                @if(count($recipe['ingredients']) > 0)
                                    <div class="mb-4">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Key Ingredients:</h4>
                                        <div class="text-xs text-gray-600 space-y-1">
                                            @foreach(array_slice($recipe['ingredients'], 0, 4) as $ingredient)
                                                <div class="bg-gray-50 px-2 py-1 rounded">{{ $ingredient }}</div>
                                            @endforeach
                                            @if(count($recipe['ingredients']) > 4)
                                                <div class="text-gray-500 italic">+{{ count($recipe['ingredients']) - 4 }} more ingredients</div>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <!-- Instructions Preview -->
                                <div class="mb-4 flex-grow">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Instructions:</h4>
                                    <p class="text-gray-600 text-sm leading-relaxed">
                                        {{ Str::limit($recipe['instructions'], 120) }}
                                    </p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="mt-auto">
                                    <div class="flex space-x-2">
                                        @if($recipe['youtube'])
                                            <a href="{{ $recipe['youtube'] }}" target="_blank" class="flex-1 bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 transition-colors duration-200 text-xs font-medium text-center">
                                                Watch Video
                                            </a>
                                        @endif
                                        
                                        @if($recipe['source'])
                                            <a href="{{ $recipe['source'] }}" target="_blank" class="flex-1 bg-blue-500 text-white px-3 py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200 text-xs font-medium text-center">
                                                Full Recipe
                                            </a>
                                        @endif
                                        
                                        <button class="flex-1 bg-green-500 text-white px-3 py-2 rounded-lg hover:bg-green-600 transition-colors duration-200 text-xs font-medium" onclick="toggleDetails('recipe-{{ $recipe['id'] }}')">
                                            View Details
                                        </button>
                                    </div>
                                    
                                    <!-- Hidden Details -->
                                    <div id="recipe-{{ $recipe['id'] }}" class="hidden mt-4 p-4 bg-gray-50 rounded-lg text-sm">
                                        <h5 class="font-semibold text-gray-800 mb-2">All Ingredients:</h5>
                                        <div class="grid grid-cols-1 gap-1 mb-4">
                                            @foreach($recipe['ingredients'] as $ingredient)
                                                <div class="text-gray-600">• {{ $ingredient }}</div>
                                            @endforeach
                                        </div>
                                        
                                        <h5 class="font-semibold text-gray-800 mb-2">Full Instructions:</h5>
                                        <p class="text-gray-600 leading-relaxed">{{ $recipe['instructions'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <div class="bg-white rounded-xl shadow-lg p-12 max-w-md mx-auto">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-6">No recipes available</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">Unable to load recipes at the moment. Please check your internet connection and try again.</p>
                        <button onclick="refreshRecipes()" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors duration-300 font-medium">
                            Try Again
                        </button>
                    </div>
                </div>
            @endif
        </section>

        <!-- How Recipes Work -->
        <section class="mb-16">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-green-600 mb-8 text-center">Recipe Features</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-orange-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">🌍</span>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-3">Global Cuisine</h4>
                        <p class="text-gray-600">Discover authentic recipes from different cultures and cuisines around the world.</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-orange-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">📱</span>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-3">Video Tutorials</h4>
                        <p class="text-gray-600">Many recipes include step-by-step video instructions to guide your cooking.</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-orange-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">🔄</span>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-3">Fresh Content</h4>
                        <p class="text-gray-600">Get new random recipes every time you visit or refresh the page.</p>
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

<!-- JavaScript for Toggle Functionality -->
<script>
function toggleDetails(recipeId) {
    const details = document.getElementById(recipeId);
    const button = event.target;
    
    if (details.classList.contains('hidden')) {
        details.classList.remove('hidden');
        button.textContent = 'Hide Details';
        button.classList.remove('bg-green-500', 'hover:bg-green-600');
        button.classList.add('bg-gray-500', 'hover:bg-gray-600');
    } else {
        details.classList.add('hidden');
        button.textContent = 'View Details';
        button.classList.remove('bg-gray-500', 'hover:bg-gray-600');
        button.classList.add('bg-green-500', 'hover:bg-green-600');
    }
}

function refreshRecipes() {
    const refreshBtn = document.getElementById('refreshBtn');
    const originalText = refreshBtn.textContent;
    
    // Show loading state
    refreshBtn.textContent = 'Loading...';
    refreshBtn.disabled = true;
    refreshBtn.classList.add('opacity-75');
    
    // Add refresh parameter to force new recipes
    const currentUrl = new URL(window.location);
    currentUrl.searchParams.set('refresh', 'true');
    currentUrl.searchParams.set('t', Date.now()); // Cache bust
    
    // Redirect to refresh
    window.location.href = currentUrl.toString();
}
</script>

@endsection