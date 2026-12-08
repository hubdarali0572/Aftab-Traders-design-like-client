<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseProduct extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'product',
        'ctns',
        'pcs',
        'price',
        'total',
        'colour',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ctns' => 'integer',
            'pcs' => 'integer',
            'price' => 'decimal:2',
            'total' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * User who created this purchase product record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
