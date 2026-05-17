<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','total','payment_method','status','shipping_address'];

    protected $casts = [
        'shipping_address' => 'array',
    ];

    public function getTotalAttribute($value = null)
    {
        return $value ?? ($this->attributes['total'] ?? 0);
    }

    public function getTotalAmountAttribute($value = null)
    {
        return $value ?? ($this->attributes['total'] ?? 0);
    }

    public function setTotalAmountAttribute($value)
    {
        $this->attributes['total'] = $value;
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
