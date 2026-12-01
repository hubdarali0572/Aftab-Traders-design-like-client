<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'account_type',
        'account_title',
        'name',
        'email',
        'phone',
        'country',
        'city_type',
        'city',
        'address',
        'comments',
        'mobile_1',
        'mobile_2',
        'mobile_3',
        'mobile_4',
        'bank_account_title',
        'bank_account_no',
        'bank_name',
        'fax',
        'supplier_email',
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
            'is_active' => 'boolean',
        ];
    }

    /**
     * User who created this account record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
