<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubmissionDocument extends Model
{
    use SoftDeletes;

    protected $table = 'submission_document';

    protected $primaryKey = 'id';

    protected $fillable = [
        'submission_id',
        'master_sop_step_id',
        'jenis_dokumen',
        'nama_dokumen',
        'versi',
        'is_latest',
        'original_filename',
        'stored_filename',
        'file_path',
        'file_extension',
        'mime_type',
        'file_size',
        'file_checksum',
        'owner_user_id',
        'owner_unit_kerja_id',
        'access_scope',
        'access_role',
        'status',
        'uploaded_by',
        'uploaded_at',
    ];

    protected $casts = [
        'id'                 => 'integer',
        'submission_id'      => 'integer',
        'master_sop_step_id'  => 'integer',
        'versi'              => 'integer',
        'is_latest'          => 'boolean',
        'file_size'          => 'integer',
        'owner_user_id'      => 'integer',
        'owner_unit_kerja_id' => 'integer',
        'uploaded_by'        => 'integer',

        'uploaded_at'        => 'datetime',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
        'deleted_at'         => 'datetime',
    ];
}