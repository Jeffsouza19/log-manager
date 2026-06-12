<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'address', 'delivered_at', 'driver_id'];

    protected $casts = [
        'delivered_at' => 'timestamp',
    ];
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}

