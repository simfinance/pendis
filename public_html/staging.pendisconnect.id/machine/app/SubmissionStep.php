<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SubmissionStep extends Model
{
    protected $table = 'submission_step';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'submission_id',
        'master_sop_step_id',
        'sequence_no',
        'actor_user_id',
        'actor_role',
        'actor_unit_id',
        'action',
        'status',
        'catatan',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'id'                 => 'integer',
        'submission_id'      => 'integer',
        'master_sop_step_id' => 'integer',
        'sequence_no'        => 'integer',
        'actor_user_id'      => 'integer',
        'actor_unit_id'      => 'integer',
        'started_at'         => 'datetime',
        'completed_at'       => 'datetime',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];
}