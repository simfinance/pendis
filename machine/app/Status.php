<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table    = 'master_status';
    protected $fillable = ['nama_status', 'deskripsi'];
}
