<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart';
    
    protected $fillable = [
        'user_id',
        'meal_id',
        'quantity'
    ];
    
    public $timestamps = false; // Using custom 'added_at' field
    
    // Relationship to get the meal details
    public function meal()
    {
        return $this->belongsTo(Meal::class, 'meal_id', 'meal_id');
    }
    
    // Relationship to get the user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    // Get total price for this cart item
    public function getTotalPriceAttribute()
    {
        return $this->quantity * ($this->meal->price ?? 0);
    }
}
