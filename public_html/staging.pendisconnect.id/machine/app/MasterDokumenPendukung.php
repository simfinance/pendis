<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterDokumenPendukung extends Model
{
    use SoftDeletes;

    protected $table = 'master_dokumen_pendukung';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'master_sop_id',
        'kode',
        'nama_dokumen',
        'keterangan',
        'wajib',
        'urutan',
        'format_file',
        'maks_size_mb',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'master_sop_id' => 'integer',
        'wajib' => 'integer',
        'urutan' => 'integer',
        'maks_size_mb' => 'decimal:2',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}