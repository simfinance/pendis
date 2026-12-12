@extends('layouts.main')

@section('content')

<div class="content-wrapper">

    {{-- Content Header --}}
    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Legal Drafting</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('workflow.legal-drafting') }}">
                                Legal Drafting
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Proses Legal Drafting
                        </li>

                    </ol>
                </div>

            </div>

        </div>
    </section>


    {{-- Main Content --}}
    <section class="content">

        <div class="container-fluid">

            {{-- Header Informasi --}}
            <div class="card card-success card-outline">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="fas fa-file-signature mr-2"></i>
                        {{ $submission->judul }}
                    </h3>

                    <div class="card-tools">

                        <span
                            class="px-3 py-2 font-weight-bolder"
                            style="
                                color:{{ getNamaStatus($submission->status, "color") }};
                                background-color: {{ getNamaStatus($submission->status, "color") }}20;
                                padding: 4px 10px;
                                border-radius: 12px;
                                font-size: 12px;
                                font-weight: 600;
                            "
                        >
                            {{ getNamaStatus($submission->status, "nama_status") }}
                        </span>

                    </div>

                </div>


                <div class="card-body">

                    <div class="row">

                        {{-- Kode --}}
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Kode Pengajuan
                                </label>

                                <div class="font-weight-bold">
                                    {{ $submission->code }}
                                </div>

                            </div>

                        </div>


                        {{-- Jenis Dokumen --}}
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Jenis Dokumen
                                </label>

                                <div class="font-weight-bold">
                                    {{ $submission->nama_dokumen ?? $submission->jenis_dokumen }}
                                </div>

                            </div>

                        </div>


                        {{-- Tipe Pengajuan --}}
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Tipe Pengajuan
                                </label>

                                <div class="font-weight-bold">
                                    {{ $submission->nama_pengajuan ?? $submission->tipe_pengajuan }}
                                </div>

                            </div>

                        </div>


                        {{-- Unit --}}
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Divisi Pemohon
                                </label>

                                <div class="font-weight-bold">
                                    {{ $submission->nama_divisi_pemohon ?? $submission->unit_pemohon }}
                                </div>

                            </div>

                        </div>

                    </div>


                    <hr>


                    <div class="row">

                        {{-- Mitra --}}
                        <div class="col-md-6">

                            <label class="text-muted">
                                Nama Mitra
                            </label>

                            <p class="font-weight-bold">
                                {{ $submission->nama_mitra ?: '-' }}
                            </p>

                        </div>


                        {{-- Tanggal --}}
                        <div class="col-md-3">

                            <label class="text-muted">
                                Tanggal Pengajuan
                            </label>

                            <p class="font-weight-bold">
                                {{ date('d/m/Y H:i', strtotime($submission->created_at)) }}
                            </p>

                        </div>


                        {{-- Update --}}
                        <div class="col-md-3">

                            <label class="text-muted">
                                Terakhir Diperbarui
                            </label>

                            <p class="font-weight-bold">
                                {{ date('d/m/Y H:i', strtotime($submission->updated_at)) }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div class="row">

                {{-- ========================================= --}}
                {{-- LEFT COLUMN --}}
                {{-- ========================================= --}}

                <div class="col-md-8">


                    {{-- INFORMASI PENGAJUAN --}}
                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-info-circle mr-2"></i>
                                Informasi Pengajuan
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="form-group">

                                <label>
                                    Judul Pengajuan
                                </label>

                                <div class="form-control bg-light">
                                    {{ $submission->judul }}
                                </div>

                            </div>


                            <div class="form-group">

                                <label>
                                    Ruang Lingkup
                                </label>

                                <div
                                    class="border rounded p-3 bg-light"
                                    style="min-height: 120px"
                                >

                                    {!! nl2br(e($submission->ruang_lingkup ?: '-')) !!}

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- DOKUMEN --}}
                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-file-alt mr-2"></i>
                                Dokumen
                            </h3>

                        </div>


                        <div class="card-body">


                            {{-- ========================================= --}}
                            {{-- DOKUMEN PENGAJUAN --}}
                            {{-- ========================================= --}}

                            <div class="mb-2">

                                <label class="font-weight-bold text-dark">

                                    <i class="fas fa-file-alt text-primary mr-1"></i>

                                    Dokumen Pengajuan

                                </label>

                            </div>


                            @if($submission->dokumen_awal)

                                <div
                                    class="d-flex align-items-center
                                           justify-content-between
                                           border rounded p-3 mb-4"
                                >

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-file-pdf
                                                  text-danger fa-2x mr-3">
                                        </i>

                                        <div>

                                            <div class="font-weight-bold">

                                                {{ basename($submission->dokumen_awal) }}

                                            </div>

                                            <small class="text-muted">

                                                Dokumen awal pengajuan

                                            </small>

                                        </div>

                                    </div>


                                    <div>

                                        <a
                                            href="{{ route('workflow.document', $submission->id) }}"
                                            target="_blank"
                                            class="btn btn-primary"
                                        >

                                            <i class="fas fa-eye mr-1"></i>

                                            Lihat Dokumen

                                        </a>


                                        <a
                                            href="{{ route('workflow.document-download', $submission->id) }}"
                                            class="btn btn-success"
                                        >

                                            <i class="fas fa-download mr-1"></i>

                                            Download

                                        </a>

                                    </div>

                                </div>

                            @else

                                <div class="alert alert-warning mb-4">

                                    <i class="fas fa-exclamation-triangle mr-2"></i>

                                    Dokumen pengajuan belum tersedia.

                                </div>

                            @endif



                            {{-- ========================================= --}}
                            {{-- ATTACHMENT VERIFIKASI OKH --}}
                            {{-- ========================================= --}}

                            <div class="mb-2">

                                <label class="font-weight-bold text-dark">

                                    <i class="fas fa-clipboard-check text-success mr-1"></i>

                                    Attachment Verifikasi OKH

                                </label>

                            </div>


                            @if($data_verifikasi)

                                <div
                                    class="d-flex align-items-center
                                           justify-content-between
                                           border rounded p-3 mb-4"
                                >

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-file-signature
                                                  text-success fa-2x mr-3">
                                        </i>

                                        <div>

                                            <div class="font-weight-bold">

                                                {{ basename($data_verifikasi->lampiran) }}

                                            </div>

                                            <small class="text-muted">

                                                Dokumen hasil verifikasi OKH

                                            </small>

                                        </div>

                                    </div>


                                    <div>

                                        <a
                                            href="{{ route('workflow.document-verifikasi', $data_verifikasi->id) }}"
                                            target="_blank"
                                            class="btn btn-primary"
                                        >

                                            <i class="fas fa-eye mr-1"></i>

                                            Lihat Dokumen

                                        </a>


                                        <a
                                            href="{{ route('workflow.document-verifikasi-download', $data_verifikasi->id) }}"
                                            class="btn btn-success"
                                        >

                                            <i class="fas fa-download mr-1"></i>

                                            Download

                                        </a>

                                    </div>

                                </div>

                            @else

                                <div class="alert alert-light border mb-4">

                                    <i class="fas fa-info-circle text-muted mr-2"></i>

                                    <span class="text-muted">

                                        Belum ada attachment dokumen verifikasi OKH.

                                    </span>

                                </div>

                            @endif



                            {{-- ========================================= --}}
                            {{-- HASIL REVIEW SUBSTANSI --}}
                            {{-- ========================================= --}}

                            <div class="mb-2">

                                <label class="font-weight-bold text-dark">

                                    <i class="fas fa-search text-info mr-1"></i>

                                    Hasil Review Substansi

                                </label>

                            </div>


                            @if(!empty($data_review_substansi) && !empty($data_review_substansi->lampiran))

                                <div
                                    class="d-flex align-items-center
                                           justify-content-between
                                           border rounded p-3 mb-0"
                                >

                                    <div class="d-flex align-items-center">

                                        <i class="fas fa-file-alt
                                                  text-info fa-2x mr-3">
                                        </i>

                                        <div>

                                            <div class="font-weight-bold">

                                                {{ basename($data_review_substansi->lampiran) }}

                                            </div>

                                            <small class="text-muted">

                                                Dokumen hasil review substansi

                                            </small>

                                        </div>

                                    </div>


                                    <div>

                                        <a
                                            href="{{ route('workflow.document-review-substansi', $data_review_substansi->id) }}"
                                            target="_blank"
                                            class="btn btn-primary"
                                        >

                                            <i class="fas fa-eye mr-1"></i>

                                            Lihat Dokumen

                                        </a>


                                        <a
                                            href="{{ route('workflow.document-review-substansi-download', $data_review_substansi->id) }}"
                                            class="btn btn-success"
                                        >

                                            <i class="fas fa-download mr-1"></i>

                                            Download

                                        </a>

                                    </div>

                                </div>

                            @else

                                <div class="alert alert-light border mb-0">

                                    <i class="fas fa-info-circle text-muted mr-2"></i>

                                    <span class="text-muted">

                                        Belum ada dokumen hasil review substansi.

                                    </span>

                                </div>

                            @endif


                        </div>

                    </div>



                    {{-- FORM LEGAL DRAFTING --}}
                    <div class="card card-outline card-success">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-clipboard-check mr-2"></i>

                                Form Legal Drafting

                            </h3>

                        </div>


                        <div class="card-body">

                            @if($submission->status == 3)

                                <form
                                    id="formLegalDrafting"
                                    enctype="multipart/form-data"
                                >

                                    <input
                                        type="text"
                                        id="id_submission"
                                        name="id_submission"
                                        value="{{ $submission->id }}"
                                        style="display:none;"
                                    >


                                    {{-- HASIL REVIEW --}}
                                    <div class="form-group">

                                        <label>
                                            Hasil Legal Drafting
                                        </label>

                                        <select
                                            name="hasil_drafting"
                                            id="hasil_drafting"
                                            class="form-control"
                                            required
                                        >

                                            <option value="">
                                                -- Pilih Hasil Legal Drafting --
                                            </option>

                                            <option value="disetujui">
                                                Lengkap dan Dapat Dilanjutkan
                                            </option>

                                            <option value="ditolak">
                                                Perlu Perbaikan
                                            </option>

                                        </select>

                                    </div>


                                    {{-- CATATAN --}}
                                    <div class="form-group">

                                        <label>
                                            Catatan Legal Drafting
                                        </label>

                                        <textarea
                                            name="catatan"
                                            id="catatan"
                                            class="form-control"
                                            rows="6"
                                            placeholder="Tuliskan hasil atau catatan legal drafting..."
                                        ></textarea>

                                    </div>


                                    {{-- LAMPIRAN --}}
                                    <div class="form-group">

                                        <label>
                                            Lampiran / Dokumen Legal Drafting
                                        </label>

                                        <div class="custom-file">

                                            <input
                                                type="file"
                                                name="dokumen_legal"
                                                id="dokumen_legal"
                                                class="custom-file-input"
                                                accept=".pdf,.doc,.docx"
                                            >

                                            <label
                                                class="custom-file-label"
                                                for="dokumen_legal"
                                            >

                                                Pilih dokumen

                                            </label>

                                        </div>

                                        <small class="text-muted">

                                            Opsional. Format PDF, DOC, atau DOCX.

                                        </small>

                                    </div>

                                </form>

                            @elseif($submission->status < 3)

                                <p class="text-center text-danger">

                                    <em>

                                        Data belum diajukan, form akan muncul saat data sudah diajukan

                                    </em>

                                </p>

                            @else

                                <p class="text-center text-danger">

                                    <em>

                                        Data sudah selesai diproses Legal Drafting

                                    </em>

                                </p>

                            @endif

                        </div>


                        @if($submission->status == 3)

                            <div class="card-footer">

                                <div class="row">

                                    <div class="col-md-6">

                                        <a
                                            href="{{ route('workflow.legal-drafting') }}"
                                            class="btn btn-secondary"
                                        >

                                            <i class="fas fa-arrow-left mr-1"></i>

                                            Kembali

                                        </a>

                                    </div>


                                    <div class="col-md-6 text-right">

                                        <button
                                            type="button"
                                            class="btn btn-success"
                                            onclick="simpanLegal('LANJUTKAN')"
                                        >

                                            <i class="fas fa-paper-plane mr-1"></i>

                                            Kirim Hasil Legal Drafting

                                        </button>

                                    </div>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>



                {{-- ========================================= --}}
                {{-- RIGHT COLUMN --}}
                {{-- ========================================= --}}

                <div class="col-md-4">

                    @include('contents.workflow.history')

                </div>

            </div>

        </div>

    </section>

