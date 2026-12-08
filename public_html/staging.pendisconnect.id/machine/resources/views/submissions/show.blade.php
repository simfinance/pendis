@extends('layouts.main')

@section('header')
    <style>
        /* =========================================================
           SUBMISSION DETAIL - CLEAN KEMENAG STYLE
        ========================================================= */
        .detail-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);
            overflow: hidden;
            background: #ffffff;
            margin-bottom: 20px;
        }

        .detail-card-header {
            background: linear-gradient(135deg, #064e3b 0%, #006a37 65%, #008746 100%);
            color: #ffffff;
            padding: 15px 20px;
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .detail-body {
            padding: 25px;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .table-dokumen th {
            background: #f8faf9;
            color: #475569;
            font-size: 11px;
            text-transform: uppercase;
            border-top: none;
            padding: 10px;
        }

        .table-dokumen td {
            vertical-align: middle;
            font-size: 13px;
            color: #334155;
            padding: 10px;
        }

        .badge-status {
            display: inline-block;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 20px;
            background: #e0f2fe;
            color: #0369a1;
        }
    </style>
@endsection

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark">{{$title}}</h1>
                </div>
                <div class="col-sm-6 text-sm-right">
                    <a href="{{ route('submission.data-pengajuan') }}" class="btn btn-secondary btn-sm px-3">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            
            <!-- KARTU INFORMASI UTAMA & TRACKING -->
            <div class="card detail-card">
                <div class="detail-card-header">
                    <span><i class="fas fa-info-circle mr-2"></i> Informasi Pengajuan</span>
                    <span class="badge badge-status">Nomor Tracking: {{ $submission->nomor_tracking }}</span>
                </div>
                <div class="detail-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-label">Layanan</div>
                            <div class="info-value">{{ $submission->nama_layanan ?? '-' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-label">Standar Operasional Prosedur (SOP)</div>
                            <div class="info-value">{{ $submission->nama_sop ?? '-' }} <small class="text-muted">({{ $submission->nomor_sop }})</small></div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-label">Unit Kerja Pengusul</div>
                            <div class="info-value">{{ $submission->nama_unit_kerja ?? '-' }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-label">Tanggal Pengajuan</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($submission->submitted_at)->translatedFormat('d F Y H:i') }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-label">Status Saat Ini</div>
                            <div class="info-value">
                                <span class="badge badge-info" style="font-size: 12px; padding: 5px 10px;">Pengajuan Baru / Draft</span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="info-label">Deskripsi / Catatan</div>
                            <div class="info-value text-muted" style="font-weight: normal;">{{ $submission->deskripsi ?? 'Tidak ada catatan khusus.' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KARTU DETAIL SPESIFIK LAYANAN -->
            @if($submissionDetail)
            <div class="card detail-card">
                <div class="detail-card-header" style="background: #334155;">
                    <span><i class="fas fa-list-alt mr-2"></i> Data Detail Spesifik</span>
                </div>
                <div class="detail-body">
                    <div class="row">
                        @if($submissionDetail->nama_pegawai)
                        <div class="col-md-4">
                            <div class="info-label">Nama Pegawai</div>
                            <div class="info-value">{{ $submissionDetail->nama_pegawai }}</div>
                        </div>
                        @endif

                        @if($submissionDetail->jabatan_fungsional)
                        <div class="col-md-4">
                            <div class="info-label">Jabatan Fungsional</div>
                            <div class="info-value">{{ $submissionDetail->jabatan_fungsional }}</div>
                        </div>
                        @endif

                        @if($submissionDetail->unit_struktur_usulan)
                        <div class="col-md-4">
                            <div class="info-label">Unit Struktur Usulan</div>
                            <div class="info-value">{{ $submissionDetail->unit_struktur_usulan }}</div>
                        </div>
                        @endif

                        @if($submissionDetail->nama_mitra_kerja_sama)
                        <div class="col-md-4">
                            <div class="info-label">Nama Mitra Kerja Sama</div>
                            <div class="info-value">{{ $submissionDetail->nama_mitra_kerja_sama }}</div>
                        </div>
                        @endif

                        @if($submissionDetail->nama_mitra_sasaran)
                        <div class="col-md-4">
                            <div class="info-label">Nama Mitra Sasaran</div>
                            <div class="info-value">{{ $submissionDetail->nama_mitra_sasaran }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- KARTU BERKAS DOKUMEN PENDUKUNG -->
            <div class="card detail-card">
                <div class="detail-card-header" style="background: #0f766e;">
                    <span><i class="fas fa-file-pdf mr-2"></i> Dokumen Persyaratan Yang Diunggah</span>
                </div>
                <div class="detail-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-dokumen mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;" class="text-center">No</th>
                                    <th>Nama Dokumen Persyaratan</th>
                                    <th>Nama File Asli</th>
                                    <th class="text-center">Ukuran</th>
                                    <th class="text-center" style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($submissionDocuments as $index => $doc)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td><strong>{{ $doc->nama_dokumen }}</strong></td>
                                    <td>{{ $doc->original_filename }}</td>
                                    <td class="text-center">{{ number_format($doc->file_size / 1024, 2) }} KB</td>
                                    <td class="text-center">
                                        @if($doc->file_path)
                                            <!-- Route download dokumen dapat disesuaikan jika diperlukan -->
                                            <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Unduh File">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Tidak ada dokumen persyaratan yang terlampir.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection