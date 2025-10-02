<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Define the fillable attributes for the model
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
    ];
}
