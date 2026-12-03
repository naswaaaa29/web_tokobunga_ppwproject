<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_user',
        'name',
        'email',
        'password',
        'role',
        'no_phone',
        'address'
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Orders::class, 'id_user', 'id_user');
    }
}