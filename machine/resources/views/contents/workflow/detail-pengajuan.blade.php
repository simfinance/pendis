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

                                        <a href="{{ route('workflow.document', $submission->id) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-danger">
                                            <i class="fas fa-eye mr-1"></i>
                                            Lihat Dokumen
                                        </a>

                                        <a href="{{ route('workflow.document-download', $submission->id) }}"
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

                            @if($submission->status == 0)

                                <button type="button"
                                        class="btn btn-success float-right"
                                        onclick="submitPengajuan({{ $submission->id }})">

                                    <i class="fas fa-paper-plane mr-1"></i>
                                    Kirim Pengajuan

                                </button>

                            @endif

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

@endsection


@section('js')

<script>

    function submitPengajuan(id)
    {
        Swal.fire({
            title: 'Kirim Pengajuan?',
            text: 'Pengajuan akan dikirim untuk diproses.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed)
            {
                $.post(
                    '{{ route('workflow.update-status') }}',
                    {
                        id: id,
                        status: 1,
                        _token: '{{ csrf_token() }}'
                    },
                    function(response)
                    {
                        if (response.status === 'success')
                        {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });

                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        }
                        else
                        {
                            Toast.fire({
                                icon: 'error',
                                title: response.message
                            });
                        }
                    }
                );
            }

        });
    }

</script>

@endsection