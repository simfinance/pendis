<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JenisPengajuan extends Model
{
    protected $table    = 'master_jenis_pengajuan';
    protected $fillable = ['nama_pengajuan', 'catatan', 'is_deleted'];
}
