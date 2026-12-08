<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JenisDokumen extends Model
{
    protected $table    = 'master_jenis_dokumen';
    protected $fillable = ['id_master_layanan', 'nama_dokumen', 'keterangan', 'contoh_dokumen', 'is_deleted'];
}
