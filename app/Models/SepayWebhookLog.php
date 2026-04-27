<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SepayWebhookLog extends Model
{
    protected $fillable = [
        'payload',
        'transaction_id',
        'reference_number',
        'amount',
        'content',
        'processed',
        'result'
    ];
}
