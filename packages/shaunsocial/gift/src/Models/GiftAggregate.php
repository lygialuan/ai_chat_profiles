<?php

namespace Packages\ShaunSocial\Gift\Models;

use Illuminate\Database\Eloquent\Model;

class GiftAggregate extends Model
{
    protected $table = 'gift_aggregates';

    protected $fillable = [
        'target_type',
        'target_id',
        'sender_id',
        'receiver_id',
        'total_gifts',
        'total_amount'
    ];

    protected $casts = [
        'target_id' => 'integer',
        'sender_id' => 'integer',
        'receiver_id' => 'integer',
        'total_gifts' => 'integer',
        'total_amount' => 'integer'
    ];
}