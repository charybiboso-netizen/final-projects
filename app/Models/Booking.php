<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_number',
        'customer_id',
        'assigned_staff_id',
        'status',
        'pickup_address',
        'delivery_address',
        'scheduled_pickup_at',
        'scheduled_delivery_at',
        'actual_pickup_at',
        'actual_delivery_at',
        'total_amount',
        'paid_amount',
        'payment_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_pickup_at' => 'datetime',
            'scheduled_delivery_at' => 'datetime',
            'actual_pickup_at' => 'datetime',
            'actual_delivery_at' => 'datetime',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function assignedStaff()
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function pickupDeliveries()
    {
        return $this->hasMany(PickupDelivery::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
