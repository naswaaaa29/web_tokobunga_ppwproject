<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class custom_options extends Model
{
    protected $table = 'custom_options';

    protected $primaryKey = 'id_custom';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_custom',
        'option_category',
        'custom_name',
        'custom_price',
        'img_option',
        'is_available',
    ];
}
