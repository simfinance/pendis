<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubmissionDetail extends Model
{
    use SoftDeletes;

    protected $table = 'submission_detail';

    protected $primaryKey = 'id';

    protected $fillable = [
        'submission_id',
        'nama_pegawai',
        'jabatan_fungsional',
        'unit_struktur_usulan',
        'nama_mitra_kerja_sama',
        'nama_mitra_sasaran',
    ];

    protected $casts = [
        'id'                    => 'integer',
        'submission_id'         => 'integer',
        'created_at'            => 'datetime',
        'updated_at'            => 'datetime',
        'deleted_at'            => 'datetime',
    ];
}