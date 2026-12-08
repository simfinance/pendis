<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MasterUnitKerja extends Model
{
    protected $table = 'master_unit_kerja';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'nama',
        'catatan',
        'is_deleted',
    ];

    protected $casts = [
        'id' => 'integer',
        'is_deleted' => 'integer',
    ];
}