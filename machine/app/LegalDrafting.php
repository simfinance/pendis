<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LegalDrafting extends Model
{
    protected $table    = 'submission_legal';
    protected $fillable = ['id_submission', 'status', 'catatan', 'lampiran', 'created_by'];
}
