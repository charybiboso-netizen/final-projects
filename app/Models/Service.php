<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'unit',
        'category',
        'estimated_days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price' => 'decimal:2',
            'estimated_days' => 'integer',
        ];
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }
}
