<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table    = 'master_unit_kerja';
    protected $fillable = ['nama_unit_kerja', 'catatan', 'is_deleted'];
}
