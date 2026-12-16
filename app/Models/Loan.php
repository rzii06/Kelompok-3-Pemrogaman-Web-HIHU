<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'item_id',
        'borrower_name',
        'borrower_nim',
        'borrower_phone',
        'quantity',
        'loan_date',
        'return_date',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'loan_date' => 'date',
            'return_date' => 'date',
        ];
    }

    /**
     * Get the admin/staff user who processed the loan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the item being borrowed.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
