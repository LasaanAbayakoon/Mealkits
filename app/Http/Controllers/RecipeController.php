<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        // Check if user wants fresh recipes
        $forceRefresh = $request->get('refresh') === 'true';
        
        if ($forceRefresh) {
            Cache::forget('random_recipes');
        }
        
        try {
            // Cache the API results for 30 minutes, but allow manual refresh
            $recipes = Cache::remember('random_recipes', 1800, function () {
                return $this->fetchRandomRecipes();
            });

            return view('recipes', compact('recipes'));
            
        } catch (\Exception $e) {
            // Fallback recipes if API fails
            $fallbackRecipes = $this->getFallbackRecipes();
            return view('recipes', ['recipes' => $fallbackRecipes]);
        }
    }

    private function fetchRandomRecipes()
    {
        $recipes = [];
        
        // Get recipes from TheMealDB API (primary)
        for ($i = 0; $i < 4; $i++) {
            $recipe = $this->fetchFromTheMealDB();
            if ($recipe) {
                $recipes[] = $recipe;
            }
            
            // Small delay to be respectful to the API
            usleep(300000); // 0.3 seconds
        }
        
        // Try to get more from alternative sources if needed
        if (count($recipes) < 4) {
            $alternativeRecipes = $this->fetchFromDummyJSON();
            $recipes = array_merge($recipes, $alternativeRecipes);
        }
        
        // If we still don't have enough recipes, add fallback ones
        if (count($recipes) < 3) {
            $fallbacks = $this->getFallbackRecipes();
            $recipes = array_merge($recipes, array_slice($fallbacks, 0, 6 - count($recipes)));
        }
        
        // Shuffle and limit to 6 recipes
        shuffle($recipes);
        return array_slice($recipes, 0, 6);
    }

    private function fetchFromTheMealDB()
    {
        try {
            $response = Http::timeout(10)->get('https://www.themealdb.com/api/json/v1/1/random.php');
            
            if ($response->successful() && isset($response->json()['meals'][0])) {
                $meal = $response->json()['meals'][0];
                
                // Extract ingredients
                $ingredients = [];
                for ($j = 1; $j <= 20; $j++) {
                    $ingredient = $meal["strIngredient{$j}"];
                    $measure = $meal["strMeasure{$j}"];
                    
                    if (!empty($ingredient) && !empty($measure)) {
                        $ingredients[] = trim($measure) . ' ' . trim($ingredient);
                    }
                }
                
                return [
                    'id' => $meal['idMeal'],
                    'name' => $meal['strMeal'],
                    'image' => $meal['strMealThumb'],
                    'category' => $meal['strCategory'],
                    'area' => $meal['strArea'],
                    'instructions' => $meal['strInstructions'],
                    'ingredients' => $ingredients,
                    'youtube' => $meal['strYoutube'] ?? null,
                    'source' => $meal['strSource'] ?? null
                ];
            }
        } catch (\Exception $e) {
            // Log the error but continue
            \Log::warning('TheMealDB API error: ' . $e->getMessage());
        }
        
        return null;
    }

    private function fetchFromDummyJSON()
    {
        $recipes = [];
        
        try {
            // DummyJSON has a recipes endpoint
            $response = Http::timeout(10)->get('https://dummyjson.com/recipes?limit=2');
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['recipes'])) {
                    foreach ($data['recipes'] as $recipe) {
                        $recipes[] = [
                            'id' => 'dj_' . $recipe['id'],
                            'name' => $recipe['name'],
                            'image' => $recipe['image'] ?? 'https://images.unsplash.com/photo-1546554137-f86b9593a222?w=400&h=200&fit=crop',
                            'category' => $recipe['mealType'][0] ?? 'Main Course',
                            'area' => $recipe['cuisine'] ?? 'International',
                            'instructions' => implode('. ', $recipe['instructions']),
                            'ingredients' => $recipe['ingredients'],
                            'youtube' => null,
                            'source' => null
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::warning('DummyJSON API error: ' . $e->getMessage());
        }
        
        return $recipes;
    }

    private function getFallbackRecipes()
    {
        return [
            [
                'id' => 'fallback_1',
                'name' => 'Classic Spaghetti Carbonara',
                'image' => 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=400&h=200&fit=crop',
                'category' => 'Pasta',
                'area' => 'Italian',
                'instructions' => 'Cook spaghetti according to package directions. In a large bowl, whisk together eggs, cheese, and pepper. Cook pancetta until crispy. Drain pasta and immediately add to egg mixture with hot pancetta, tossing quickly to create a creamy sauce. Serve immediately with extra cheese and black pepper.',
                'ingredients' => ['400g Spaghetti', '200g Pancetta', '3 Large eggs', '100g Parmesan cheese', '50g Pecorino Romano', 'Black pepper', 'Salt'],
                'youtube' => null,
                'source' => null
            ],
            [
                'id' => 'fallback_2', 
                'name' => 'Chicken Stir Fry',
                'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400&h=200&fit=crop',
                'category' => 'Chicken',
                'area' => 'Asian',
                'instructions' => 'Heat oil in a wok or large skillet. Add chicken and cook until golden. Add vegetables and stir-fry for 3-4 minutes. Mix sauce ingredients and add to pan. Stir-fry for 2 more minutes. Serve over rice.',
                'ingredients' => ['500g Chicken breast', '2 Bell peppers', '1 Onion', '2 cloves Garlic', '2 tbsp Soy sauce', '1 tbsp Oyster sauce', '2 tbsp Vegetable oil', 'Jasmine rice'],
                'youtube' => null,
                'source' => null
            ],
            [
                'id' => 'fallback_3',
                'name' => 'Beef Tacos',
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=400&h=200&fit=crop',
                'category' => 'Beef',
                'area' => 'Mexican',
                'instructions' => 'Brown ground beef with onions. Add spices and cook 2 minutes. Warm tortillas. Fill with beef mixture and top with lettuce, tomatoes, cheese, and sour cream.',
                'ingredients' => ['500g Ground beef', '8 Taco shells', '1 Onion', '2 tsp Cumin', '1 tsp Paprika', 'Lettuce', 'Tomatoes', 'Cheddar cheese', 'Sour cream'],
                'youtube' => null,
                'source' => null
            ],
            [
                'id' => 'fallback_4',
                'name' => 'Vegetable Curry',
                'image' => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400&h=200&fit=crop',
                'category' => 'Vegetarian',
                'area' => 'Indian',
                'instructions' => 'Sauté onions and garlic. Add spices and cook until fragrant. Add coconut milk and vegetables. Simmer until vegetables are tender. Serve with basmati rice.',
                'ingredients' => ['2 Potatoes', '1 Cauliflower', '1 can Coconut milk', '2 tsp Curry powder', '1 tsp Turmeric', '1 Onion', 'Basmati rice', 'Fresh cilantro'],
                'youtube' => null,
                'source' => null
            ],
            [
                'id' => 'fallback_5',
                'name' => 'Caesar Salad',
                'image' => 'https://images.unsplash.com/photo-1551248429-40975aa4de74?w=400&h=200&fit=crop',
                'category' => 'Salad',
                'area' => 'American',
                'instructions' => 'Wash and chop romaine lettuce. Make dressing with garlic, anchovies, lemon juice, and olive oil. Toss lettuce with dressing, add croutons and parmesan.',
                'ingredients' => ['2 Romaine lettuce heads', '50g Parmesan cheese', '1 cup Croutons', '2 Anchovies', '2 cloves Garlic', '3 tbsp Olive oil', '1 Lemon'],
                'youtube' => null,
                'source' => null
            ],
            [
                'id' => 'fallback_6',
                'name' => 'Chocolate Chip Cookies',
                'image' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400&h=200&fit=crop',
                'category' => 'Dessert',
                'area' => 'American',
                'instructions' => 'Cream butter and sugars. Beat in eggs and vanilla. Mix in flour, baking soda, and salt. Fold in chocolate chips. Drop spoonfuls on baking sheet. Bake at 375°F for 9-11 minutes.',
                'ingredients' => ['2¼ cups All-purpose flour', '1 cup Butter', '¾ cup Brown sugar', '¾ cup White sugar', '2 Eggs', '2 tsp Vanilla', '1 tsp Baking soda', '2 cups Chocolate chips'],
                'youtube' => null,
                'source' => null
            ]
        ];
    }
}
