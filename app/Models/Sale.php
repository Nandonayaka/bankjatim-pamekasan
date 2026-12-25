<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasUuids;

    protected $fillable = [
        'item_id',
        'customer_name',
        'transaction_date',
        'quantity',
        'harga_asli',
        'unit_price',
        'total_amount',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'quantity'         => 'integer',
        'harga_asli'       => 'decimal:2',
        'unit_price'       => 'decimal:2',
        'total_amount'     => 'decimal:2',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
