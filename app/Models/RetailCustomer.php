<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RetailCustomer extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function invoices(): HasMany
    {
        return $this->hasMany(SaleInvoice::class, 'retail_customer_id');
    }
}
