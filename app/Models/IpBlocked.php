<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpBlocked extends Model
{
    protected $table = 'ip_blocked';

    protected $fillable = [
        'ip_address',
        'reason'
    ];
}
