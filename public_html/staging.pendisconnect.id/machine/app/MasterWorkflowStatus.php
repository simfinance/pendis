<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterWorkflowStatus extends Model
{
    use SoftDeletes;

    protected $table = 'master_workflow_status';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'kode',
        'nama',
        'urutan',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'urutan' => 'integer',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}