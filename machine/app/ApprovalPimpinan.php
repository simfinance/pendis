<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApprovalPimpinan extends Model
{
    protected $table    = 'submission_approval';
    protected $fillable = ['id_submission', 'status', 'catatan', 'lampiran', 'created_by'];
}
