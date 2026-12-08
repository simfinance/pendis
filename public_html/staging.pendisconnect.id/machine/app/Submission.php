<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submission extends Model
{
    use SoftDeletes;

    protected $table = 'submission';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nomor_tracking',
        'master_layanan_id',
        'master_sop_id',
        'master_unit_kerja_id',
        'created_by',
        'status',
        'current_step',
        'deskripsi',
        'submitted_at',
        'completed_at',
    ];

    protected $casts = [
        'id'                  => 'integer',
        'master_layanan_id'   => 'integer',
        'master_sop_id'       => 'integer',
        'master_unit_kerja_id'=> 'integer',
        'created_by'          => 'integer',
        'current_step'        => 'integer',
        'submitted_at'        => 'datetime',
        'completed_at'        => 'datetime',
        'created_at'          => 'datetime',
        'updated_at'          => 'datetime',
        'deleted_at'          => 'datetime',
    ];
}