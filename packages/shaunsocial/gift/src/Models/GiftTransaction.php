<?php

namespace Packages\ShaunSocial\Gift\Models;

use Illuminate\Database\Eloquent\Model;
use Packages\ShaunSocial\Core\Traits\IsSubject;

class GiftTransaction extends Model
{
    use IsSubject;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'gift_id',
        'quantity',
        'total_price',
        'target_type',
        'target_id'
    ];

    protected $casts = [
        'sender_id' => 'integer',
        'receiver_id' => 'integer',
        'gift_id' => 'integer',
        'quantity' => 'integer',
        'total_price' => 'integer',
        'target_id' => 'integer',
    ];
}