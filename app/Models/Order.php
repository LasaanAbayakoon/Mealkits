<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'address',
        'total_amount',
        'phone',
        'city',
        'state',
        'postal_code',
        'country'
    ];
    
    public $timestamps = true;
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total_amount' => 'decimal:2'
    ];
    
    // Relationship to user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    // Relationship to order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }
    
    // Get formatted total
    public function getFormattedTotalAttribute()
    {
        return '$' . number_format($this->total, 2);
    }
    
    // Get formatted total (now using total_amount column)
    public function getFormattedTotalAmountAttribute()
    {
        return '$' . number_format((float) $this->total_amount, 2);
    }
}