</div>

@endsection



@section('js')

<script>


    // =========================================
    // UPDATE LABEL FILE
    // =========================================

    $('#dokumen_legal').on('change', function()
    {

        let fileName = $(this).val().split('\\').pop();


        $(this)
            .next('.custom-file-label')
            .html(fileName || 'Pilih dokumen');

    });



    // =========================================
    // SIMPAN LEGAL DRAFTING
    // =========================================

    window.simpanLegal = function(action)
    {

        let form = $('#formLegalDrafting')[0];


        // Validasi form
        if (!form.checkValidity())
        {
            form.reportValidity();

            return;
        }


        // =====================================
        // FORM DATA
        // =====================================

        let formData = new FormData(form);

        formData.append('action', action);


        // =====================================
        // OVERLAY LOADING
        // =====================================

        $('#formLegalDrafting')
            .closest('.card')
            .append(`
                <div
                    class="overlay d-flex justify-content-center align-items-center"
                    id="overlay-legal-drafting"
                >

                    <i class="fas fa-2x fa-spinner fa-spin"></i>

                </div>
            `);


        // =====================================
        // AJAX
        // =====================================

        $.ajax({

            url: "{{ route('workflow.legal-drafting.submit', $submission->id) }}",

            type: "POST",

            data: formData,

            processData: false,

            contentType: false,

            headers: {

                'X-CSRF-TOKEN': "{{ csrf_token() }}"

            },


            // =================================
            // SUCCESS
            // =================================

            success: function(response)
            {

                $('#overlay-legal-drafting').remove();


                if (response.status === 'success')
                {

                    Toast.fire({

                        icon: 'success',

                        title: response.message

                    });


                    setTimeout(function()
                    {

                        location.reload();

                    }, 700);

                }
                else
                {

                    Toast.fire({

                        icon: 'error',

                        title: response.message ||
                               'Legal drafting gagal diproses.'

                    });

                }

            },


            // =================================
            // ERROR
            // =================================

            error: function(xhr)
            {

                $('#overlay-legal-drafting').remove();


                let message =
                    'Terjadi kesalahan saat memproses data.';


                if (xhr.responseJSON)
                {

                    if (xhr.responseJSON.message)
                    {
                        message = xhr.responseJSON.message;
                    }


                    if (xhr.responseJSON.errors)
                    {

                        message = '';


                        $.each(
                            xhr.responseJSON.errors,
                            function(key, value)
                            {

                                message += value[0] + '<br>';

                            }
                        );

                    }

                }


                Toast.fire({

                    icon: 'error',

                    title: message

                });

            }

        });

    };

</script>

@endsection