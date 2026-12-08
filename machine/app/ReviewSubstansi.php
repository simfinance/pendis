<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReviewSubstansi extends Model
{
    protected $table    = 'submission_review';
    protected $fillable = ['id_submission', 'status', 'catatan', 'lampiran', 'created_by'];
}
