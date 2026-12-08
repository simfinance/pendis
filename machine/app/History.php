<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $table    = 'history';
    protected $fillable = ['id_submission', 'activity', 'status_tujuan', 'catatan', 'userid'];
}
