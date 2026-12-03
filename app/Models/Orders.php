<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $table = 'orders';

    protected $primaryKey = 'id_order';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_order',
        'id_user',
        'order_type',
        'fulfillment_method',
        'delivery_address',
        'status',
        'payment_status',
        'total_price',
        'order_date',
    ];
}
