<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SubmissionSopHistory extends Model
{
    protected $table = 'submission_sop_histories';

    public $timestamps = false;

    protected $fillable = [
        'submission_id',
        'sop_code',
        'step_number',
        'action',
        'decision',
        'actor_user_id',
        'notes',
        'created_at',
    ];
}
