<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubmissionAssignment extends Model
{
    use SoftDeletes;

    protected $table = 'submission_assignment';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'submission_step_id',
        'assigned_by',
        'assigned_to',
        'assigned_at',
        'status',
        'catatan',
        'started_at',
        'completed_at',
        'returned_at',
        'cancelled_at',
    ];

    protected $casts = [
        'id'                 => 'integer',
        'submission_step_id' => 'integer',
        'assigned_by'        => 'integer',
        'assigned_to'        => 'integer',
        'assigned_at'        => 'datetime',
        'started_at'         => 'datetime',
        'completed_at'       => 'datetime',
        'returned_at'        => 'datetime',
        'cancelled_at'       => 'datetime',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
        'deleted_at'         => 'datetime',
    ];
}