<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSopStep extends Model
{
    use SoftDeletes;

    protected $table = 'master_sop_step';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'master_sop_id',
        'urutan',
        'role',
        'kegiatan',
        'kelengkapan',
        'waktu_menit',
        'output',
        'tipe_step',
        'keterangan',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'master_sop_id' => 'integer',
        'urutan' => 'integer',
        'waktu_menit' => 'integer',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}