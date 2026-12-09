<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $table    = 'submissions';
    protected $fillable = [
        'id_master_layanan',
        'code',
        'jenis_dokumen',
        'tipe_pengajuan',
        'sop_code',
        'sop_current_step',
        'judul',
        'nama_mitra',
        'email_mitra',
        'unit_pemohon',
        'ruang_lingkup',
        'dokumen_awal',
        'status',
        'created_by',
    ];
}
