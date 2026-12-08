<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSop extends Model
{
    use SoftDeletes;

    protected $table = 'master_sop';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'kode',
        'nomor_sop',
        'nama_sop',
        'tanggal_pembuatan',
        'tanggal_revisi',
        'tanggal_efektif',
        'dasar_hukum',
        'kualifikasi_pelaksana',
        'peringatan',
        'output_sop',
        'sla_menit',
        'sla_hari',
        'role_awal',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'tanggal_pembuatan' => 'date',
        'tanggal_revisi' => 'date',
        'tanggal_efektif' => 'date',
        'sla_menit' => 'integer',
        'sla_hari' => 'integer',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}