<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubmissionWorkflow extends Model
{
    use SoftDeletes;

    protected $table = 'submission_workflow';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'submission_id',
        'master_sop_id',
        'workflow_status_id',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'id'                 => 'integer',
        'submission_id'      => 'integer',
        'master_sop_id'      => 'integer',
        'workflow_status_id' => 'integer',
        'started_at'         => 'datetime',
        'completed_at'       => 'datetime',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
        'deleted_at'         => 'datetime',
    ];
}