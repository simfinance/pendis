<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterMenu extends Model
{
    protected $table    = 'menu_master';

    protected $fillable = ['no_urut', 'id_header', 'modul', 'nama_menu', 'type_menu', 'icon', 'route_name', 'class', 'controller', 'url'];

}
