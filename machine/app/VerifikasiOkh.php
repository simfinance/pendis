<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VerifikasiOkh extends Model
{
    protected $table    = 'submissions_verifikasi';
    protected $fillable = ['id_submission', 'status', 'catatan', 'lampiran', 'created_by'];
}
