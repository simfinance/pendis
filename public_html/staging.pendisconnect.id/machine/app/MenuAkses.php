<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MenuAkses extends Model
{
    protected $table = 'menu_akses';
    protected $fillable = ['userid', 'menu_group_id'];
    protected $casts = [
        'allowed_ip' => 'array',
    ];
}
