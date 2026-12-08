<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterLayanan extends Model
{
    protected $table    = 'master_layanan';
    protected $fillable = ['nama_layanan', 'deskripsi', 'is_deleted'];
}
