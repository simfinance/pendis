@extends('layouts.main')

@section('header')

@endsection

@section('content')
<div class="content-wrapper">

    {{-- Content Header --}}
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0">{{ $title }}</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="#">Workflow</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('workflow.pengajuan') }}">
                                Pengajuan
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            {{ $title }}
                        </li>
                    </ol>
                </div>

            </div>

        </div>
    </div>


    {{-- Main Content --}}
    <div class="content">
        <div class="container-fluid">

            <div class="row">

                <div class="col-md-12">

                    {{-- Informasi Utama --}}
                    <div class="card card-success card-outline">

                        <div class="card-header">

                            <div class="row align-items-center">

                                <div class="col-md-8">

                                    <h3 class="card-title">
                                        <i class="fas fa-file-signature mr-2"></i>
                                        Informasi Pengajuan
                                    </h3>

                                </div>

                                <div class="col-md-4 text-right">
                                    <span class="px-3 py-2 font-weight-bolder" style="color:{{ $submission->submission_state === 'completed' ? '#198754' : ($submission->submission_state === 'rejected' ? '#dc3545' : '#0c6b3f') }}; background-color: {{ $submission->submission_state === 'completed' ? '#198754' : ($submission->submission_state === 'rejected' ? '#dc3545' : '#0c6b3f') }}20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">{{ $submission->submission_state === 'completed' ? 'Selesai' : ($submission->submission_state === 'rejected' ? 'Ditolak' : ($currentStep->nama_tahapan ?? 'Dalam Proses')) }}</span>

                                </div>

                            </div>

                        </div>


                        <div class="card-body">

                            <div class="row">

                                {{-- Kode --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Kode Pengajuan
                                        </label>

                                        <div class="font-weight-bold">
                                            {{ $submission->code }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Jenis Dokumen --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Jenis Dokumen
                                        </label>

                                        <div class="font-weight-bold">
                                            {{ $submission->nama_dokumen ?? $submission->jenis_dokumen }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Tipe Pengajuan --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Tipe Pengajuan
                                        </label>

                                        <div class="font-weight-bold">
                                            {{ $submission->nama_pengajuan ?? $submission->tipe_pengajuan }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Judul --}}
                                <div class="col-md-12">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Judul Pengajuan
                                        </label>

                                        <div class="font-weight-bold">
                                            {{ $submission->judul }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Nama Pemohon/Pengusul --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Nama Pemohon/Pengusul
                                        </label>

                                        <div>
                                            {{ $submission->nama_pemohon ?: '-' }}
                                        </div>

                                    </div>

                                </div>

                                {{-- Email Pemohon/Pengusul --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Email Pemohon/Pengusul
                                        </label>

                                        <div>
                                            {{ $submission->email_pemohon ?: '-' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Divisi Pemohon --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Divisi Pemohon
                                        </label>

                                        <div>
                                            {{ $submission->nama_divisi_pemohon ?? $submission->nama_divisi_pemohon }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Deskripsi --}}
                                <div class="col-md-12">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Deskripsi
                                        </label>

                                        <div class="border rounded p-3 bg-light">

                                            @if($submission->ruang_lingkup)

                                                {!! nl2br(e($submission->ruang_lingkup)) !!}

                                            @else

                                                <span class="text-muted">
                                                    Belum ada Deskripsi.
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    @if($canEditSubmission)
                    <div class="card card-warning card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-edit mr-2"></i>
                                Perbaiki Pengajuan
                            </h3>
                        </div>

                        <div class="card-body">
                            <form id="formResubmitPengajuan" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="edit_jenis_layanan">Jenis Layanan</label>
                                            <select name="jenis_layanan" id="edit_jenis_layanan" class="form-control" required>
                                                @foreach($jenis_layanan as $layanan)
                                                    <option value="{{ $layanan->id }}" {{ (int) $submission->id_master_layanan === (int) $layanan->id ? 'selected' : '' }}>
                                                        {{ $layanan->nama_layanan }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="edit_service_type_id">Jenis Dokumen</label>
                                            <select name="service_type_id" id="edit_service_type_id" class="form-control" required>
                                                @foreach($jenis_dokumen as $dokumen)
                                                    <option value="{{ $dokumen->id }}" {{ (int) $submission->jenis_dokumen === (int) $dokumen->id ? 'selected' : '' }}>
                                                        {{ $dokumen->nama_dokumen }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="edit_submission_type">Tipe Pengajuan</label>
                                            <select name="submission_type" id="edit_submission_type" class="form-control" required>
                                                @foreach($jenis_pengajuan as $pengajuan)
                                                    <option value="{{ $pengajuan->id }}" {{ (int) $submission->tipe_pengajuan === (int) $pengajuan->id ? 'selected' : '' }}>
                                                        {{ $pengajuan->nama_pengajuan }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="edit_title">Judul Pengajuan</label>
                                            <input type="text" name="title" id="edit_title" class="form-control" value="{{ $submission->judul }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="edit_nama_pemohon">Nama Pemohon</label>
                                            <input type="text" name="nama_pemohon" id="edit_nama_pemohon" class="form-control" value="{{ $submission->nama_pemohon }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="edit_email_pemohon">Email Pemohon</label>
                                            <input type="email" name="email_pemohon" id="edit_email_pemohon" class="form-control" value="{{ $submission->email_pemohon }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="edit_applicant_division_id">Divisi Pemohon</label>
                                            <select name="applicant_division_id" id="edit_applicant_division_id" class="form-control" required>
                                                @foreach($divisi as $divisiItem)
                                                    <option value="{{ $divisiItem->id }}" {{ (int) $submission->divisi_pemohon_id === (int) $divisiItem->id ? 'selected' : '' }}>
                                                        {{ $divisiItem->nama_divisi }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="edit_scope">Keterangan / Deskripsi</label>
                                            <textarea name="scope" id="edit_scope" class="form-control" rows="4">{{ $submission->ruang_lingkup }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="edit_document">Ganti Dokumen Awal (opsional)</label>
                                            <input type="file" name="document" id="edit_document" class="form-control-file" accept=".pdf,.doc,.docx">
                                            <small class="form-text text-muted">Kosongkan jika dokumen sebelumnya tetap digunakan.</small>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-paper-plane mr-1"></i>
                                    Simpan Perbaikan & Ajukan Ulang
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif

                    {{-- Dokumen --}}
                    <div class="card card-success card-outline">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-paperclip mr-2"></i>
                                Dokumen Pengajuan
                            </h3>

                        </div>


                        <div class="card-body">

                            @if($submission->dokumen_awal)

                                <div class="d-flex align-items-center">

                                    <div class="mr-3">

                                        <i class="far fa-file-pdf fa-2x text-danger"></i>

                                    </div>

                                    <div class="flex-grow-1">

                                        <div class="font-weight-bold">
                                            Dokumen Awal
                                        </div>

                                        <small class="text-muted">
                                            {{ basename($submission->dokumen_awal) }}
                                        </small>

                                    </div>

                                    <div>

                                        <a href="{{ route('workflow.document', ['id' => $submission->id]) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-danger">
                                            <i class="fas fa-eye mr-1"></i>
                                            Lihat Dokumen
                                        </a>

                                        <a href="{{ route('workflow.document-download', ['id' => $submission->id]) }}"
                                            class="btn btn-sm btn-success">
                                                <i class="fas fa-download mr-1"></i>
                                                Download
                                        </a>

                                    </div>

                                </div>

                            @else

                                <div class="text-center text-muted py-4">

                                    <i class="far fa-file fa-3x mb-3"></i>

                                    <p class="mb-0">
                                        Belum ada dokumen yang diunggah.
                                    </p>

                                </div>

                            @endif

                            <hr>

                            <h6 class="font-weight-bold mb-3">
                                Dokumen dari Tahapan Workflow
                            </h6>

                            @forelse($stepDocuments as $stepDocument)
                                <div class="d-flex flex-wrap align-items-center justify-content-between border rounded p-3 mb-2">
                                    <div>
                                        <div class="font-weight-bold">
                                            {{ $stepDocument->original_name }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $stepDocument->nama_tahapan }} ·
                                            {{ $stepDocument->nama_pengunggah ?: 'Petugas' }} ·
                                            {{ $stepDocument->created_at ? \Carbon\Carbon::parse($stepDocument->created_at)->format('d-m-Y H:i') : '-' }}
                                        </small>
                                    </div>

                                    <div>
                                        <a href="{{ route('workflow.step-document', $stepDocument->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye mr-1"></i>
                                            Lihat
                                        </a>
                                        <a href="{{ route('workflow.step-document-download', $stepDocument->id) }}" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-download mr-1"></i>
                                            Download
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted text-center py-3">
                                    Belum ada dokumen yang diunggah pada tahapan workflow.
                                </div>
                            @endforelse

                        </div>

                    </div>


                    {{-- Informasi Waktu --}}
                    <div class="card card-success card-outline">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-history mr-2"></i>
                                Informasi Pengajuan
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="info-box bg-light">

                                        <span class="info-box-icon">
                                            <i class="far fa-calendar-plus"></i>
                                        </span>

                                        <div class="info-box-content">

                                            <span class="info-box-text">
                                                Dibuat
                                            </span>

                                            <span class="info-box-number">

                                                @if($submission->created_at)
                                                    {{ \Carbon\Carbon::parse($submission->created_at)->format('d-m-Y H:i') }}
                                                @else
                                                    -
                                                @endif

                                            </span>

                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="info-box bg-light">

                                        <span class="info-box-icon">
                                            <i class="far fa-calendar-check"></i>
                                        </span>

                                        <div class="info-box-content">

                                            <span class="info-box-text">
                                                Terakhir Diperbarui
                                            </span>

                                            <span class="info-box-number">

                                                @if($submission->updated_at)
                                                    {{ \Carbon\Carbon::parse($submission->updated_at)->format('d-m-Y H:i') }}
                                                @else
                                                    -
                                                @endif

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Footer Action --}}
                    <div class="card">

                        <div class="card-body">

                            <a href="{{ route('workflow.pengajuan') }}"
                               class="btn btn-default">

                                <i class="fas fa-arrow-left mr-1"></i>
                                Kembali

                            </a>



                        </div>

                    </div>
                </div>

                <div class="col-md-4">
                    @include('contents.workflow.history')
                </div>

            </div>

        </div>
    </div>

</div>
@endsection


@section('footer')
    @if($canEditSubmission)
    <script>
        $('#formResubmitPengajuan').on('submit', function(event)
        {
            event.preventDefault();

            const formData = new FormData(this);

            $.ajax({
                url: "{{ route('workflow.resubmit-pengajuan', $submission->id) }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                success: function(response)
                {
                    Toast.fire({
                        icon: response.status,
                        title: response.message
                    });

                    if (response.status === 'success')
                    {
                        window.location.reload();
                    }
                },
                error: function(xhr)
                {
                    const message = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Gagal menyimpan perbaikan pengajuan.';

                    Toast.fire({
                        icon: 'error',
                        title: message
                    });
                }
            });
        });
    </script>
    @endif
@endsection


