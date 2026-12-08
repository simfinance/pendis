<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterTemplateDokumen extends Model
{
    use SoftDeletes;

    protected $table = 'master_template_dokumen';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'master_sop_id',
        'kode',
        'nama_template',
        'jenis_output',
        'nama_file',
        'path_file',
        'format_file',
        'keterangan',
        'urutan',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'master_sop_id' => 'integer',
        'urutan' => 'integer',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}