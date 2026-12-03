<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order_details extends Model
{
    protected $table = 'order_details';

    protected $primaryKey = 'id_detail';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_detail',
        'id_order',
        'id_product',
        'id_custom',
        'item_qty',
        'item_price',
        'custom_notes',
        'greeting_template',
        'greeting_message',
    ];
}
