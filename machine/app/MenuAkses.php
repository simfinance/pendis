<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MenuAkses extends Model
{
    protected $table = 'menu_akses';
    protected $casts = [
        'allowed_ip' => 'array',
    ];
}
