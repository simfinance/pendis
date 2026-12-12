<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $table    = 'submissions';
    protected $fillable = ['id_master_layanan', 'code', 'jenis_dokumen', 'tipe_pengajuan', 'judul', 'nama_pemohon', 'email_pemohon', 'divisi_pemohon_id', 'workflow_config_id', 'current_workflow_step_id', 'submission_state', 'ruang_lingkup', 'dokumen_awal', 'created_by'];
}
