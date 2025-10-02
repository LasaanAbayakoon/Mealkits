<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;

class MealController extends Controller
{
    /**
     * Display the meals page with all meals from database
     */
    public function index()
    {
        // Get all meals from the database
        $meals = Meal::all();
        
        return view('meals', compact('meals'));
    }

    /**
     * Show individual meal details (for future use)
     */
    public function show($id)
    {
        $meal = Meal::findOrFail($id);
        
        return view('meal-details', compact('meal'));
    }
}
