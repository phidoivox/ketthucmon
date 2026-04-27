<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    protected $fillable = [
        'user_id',
        'username',
        'amount',
        'status',
        'deposit_code',
        'transfer_content',
        'sepay_transaction_id',
        'sepay_reference',
        'bank_account',
        'actual_amount',
        'note',
        'ip_address',
        'expires_at',
        'completed_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
