<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaleInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'retail_customer_id',
        'invoice_type',
        'customer_name',
        'teller_name',
        'total_amount',
        'discount',
        'other_expenses',
        'grand_total',
        'adj_amount',
        'net_amount',
        'total_ctns',
        'total_pcs',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'other_expenses' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'adj_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'total_ctns' => 'decimal:2',
            'total_pcs' => 'decimal:2',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function retailCustomer(): BelongsTo
    {
        return $this->belongsTo(RetailCustomer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleInvoiceItem::class);
    }
}
