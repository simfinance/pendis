@extends('layouts.main')

@section('header')

    <!-- DataTables -->
    <link rel="stylesheet"
          href="{{env('APP_URL')}}/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />

    <link rel="stylesheet"
          href="{{env('APP_URL')}}/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />

    <link rel="stylesheet"
          href="{{env('APP_URL')}}/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <style>

        /* =========================================================
           PENGAJUAN - KEMENAG STYLE
        ========================================================= */

        .pengajuan-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0,0,0,.045);
            overflow: hidden;
        }

        .pengajuan-card .card-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 18px;
            min-height: 58px;
        }

        /* =========================================================
           BUTTON
        ========================================================= */

        .btn-kemenag {
            background: #006a37;
            border-color: #006a37;
            color: #ffffff;
            border-radius: 6px;
            font-weight: 500;
            transition: all .2s ease;
        }

        .btn-kemenag:hover,
        .btn-kemenag:focus {
            background: #00552d;
            border-color: #00552d;
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(0,106,55,.20);
        }

        .btn-outline-kemenag {
            background: #ffffff;
            border: 1px solid #006a37;
            color: #006a37;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-outline-kemenag:hover {
            background: #006a37;
            color: #ffffff;
        }

        /* =========================================================
           TABLE
        ========================================================= */

        #data-pengajuan {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        #data-pengajuan thead th {
            background: #f8faf9;
            color: #475569;
            border-top: none;
            border-bottom: 1px solid #dfe7e3;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .03em;
            padding: 11px 10px;
            white-space: nowrap;
        }

        #data-pengajuan tbody td {
            border-color: #edf1ef;
            padding: 10px;
            color: #334155;
            vertical-align: middle;
        }

        #data-pengajuan tbody tr:hover {
            background: #f8fcfa;
        }

        /* =========================================================
           BADGES
        ========================================================= */

        .badge-status {
            display: inline-block;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-draft {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .badge-pengajuan {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .badge-proses {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .badge-selesai {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .badge-return {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fed7aa;
        }

        /* =========================================================
           SOP BADGE
        ========================================================= */

        .sop-badge {
            display: inline-block;
            background: #ecfdf5;
            color: #006a37;
            border: 1px solid #d1fae5;
            border-radius: 5px;
            padding: 4px 7px;
            font-size: 10px;
            font-weight: 600;
        }

        .submission-title {
            color: #1e293b;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
        }

        .submission-meta {
            color: #64748b;
            font-size: 10px;
            margin-top: 2px;
        }

        /* =========================================================
           ACTION
        ========================================================= */

        .btn-action {
            width: 30px;
            height: 30px;
            padding: 0;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-action-view {
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .btn-action-view:hover {
            color: #ffffff;
            background: #2563eb;
        }

        .btn-action-edit {
            color: #006a37;
            background: #ecfdf5;
            border: 1px solid #d1fae5;
        }

        .btn-action-edit:hover {
            color: #ffffff;
            background: #006a37;
        }

        /* =========================================================
           MODAL
        ========================================================= */

        .modal-pengajuan-content {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,.15);
        }

        .modal-pengajuan-header {
            background: linear-gradient(
                135deg,
                #064e3b 0%,
                #006a37 65%,
                #008746 100%
            );
            color: #ffffff;
            border: none;
            padding: 14px 20px;
        }

        .modal-pengajuan-header .modal-title {
            font-size: 15px;
            font-weight: 600;
        }

        .modal-pengajuan-header .close {
            color: #ffffff;
            opacity: .8;
            text-shadow: none;
        }

        .modal-pengajuan-header .close:hover {
            color: #ffffff;
            opacity: 1;
        }

        /* =========================================================
           FORM
        ========================================================= */

        .pengajuan-form-label {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .pengajuan-form-label .required {
            color: #dc2626;
        }

        .pengajuan-form-control {
            border: 1px solid #dfe5e2;
            border-radius: 6px;
            font-size: 13px;
            color: #334155;
            transition: all .2s ease;
        }

        .pengajuan-form-control:focus {
            border-color: #006a37;
            box-shadow: 0 0 0 2px rgba(0,106,55,.10);
        }

        textarea.pengajuan-form-control {
            resize: vertical;
        }

        /* =========================================================
           FORM SECTION
        ========================================================= */

        .form-section {
            background: #f8faf9;
            border: 1px solid #e5ebe8;
            border-radius: 7px;
            padding: 12px 14px;
            margin-bottom: 16px;
        }

        .form-section-title {
            color: #064e3b;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .form-section-title i {
            color: #006a37;
        }

        /* =========================================================
           SOP INFO
        ========================================================= */

        .sop-info-box {
            background: #ffffff;
            border: 1px solid #dfe7e3;
            border-left: 3px solid #006a37;
            border-radius: 6px;
            padding: 11px 12px;
            margin-top: 10px;
        }

        .sop-info-title {
            color: #064e3b;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .sop-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 10px;
        }

        .sop-meta-item {
            background: #f8faf9;
            border: 1px solid #e5ebe8;
            border-radius: 5px;
            padding: 5px 8px;
            font-size: 10px;
            color: #64748b;
        }

        .sop-meta-item strong {
            color: #334155;
        }

        .sop-warning {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 6px;
            color: #9a3412;
            padding: 8px 10px;
            font-size: 10px;
            line-height: 1.5;
        }

        /* =========================================================
           WORKFLOW PREVIEW
        ========================================================= */

        .workflow-preview {
            margin-top: 10px;
        }

        .workflow-step {
            position: relative;
            padding-left: 25px;
            padding-bottom: 10px;
        }

        .workflow-step:last-child {
            padding-bottom: 0;
        }

        .workflow-step:before {
            content: "";
            position: absolute;
            left: 6px;
            top: 13px;
            bottom: -2px;
            width: 1px;
            background: #d1d5db;
        }

        .workflow-step:last-child:before {
            display: none;
        }

        .workflow-dot {
            position: absolute;
            left: 0;
            top: 2px;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #006a37;
        }

        .workflow-role {
            color: #006a37;
            font-size: 10px;
            font-weight: 700;
        }

        .workflow-name {
            color: #334155;
            font-size: 11px;
            margin-top: 1px;
        }

        .workflow-meta {
            color: #94a3b8;
            font-size: 9px;
            margin-top: 2px;
        }

        /* =========================================================
           FILE
        ========================================================= */

        .file-help {
            color: #64748b;
            font-size: 10px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .file-list {
            margin-top: 8px;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 7px;
            background: #ffffff;
            border: 1px solid #e5ebe8;
            border-radius: 5px;
            padding: 6px 8px;
            margin-bottom: 5px;
            font-size: 10px;
            color: #475569;
        }

        .file-item i {
            color: #006a37;
        }

        /* =========================================================
           DYNAMIC DETAIL
        ========================================================= */

        #detail-sop-section {
            display: none;
        }

        .detail-required {
            color: #dc2626;
        }

        /* =========================================================
           MODAL FOOTER
        ========================================================= */

        .modal-pengajuan-footer {
            background: #f8faf9;
            border-top: 1px solid #e5ebe8;
            padding: 12px 20px;
        }

        /* =========================================================
           LOADER
        ========================================================= */

        #loader-data-pengajuan {
            border-radius: 10px;
            background: rgba(255,255,255,.75);
            z-index: 10;
        }

        #loader-data-pengajuan i {
            color: #006a37 !important;
        }

        /* =========================================================
           BREADCRUMB
        ========================================================= */

        .pengajuan-breadcrumb a {
            color: #64748b;
        }

        .pengajuan-breadcrumb .active {
            color: #006a37;
        }

        /* =========================================================
           EMPTY
        ========================================================= */

        .empty-state {
            padding: 35px 20px;
            text-align: center;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 30px;
            margin-bottom: 10px;
            color: #cbd5e1;
        }

        .empty-state-title {
            color: #475569;
            font-size: 13px;
            font-weight: 600;
        }

        .empty-state-text {
            font-size: 11px;
            margin-top: 3px;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 768px) {

            .modal-dialog {
                margin: .5rem;
            }

            .modal-body {
                padding: 15px !important;
            }

        }

    </style>

@endsection


@section('content')

<div class="content-wrapper">

    <!-- =========================================================
         CONTENT HEADER
    ========================================================= -->

    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-3 align-items-center">

                <div class="col-sm-6">

                    <h1 class="m-0 font-weight-bold text-dark">
                        {{$title}}
                    </h1>

                </div>

                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0 pengajuan-breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="#">
                                Workflow
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            {{$title}}
                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
         MAIN CONTENT
    ========================================================= -->

    <div class="content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-12">

                    <div class="card pengajuan-card">

                        <!-- =================================================
                             LOADER
                        ================================================== -->

                        <div class="overlay"
                             id="loader-data-pengajuan"
                             style="display:none;">

                            <i class="fas fa-2x fa-spinner fa-spin"></i>

                        </div>


                        <!-- =================================================
                             HEADER
                        ================================================== -->

                        <div class="card-header">

                            <div class="d-flex justify-content-between align-items-center">

                                <div>

                                    <div style="font-size:13px;font-weight:600;color:#1e293b;">
                                        Daftar Pengajuan
                                    </div>

                                    <div style="font-size:10px;color:#94a3b8;">
                                        Kelola draft dan pengajuan layanan berdasarkan SOP
                                    </div>

                                </div>

                                <button type="button"
                                        class="btn btn-kemenag "
                                        onclick="openCreateModal()">

                                    <i class="fas fa-plus mr-1"></i>

                                    Pengajuan Baru

                                </button>

                            </div>

                        </div>


                        <!-- =================================================
                             BODY
                        ================================================== -->

                        <div class="card-body">

                            <div class="table-responsive">

                                <table id="data-pengajuan"
                                       class="table table-hover text-sm"
                                       style="width:100%;">

                                    <thead>

                                        <tr>

                                            <th class="text-center"
                                                style="width:45px;">
                                                No
                                            </th>

                                            <th>
                                                Tracking
                                            </th>

                                            <th>
                                                Jenis SOP/Jenis Layanan
                                            </th>

                                            <th>
                                                Judul / Detail
                                            </th>

                                            <th>
                                                Pengusul
                                            </th>

                                            <th class="text-center">
                                                Tanggal
                                            </th>

                                            <th class="text-center">
                                                Status
                                            </th>

                                            <th class="text-center"
                                                style="width:95px;">
                                                Aksi
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody></tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =============================================================
     MODAL PENGAJUAN
============================================================= -->

<div class="modal fade"
     id="modal-pengajuan"
     tabindex="-1"
     role="dialog"
     aria-hidden="true"
     data-backdrop="static">

    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">

        <div class="modal-content modal-pengajuan-content">


            <!-- =================================================
                 HEADER
            ================================================== -->

            <div class="modal-header modal-pengajuan-header">

                <h5 class="modal-title"
                    id="modal-pengajuan-title">

                    <i class="fas fa-file-signature mr-2"></i>

                    Pengajuan Baru

                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close"
                        onclick="resetForm()">

                    <span aria-hidden="true">
                        &times;
                    </span>

                </button>

            </div>


            <!-- =================================================
                 BODY
            ================================================== -->

            <div class="modal-body p-4">

                <form id="form-pengajuan"
                      enctype="multipart/form-data">

                    <input type="hidden"
                           id="id"
                           name="id">


                    <!-- =================================================
                         INFORMASI PENGAJUAN
                    ================================================= -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-file-alt"></i>

                            Informasi Pengajuan

                        </div>


                        <div class="row">

                            <!-- JENIS SOP/Jenis Layanan -->

                            <div class="col-md-6 form-group">

                                <label for="sop_id"
                                       class="pengajuan-form-label">

                                    Jenis SOP/Jenis Layanan

                                    <span class="required">*</span>

                                </label>

                                <select id="sop_id"
                                        name="sop_id"
                                        class="form-control form-control-sm pengajuan-form-control"
                                        onchange="changeSop()"
                                        required>

                                    <option value="">
                                        Pilih Jenis SOP/Jenis Layanan
                                    </option>

                                </select>

                            </div>


                            <!-- JUDUL -->

                            <div class="col-md-6 form-group">

                                <label for="judul"
                                       class="pengajuan-form-label">

                                    Judul Pengajuan

                                    <span class="required">*</span>

                                </label>

                                <input type="text"
                                       id="judul"
                                       name="judul"
                                       class="form-control form-control-sm pengajuan-form-control"
                                       placeholder="Judul pengajuan"
                                       required>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         IDENTITAS PENGUSUL
                    ================================================== -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-user"></i>

                            Identitas Pengusul

                        </div>


                        <div class="row">

                            <div class="col-md-4 form-group">

                                <label for="nama_pengusul"
                                       class="pengajuan-form-label">

                                    Nama Pengusul

                                    <span class="required">*</span>

                                </label>

                                <input type="text"
                                       id="nama_pengusul"
                                       name="nama_pengusul"
                                       class="form-control form-control-sm pengajuan-form-control"
                                       placeholder="Nama lengkap"
                                       required>

                            </div>


                            <div class="col-md-4 form-group">

                                <label for="nip"
                                       class="pengajuan-form-label">

                                    NIP

                                </label>

                                <input type="text"
                                       id="nip"
                                       name="nip"
                                       class="form-control form-control-sm pengajuan-form-control"
                                       placeholder="NIP">

                            </div>


                            <div class="col-md-4 form-group">

                                <label for="unit_kerja"
                                       class="pengajuan-form-label">

                                    Unit Kerja / Satker Asal

                                    <span class="required">*</span>

                                </label>

                                <input type="text"
                                       id="unit_kerja"
                                       name="unit_kerja"
                                       class="form-control form-control-sm pengajuan-form-control"
                                       placeholder="Kanwil / PTKIN / Direktorat / Eselon I"
                                       required>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         SURAT & TANGGAL
                    ================================================== -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-calendar-alt"></i>

                            Surat & Tanggal Pengajuan

                        </div>


                        <div class="row">

                            <div class="col-md-6 form-group">

                                <label for="nomor_surat"
                                       class="pengajuan-form-label">

                                    Nomor Surat Usulan

                                </label>

                                <input type="text"
                                       id="nomor_surat"
                                       name="nomor_surat"
                                       class="form-control form-control-sm pengajuan-form-control"
                                       placeholder="B-xxx/xx/2026">

                            </div>


                            <div class="col-md-6 form-group">

                                <label for="tanggal_pengajuan"
                                       class="pengajuan-form-label">

                                    Tanggal Pengajuan

                                    <span class="required">*</span>

                                </label>

                                <input type="date"
                                       id="tanggal_pengajuan"
                                       name="tanggal_pengajuan"
                                       class="form-control form-control-sm pengajuan-form-control"
                                       required>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         DETAIL DINAMIS SESUAI SOP
                    ================================================== -->

                    <div class="form-section"
                         id="detail-sop-section">

                        <div class="form-section-title">

                            <i class="fas fa-list-alt"></i>

                            Detail Spesifik SOP

                        </div>


                        <div id="detail-sop-container"></div>

                    </div>


                    <!-- =================================================
                         DOKUMEN
                    ================================================== -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-paperclip"></i>

                            Dokumen Pendukung

                        </div>


                        <div class="form-group">

                            <label for="dokumen"
                                   class="pengajuan-form-label">

                                Berkas Pendukung

                                <span class="required">*</span>

                            </label>

                            <input type="file"
                                   id="dokumen"
                                   name="dokumen[]"
                                   class="form-control form-control-sm pengajuan-form-control"
                                   multiple
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                            <div class="file-help">

                                <i class="fas fa-info-circle mr-1"></i>

                                Dapat memilih beberapa dokumen.
                                Maksimal 10 MB untuk setiap file.

                            </div>

                            <div id="file-preview"
                                 class="file-list"></div>

                        </div>

                    </div>


                    <!-- =================================================
                         CATATAN
                    ================================================== -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-comment-alt"></i>

                            Catatan Tambahan

                        </div>


                        <div class="form-group mb-0">

                            <label for="catatan"
                                   class="pengajuan-form-label">

                                Catatan

                            </label>

                            <textarea id="catatan"
                                      name="catatan"
                                      rows="4"
                                      class="form-control form-control-sm pengajuan-form-control"
                                      placeholder="Catatan tambahan untuk pengajuan"></textarea>

                        </div>

                    </div>


                    <!-- =================================================
                         RINGKASAN SOP
                    ================================================== -->

                    <div class="form-section mb-0">

                        <div class="form-section-title">

                            <i class="fas fa-route"></i>

                            Ringkasan Workflow SOP

                        </div>


                        <div id="sop-summary">

                            <div class="text-muted"
                                 style="font-size:11px;">

                                Pilih jenis SOP/Jenis Layanan untuk melihat workflow,
                                SLA dan output proses.

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            <!-- =================================================
                 FOOTER
            ================================================== -->

            <div class="modal-footer modal-pengajuan-footer">

                <button type="button"
                        class="btn btn-secondary  px-3"
                        data-dismiss="modal"
                        onclick="resetForm()">

                    <i class="fas fa-times mr-1"></i>

                    Batal

                </button>


                <button type="button"
                        class="btn btn-outline-kemenag  px-3"
                        onclick="submitPengajuan(1)">

                    <i class="fas fa-save mr-1"></i>

                    Simpan Draft

                </button>


                <button type="button"
                        class="btn btn-kemenag  px-4"
                        onclick="submitPengajuan(2)">

                    <i class="fas fa-paper-plane mr-1"></i>

                    Kirim Pengajuan

                </button>

            </div>

        </div>

    </div>

</div>

@endsection


@section('footer')

    <!-- DataTables & Plugins -->

    <script src="{{env('APP_URL')}}/backend/plugins/datatables/jquery.dataTables.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/jszip/jszip.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/pdfmake/pdfmake.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/pdfmake/vfs_fonts.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.html5.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.print.min.js"></script>

    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

@endsection


@section('js')

<script>

    /* =========================================================
       DATA SOP
    ========================================================= */

    var SOP_DATA = {!! json_encode($sop_data ?? []) !!};


    /* =========================================================
       DOCUMENT READY
    ========================================================= */

    $(function() {

        initSopSelect();

        $('#tanggal_pengajuan')
            .val(new Date().toISOString().slice(0, 10));

        $('#dokumen').on('change', previewFiles);

        loadDataPengajuan();

    });


    /* =========================================================
       INIT SOP SELECT
    ========================================================= */

    function initSopSelect()
    {

        var select = $('#sop_id');

        select.empty();

        select.append(
            '<option value="">Pilih Jenis SOP/Jenis Layanan</option>'
        );


        /*
         * Jika controller mengirim $sop_data,
         * gunakan data tersebut.
         *
         * Jika belum ada data dari controller,
         * fallback ke 5 SOP blueprint.
         */

        if(Array.isArray(SOP_DATA) && SOP_DATA.length > 0)
        {

            $.each(SOP_DATA, function(index, sop) {

                select.append(

                    $('<option>', {
                        value: sop.id,
                        text:
                            (sop.kode ? sop.kode + ' - ' : '') +
                            (sop.nama_sop || sop.nama || '-')
                    })

                );

            });

        }
        else
        {

            select.append(
                '<option value="mutasi-pustakawan">Mutasi Jabatan Fungsional Pustakawan</option>'
            );

            select.append(
                '<option value="mutasi-penerjemah">Mutasi Jabatan Fungsional Penerjemah</option>'
            );

            select.append(
                '<option value="ortaker-ptkin">Pengusulan Perubahan Ortaker PTKIN</option>'
            );

            select.append(
                '<option value="telaah-mou">Telaah Nota Kesepahaman (MoU) & PKS</option>'
            );

            select.append(
                '<option value="penyusunan-mou">Penyusunan Nota Kesepahaman (MoU)</option>'
            );

        }

    }


    /* =========================================================
       OPEN CREATE
    ========================================================= */

    function openCreateModal()
    {

        resetForm();

        $('#modal-pengajuan-title').html(
            '<i class="fas fa-file-signature mr-2"></i>' +
            ' Pengajuan Baru'
        );

        $('#modal-pengajuan').modal('show');

    }


    /* =========================================================
       CHANGE SOP
    ========================================================= */

    function changeSop()
    {

        var value = $('#sop_id').val();

        if(!value)
        {

            $('#detail-sop-section').hide();

            $('#detail-sop-container').html('');

            $('#sop-summary').html(
                '<div class="text-muted" style="font-size:11px;">' +
                'Pilih jenis SOP/Jenis Layanan untuk melihat workflow, SLA dan output proses.' +
                '</div>'
            );

            return;

        }


        var sop = getSop(value);


        if(!sop)
        {
            return;
        }


        renderDynamicDetail(sop);

        renderSopSummary(sop);

    }


    /* =========================================================
       GET SOP
    ========================================================= */

    function getSop(value)
    {

        if(Array.isArray(SOP_DATA))
        {

            var found = SOP_DATA.find(function(item) {

                return String(item.id) === String(value);

            });

            if(found)
            {
                return found;
            }

        }


        /*
         * Fallback blueprint.
         */

        var fallback = {

            'mutasi-pustakawan': {

                id: 'mutasi-pustakawan',

                nama_sop:
                    'Mutasi Jabatan Fungsional Pustakawan',

                nomor_sop:
                    '4758/KP/6/2026',

                output_sop:
                    'Surat Rekomendasi Mutasi',

                sla_menit: 165,

                sla_hari: 2,

                role_awal: 'Pengusul',

                detail_label:
                    'Nama & Jabatan Fungsional Pegawai yang Dimutasi',

                warning:
                    'Apabila mutasi tidak dilaksanakan atau terlambat, berpotensi menghambat penataan kebutuhan pustakawan dan menimbulkan masalah administrasi kepegawaian.'

            },


            'mutasi-penerjemah': {

                id: 'mutasi-penerjemah',

                nama_sop:
                    'Mutasi Jabatan Fungsional Penerjemah',

                nomor_sop:
                    '4759/KP/6/2026',

                output_sop:
                    'Surat Rekomendasi Mutasi',

                sla_menit: 165,

                sla_hari: 2,

                role_awal: 'Pengusul',

                detail_label:
                    'Nama & Jabatan Fungsional Pegawai yang Dimutasi',

                warning:
                    'Apabila tidak dilaksanakan atau terlambat, berpotensi menghambat penataan kebutuhan penerjemah dan menimbulkan masalah administrasi kepegawaian.'

            },


            'ortaker-ptkin': {

                id: 'ortaker-ptkin',

                nama_sop:
                    'Pengusulan Perubahan Ortaker PTKIN',

                detail_label:
                    'Unit/Struktur yang Diusulkan Diubah',

                role_awal:
                    'Pengusul'

            },


            'telaah-mou': {

                id: 'telaah-mou',

                nama_sop:
                    'Telaah Nota Kesepahaman (MoU) & PKS',

                detail_label:
                    'Nama Pemohon/Pengusul Kerja Sama',

                role_awal:
                    'Pengusul'

            },


            'penyusunan-mou': {

                id: 'penyusunan-mou',

                nama_sop:
                    'Penyusunan Nota Kesepahaman (MoU)',

                detail_label:
                    'Nama Pemohon/Pengusul',

                role_awal:
                    'Sekretaris Ditjen',

                output_sop:
                    'Dokumen MoU Baru',

                sla_menit: 550,

                sla_hari: 0

            }

        };


        return fallback[value] || null;

    }


    /* =========================================================
       DYNAMIC DETAIL
    ========================================================= */

    function renderDynamicDetail(sop)
    {

        var label = sop.detail_label;


        /*
         * Untuk data dari master_sop,
         * fallback nama berdasarkan nama SOP.
         */

        if(!label)
        {

            var nama = (
                sop.nama_sop ||
                sop.nama ||
                ''
            ).toLowerCase();


            if(nama.indexOf('pustakawan') >= 0)
            {
                label =
                    'Nama & Jabatan Fungsional Pegawai yang Dimutasi';
            }
            else if(nama.indexOf('penerjemah') >= 0)
            {
                label =
                    'Nama & Jabatan Fungsional Pegawai yang Dimutasi';
            }
            else if(nama.indexOf('ortaker') >= 0)
            {
                label =
                    'Unit/Struktur yang Diusulkan Diubah';
            }
            else if(nama.indexOf('telaah') >= 0)
            {
                label =
                    'Nama Pemohon/Pengusul Kerja Sama';
            }
            else if(nama.indexOf('penyusunan') >= 0)
            {
                label =
                    'Nama Pemohon/Pengusul';
            }
            else
            {
                label =
                    'Detail Spesifik Pengajuan';
            }

        }


        var html = '';


        html +=
            '<div class="row">';


        html +=
            '<div class="col-md-12 form-group mb-0">';

        html +=
            '<label class="pengajuan-form-label" for="detail_spesifik">' +
            label +
            ' <span class="required">*</span>' +
            '</label>';

        html +=
            '<textarea ' +
            'id="detail_spesifik" ' +
            'name="detail_spesifik" ' +
            'rows="3" ' +
            'class="form-control form-control-sm pengajuan-form-control" ' +
            'placeholder="Isi ' + label.toLowerCase() + '" ' +
            'required></textarea>';

        html +=
            '</div>';


        html +=
            '</div>';


        $('#detail-sop-container').html(html);

        $('#detail-sop-section').show();

    }


    /* =========================================================
       RENDER SOP SUMMARY
    ========================================================= */

    function renderSopSummary(sop)
    {

        var nama =
            sop.nama_sop ||
            sop.nama ||
            '-';


        var nomor =
            sop.nomor_sop ||
            sop.nomor ||
            '-';


        var output =
            sop.output_sop ||
            sop.output ||
            '-';


        var sla = '-';


        if(sop.sla_hari && parseInt(sop.sla_hari) > 0)
        {

            sla =
                sop.sla_hari +
                ' hari';

        }
        else if(sop.sla_menit)
        {

            sla =
                formatDuration(
                    parseInt(sop.sla_menit)
                );

        }


        var html = '';


        html +=
            '<div class="sop-info-box">';


        html +=
            '<div class="sop-info-title">' +
            '<i class="fas fa-check-circle mr-1"></i>' +
            nama +
            '</div>';


        html +=
            '<div class="sop-meta">';


        html +=
            '<div class="sop-meta-item">' +
            'No. SOP: <strong>' +
            nomor +
            '</strong>' +
            '</div>';


        html +=
            '<div class="sop-meta-item">' +
            'SLA: <strong>' +
            sla +
            '</strong>' +
            '</div>';


        html +=
            '<div class="sop-meta-item">' +
            'Output: <strong>' +
            output +
            '</strong>' +
            '</div>';


        html +=
            '</div>';


        /*
         * Workflow dari master_sop_step.
         */

        var steps =
            sop.steps ||
            sop.workflow ||
            sop.step ||
            [];


        if(Array.isArray(steps) && steps.length > 0)
        {

            html +=
                '<div class="workflow-preview">';


            $.each(steps, function(index, step) {

                var role =
                    step.role ||
                    '-';


                var namaStep =
                    step.nama_step ||
                    step.nama ||
                    '-';


                var waktu =
                    step.sla_menit ||
                    step.waktu ||
                    0;


                var tipe =
                    step.tipe ||
                    'NORMAL';


                html +=
                    '<div class="workflow-step">';


                html +=
                    '<span class="workflow-dot"></span>';


                html +=
                    '<div class="workflow-role">' +
                    'Step ' +
                    (index + 1) +
                    ' · ' +
                    role +
                    '</div>';


                html +=
                    '<div class="workflow-name">' +
                    namaStep +
                    '</div>';


                html +=
                    '<div class="workflow-meta">' +
                    formatDuration(parseInt(waktu || 0)) +
                    ' · ' +
                    tipe +
                    '</div>';


                html +=
                    '</div>';

            });


            html +=
                '</div>';

        }


        if(sop.warning || sop.peringatan)
        {

            html +=
                '<div class="sop-warning mt-2">' +
                '<i class="fas fa-exclamation-triangle mr-1"></i>' +
                (sop.warning || sop.peringatan) +
                '</div>';

        }


        html +=
            '</div>';


        $('#sop-summary').html(html);

    }


    /* =========================================================
       FORMAT DURATION
    ========================================================= */

    function formatDuration(minutes)
    {

        minutes = parseInt(minutes || 0);


        if(minutes <= 0)
        {
            return '-';
        }


        if(minutes >= 1440)
        {

            var hari =
                Math.floor(minutes / 1440);

            var sisa =
                minutes % 1440;


            if(sisa > 0)
            {

                return hari +
                    ' hari ' +
                    Math.floor(sisa / 60) +
                    ' jam';

            }


            return hari + ' hari';

        }


        if(minutes >= 60)
        {

            var jam =
                Math.floor(minutes / 60);

            var menit =
                minutes % 60;


            if(menit > 0)
            {

                return jam +
                    ' jam ' +
                    menit +
                    ' menit';

            }


            return jam + ' jam';

        }


        return minutes + ' menit';

    }


    /* =========================================================
       FILE PREVIEW
    ========================================================= */

    function previewFiles()
    {

        var files =
            $('#dokumen')[0].files;


        var container =
            $('#file-preview');


        container.html('');


        if(!files || files.length === 0)
        {
            return;
        }


        $.each(files, function(index, file) {

            var sizeMb =
                file.size /
                1024 /
                1024;


            var icon =
                'fa-file';


            if(file.type.indexOf('pdf') >= 0)
            {
                icon = 'fa-file-pdf';
            }
            else if(
                file.type.indexOf('word') >= 0 ||
                file.name.match(/\.docx?$/i)
            )
            {
                icon = 'fa-file-word';
            }
            else if(
                file.type.indexOf('excel') >= 0 ||
                file.name.match(/\.xlsx?$/i)
            )
            {
                icon = 'fa-file-excel';
            }


            var html =
                '<div class="file-item">' +

                '<i class="fas ' +
                icon +
                '"></i>' +

                '<span>' +
                $('<div>').text(file.name).html() +
                '</span>' +

                '<span class="ml-auto text-muted">' +
                sizeMb.toFixed(2) +
                ' MB' +
                '</span>' +

                '</div>';


            container.append(html);

        });

    }


    /* =========================================================
       VALIDATE FILE
    ========================================================= */

    function validateFiles()
    {

        var files =
            $('#dokumen')[0].files;


        for(var i = 0; i < files.length; i++)
        {

            var file =
                files[i];


            var sizeMb =
                file.size /
                1024 /
                1024;


            if(sizeMb > 10)
            {

                Toast.fire({

                    icon: 'error',

                    title:
                        'File "' +
                        file.name +
                        '" melebihi 10 MB.'

                });


                return false;

            }

        }


        return true;

    }


    /* =========================================================
       LOAD DATA PENGAJUAN
    ========================================================= */

    function loadDataPengajuan()
    {

        $('#loader-data-pengajuan').show();


        $.post(
            '{{ route('workflow.data-pengajuan') }}',
            {
                _token: '{{csrf_token()}}'
            },
            function(e) {

                var data =
                    Array.isArray(e)
                    ? e
                    : (e.data || []);


                if(
                    $.fn.DataTable.isDataTable(
                        '#data-pengajuan'
                    )
                )
                {

                    $('#data-pengajuan')
                        .DataTable()
                        .destroy();

                }


                $('#data-pengajuan').DataTable({

                    data: data,

                    paging: true,

                    lengthChange: true,

                    searching: true,

                    ordering: true,

                    info: true,

                    autoWidth: false,

                    responsive: true,

                    columns: [

                        {
                            data: null,

                            className:
                                'text-center align-middle',

                            render:
                                function(
                                    data,
                                    type,
                                    row,
                                    meta
                                ) {

                                    return meta.row + 1;

                                }

                        },


                        {
                            data: 'tracking',

                            className:
                                'align-middle',

                            render:
                                function(data) {

                                    return data
                                        ? '<span class="sop-badge">' +
                                          data +
                                          '</span>'
                                        : '-';

                                }

                        },


                        {
                            data: 'nama_sop',

                            className:
                                'align-middle',

                            render:
                                function(data, type, row) {

                                    var nama =
                                        data ||
                                        row.sop_name ||
                                        row.jenis_sop ||
                                        '-';


                                    return (
                                        '<div class="submission-title">' +
                                        nama +
                                        '</div>'
                                    );

                                }

                        },


                        {
                            data: 'judul',

                            className:
                                'align-middle',

                            render:
                                function(data, type, row) {

                                    var judul =
                                        data ||
                                        row.nama_mitra ||
                                        '-';


                                    var detail =
                                        row.detail_spesifik ||
                                        '';


                                    return (
                                        '<div class="submission-title">' +
                                        $('<div>')
                                            .text(judul)
                                            .html() +
                                        '</div>' +

                                        (
                                            detail
                                            ? '<div class="submission-meta">' +
                                              $('<div>')
                                                .text(detail)
                                                .html() +
                                              '</div>'
                                            : ''
                                        )
                                    );

                                }

                        },


                        {
                            data: 'nama_pengusul',

                            className:
                                'align-middle',

                            render:
                                function(data, type, row) {

                                    var nama =
                                        data ||
                                        row.created_by_name ||
                                        '-';


                                    var unit =
                                        row.unit_kerja ||
                                        row.unit_pemohon ||
                                        '';


                                    return (
                                        '<div class="submission-title">' +
                                        $('<div>')
                                            .text(nama)
                                            .html() +
                                        '</div>' +

                                        (
                                            unit
                                            ? '<div class="submission-meta">' +
                                              $('<div>')
                                                .text(unit)
                                                .html() +
                                              '</div>'
                                            : ''
                                        )
                                    );

                                }

                        },


                        {
                            data: 'tanggal_pengajuan',

                            className:
                                'text-center align-middle',

                            render:
                                function(data) {

                                    return data || '-';

                                }

                        },


                        {
                            data: 'status_style',

                            className:
                                'text-center align-middle',

                            render:
                                function(data, type, row) {

                                    if(data)
                                    {
                                        return data;
                                    }


                                    return statusStyle(
                                        row.status
                                    );

                                }

                        },


                        {
                            data: 'btn',

                            className:
                                'text-center align-middle',

                            render:
                                function(data, type, row) {

                                    if(data)
                                    {
                                        return data;
                                    }


                                    var html = '';


                                    if(row.id)
                                    {

                                        html +=
                                            '<a href="' +
                                            '{{ route('workflow.detail-pengajuan', ':id') }}'
                                                .replace(
                                                    ':id',
                                                    row.id
                                                ) +
                                            '" ' +
                                            'class="btn btn-action btn-action-view mr-1" ' +
                                            'title="Lihat Detail">' +

                                            '<i class="fas fa-eye"></i>' +

                                            '</a>';


                                        /*
                                         * Draft masih bisa diedit.
                                         */

                                        if(
                                            String(row.status) === '1'
                                        )
                                        {

                                            html +=
                                                '<button type="button" ' +
                                                'class="btn btn-action btn-action-edit" ' +
                                                'title="Edit" ' +
                                                'onclick=\'editPengajuan(' +
                                                JSON.stringify(row).replace(
                                                    /'/g,
                                                    '&#39;'
                                                ) +
                                                ')\'>';

                                            html +=
                                                '<i class="fas fa-edit"></i>';

                                            html +=
                                                '</button>';

                                        }

                                    }


                                    return html || '-';

                                }

                        }

                    ],

                    buttons: [
                        'csv',
                        'excel',
                        'pdf',
                        'print'
                    ]

                })
                .buttons()
                .container()
                .appendTo(
                    '#data-pengajuan_wrapper .col-md-6:eq(0)'
                );


                $('#loader-data-pengajuan').hide();

            }

        ).fail(function(xhr) {

            $('#loader-data-pengajuan').hide();


            var msg =
                (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                )
                ? xhr.responseJSON.message
                : 'Gagal memuat data pengajuan.';


            Toast.fire({

                icon: 'error',

                title: msg

            });

        });

    }


    /* =========================================================
       STATUS STYLE
    ========================================================= */

    function statusStyle(status)
    {

        status =
            String(status);


        var cls =
            'badge-status badge-draft';


        var text =
            'Draft';


        if(status === '2')
        {

            cls =
                'badge-status badge-pengajuan';

            text =
                'Diajukan';

        }
        else if(
            status === '3' ||
            status === '4' ||
            status === '5' ||
            status === '6'
        )
        {

            cls =
                'badge-status badge-proses';

            text =
                'Dalam Proses';

        }
        else if(status === '7')
        {

            cls =
                'badge-status badge-selesai';

            text =
                'Selesai';

        }
        else if(status === '8')
        {

            cls =
                'badge-status badge-return';

            text =
                'Perlu Revisi';

        }


        return (
            '<span class="' +
            cls +
            '">' +
            text +
            '</span>'
        );

    }


    /* =========================================================
       SUBMIT PENGAJUAN
       
       status 1 = DRAFT
       status 2 = DIAJUKAN
    ========================================================= */

    function submitPengajuan(status)
    {

        /*
         * Validasi HTML5.
         */

        var form =
            $('#form-pengajuan')[0];


        if(status === 2)
        {

            if(!form.checkValidity())
            {

                form.reportValidity();

                return;

            }

        }


        if(!validateFiles())
        {
            return;
        }


        /*
         * Konfirmasi sebelum KIRIM.
         */

        if(status === 2)
        {

            Swal.fire({

                title: 'Kirim pengajuan?',

                text:
                    'Setelah dikirim, pengajuan masuk ke proses workflow dan tidak lagi berstatus draft.',

                icon: 'question',

                showCancelButton: true,

                confirmButtonText:
                    'Ya, Kirim Pengajuan',

                cancelButtonText:
                    'Batal',

                reverseButtons: true

            }).then(function(result) {

                if(result.isConfirmed)
                {

                    processSubmitPengajuan(
                        status
                    );

                }

            });

        }
        else
        {

            processSubmitPengajuan(
                status
            );

        }

    }


    /* =========================================================
       PROCESS SUBMIT
    ========================================================= */

    function processSubmitPengajuan(status)
    {

        $('#loader-data-pengajuan').show();


        var formData =
            new FormData(
                $('#form-pengajuan')[0]
            );


        formData.append(
            'status',
            status
        );


        formData.append(
            '_token',
            '{{csrf_token()}}'
        );


        $.ajax({

            url:
                '{{ route('workflow.submit-pengajuan') }}',

            type:
                'POST',

            data:
                formData,

            processData:
                false,

            contentType:
                false,

            success:
                function(e) {

                    if(e.status === 'success')
                    {

                        Toast.fire({

                            icon: 'success',

                            title:
                                e.message ||
                                (
                                    status === 1
                                    ? 'Draft berhasil disimpan.'
                                    : 'Pengajuan berhasil dikirim.'
                                )

                        });


                        $('#modal-pengajuan')
                            .modal('hide');


                        resetForm();

                        loadDataPengajuan();

                    }
                    else
                    {

                        Toast.fire({

                            icon: 'error',

                            title:
                                e.message ||
                                'Data gagal diproses.'

                        });


                        $('#loader-data-pengajuan')
                            .hide();

                    }

                },

            error:
                function(xhr) {

                    $('#loader-data-pengajuan')
                        .hide();


                    var msg =
                        (
                            xhr.responseJSON &&
                            xhr.responseJSON.message
                        )
                        ? xhr.responseJSON.message
                        : 'Terjadi kesalahan saat menyimpan pengajuan.';


                    Toast.fire({

                        icon: 'error',

                        title: msg

                    });

                }

        });

    }


    /* =========================================================
       EDIT PENGAJUAN
    ========================================================= */

    function editPengajuan(data)
    {

        /*
         * Hanya draft yang boleh diedit.
         */

        if(
            String(data.status) !== '1'
        )
        {

            Toast.fire({

                icon: 'warning',

                title:
                    'Pengajuan yang sudah dikirim tidak dapat diedit.'

            });

            return;

        }


        $('#id').val(
            data.id || ''
        );


        $('#sop_id').val(
            data.sop_id ||
            data.jenis_sop_id ||
            ''
        );


        $('#judul').val(
            data.judul || ''
        );


        $('#nama_pengusul').val(
            data.nama_pengusul || ''
        );


        $('#nip').val(
            data.nip || ''
        );


        $('#unit_kerja').val(
            data.unit_kerja ||
            data.unit_pemohon ||
            ''
        );


        $('#nomor_surat').val(
            data.nomor_surat ||
            ''
        );


        $('#tanggal_pengajuan').val(
            data.tanggal_pengajuan ||
            ''
        );


        $('#catatan').val(
            data.catatan ||
            ''
        );


        changeSop();


        setTimeout(function() {

            $('#detail_spesifik').val(
                data.detail_spesifik ||
                ''
            );

        }, 100);


        $('#modal-pengajuan-title').html(

            '<i class="fas fa-edit mr-2"></i>' +

            ' Edit Draft Pengajuan'

        );


        $('#modal-pengajuan').modal('show');

    }


    /* =========================================================
       RESET FORM
    ========================================================= */

    function resetForm()
    {

        $('#form-pengajuan')[0].reset();


        $('#id').val('');


        $('#tanggal_pengajuan')
            .val(
                new Date()
                    .toISOString()
                    .slice(0,10)
            );


        $('#detail-sop-section')
            .hide();


        $('#detail-sop-container')
            .html('');


        $('#sop-summary').html(

            '<div class="text-muted" style="font-size:11px;">' +

            'Pilih jenis SOP/Jenis Layanan untuk melihat workflow, SLA dan output proses.' +

            '</div>'

        );


        $('#file-preview')
            .html('');


        $('#modal-pengajuan-title').html(

            '<i class="fas fa-file-signature mr-2"></i>' +

            ' Pengajuan Baru'

        );

    }

</script>

@endsection