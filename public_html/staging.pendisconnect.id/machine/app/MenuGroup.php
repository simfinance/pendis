<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MenuGroup extends Model
{
    protected $table = 'menu_group';
    protected $fillable = ['nama', 'is_deleted'];
}
