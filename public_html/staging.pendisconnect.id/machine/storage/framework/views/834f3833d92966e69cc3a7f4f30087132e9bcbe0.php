

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <style>
        /* =========================================================
           MASTER SOP - CLEAN KEMENAG STYLE
        ========================================================= */

        .master-sop-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);
            overflow: hidden;
        }

        .master-sop-card .card-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 18px;
            min-height: 58px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }


        /* =========================================================
           PREMIUM BUTTON TAMBAH SOP
        ========================================================= */

        .btn-tambah-sop {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            min-width: 132px;
            height: 38px;

            padding: 0 17px;

            border: 1px solid #00552d !important;
            border-radius: 7px !important;

            background: linear-gradient(
                135deg,
                #064e3b 0%,
                #006a37 55%,
                #008746 100%
            ) !important;

            color: #ffffff !important;

            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.01em;

            box-shadow:
                0 3px 8px rgba(0, 106, 55, 0.18),
                inset 0 1px 0 rgba(255,255,255,0.10);

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                filter 0.2s ease;

            overflow: hidden;
        }


        /* Shine effect */

        .btn-tambah-sop::before {
            content: "";
            position: absolute;

            top: 0;
            left: -120%;

            width: 70%;
            height: 100%;

            background: linear-gradient(
                90deg,
                transparent,
                rgba(255,255,255,0.18),
                transparent
            );

            transform: skewX(-20deg);

            transition: left 0.5s ease;
        }


        .btn-tambah-sop:hover::before {
            left: 140%;
        }


        .btn-tambah-sop:hover {
            color: #ffffff !important;

            transform: translateY(-1px);

            filter: brightness(1.04);

            box-shadow:
                0 6px 14px rgba(0, 106, 55, 0.24),
                inset 0 1px 0 rgba(255,255,255,0.12);
        }


        .btn-tambah-sop:active {
            transform: translateY(0);

            box-shadow:
                0 2px 5px rgba(0, 106, 55, 0.18);
        }


        .btn-tambah-sop:focus {
            color: #ffffff !important;

            outline: none !important;

            box-shadow:
                0 0 0 3px rgba(0, 106, 55, 0.12),
                0 4px 10px rgba(0, 106, 55, 0.20);
        }


        .btn-tambah-sop .btn-icon {
            width: 22px;
            height: 22px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 5px;

            background: rgba(255,255,255,0.14);

            font-size: 11px;

            transition: transform 0.2s ease,
                        background 0.2s ease;
        }


        .btn-tambah-sop:hover .btn-icon {
            transform: rotate(90deg);

            background: rgba(255,255,255,0.20);
        }


        /* =========================================================
           OLD BUTTON COMPATIBILITY
        ========================================================= */

        .btn-kemenag {
            background: #006a37;
            border-color: #006a37;
            color: #ffffff;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s ease;
            height: 38px;
        }

        .btn-kemenag:hover,
        .btn-kemenag:focus {
            background: #00552d;
            border-color: #00552d;
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(0, 106, 55, 0.20);
        }


        /* =========================================================
           TABLE
        ========================================================= */

        #data-sop {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        #data-sop thead th {
            background: #f8faf9;
            color: #475569;
            border-top: none;
            border-bottom: 1px solid #dfe7e3;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 11px 10px;
            white-space: nowrap;
        }

        #data-sop tbody td {
            border-color: #edf1ef;
            padding: 10px;
            color: #334155;
            vertical-align: middle;
        }

        #data-sop tbody tr:hover {
            background: #f8fcfa;
        }


        /* =========================================================
           CODE
        ========================================================= */

        .sop-code {
            display: inline-block;
            background: #ecfdf5;
            color: #006a37;
            border: 1px solid #d1fae5;
            border-radius: 5px;
            padding: 3px 7px;
            font-size: 11px;
            font-weight: 600;
        }


        /* =========================================================
           SOP NAME
        ========================================================= */

        .sop-name {
            color: #1e293b;
            font-weight: 600;
            line-height: 1.4;
        }

        .sop-number {
            color: #64748b;
            font-size: 12px;
        }


        /* =========================================================
           SLA
        ========================================================= */

        .sop-sla {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #475569;
            font-size: 12px;
            white-space: nowrap;
        }

        .sop-sla i {
            color: #006a37;
        }


        /* =========================================================
           STATUS
        ========================================================= */

        .status-active {
            display: inline-block;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-inactive {
            display: inline-block;
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
        }


        /* =========================================================
           ACTION BUTTONS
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

        .btn-action-edit {
            color: #006a37;
            background: #ecfdf5;
            border: 1px solid #d1fae5;
        }

        .btn-action-edit:hover {
            color: #ffffff;
            background: #006a37;
        }

        .btn-action-delete {
            color: #dc2626;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .btn-action-delete:hover {
            color: #ffffff;
            background: #dc2626;
        }


        /* =========================================================
           MODAL
        ========================================================= */

        .modal-sop-content {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .modal-sop-header {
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

        .modal-sop-header .modal-title {
            font-size: 15px;
            font-weight: 600;
        }

        .modal-sop-header .close {
            color: #ffffff;
            opacity: 0.8;
            text-shadow: none;
        }

        .modal-sop-header .close:hover {
            color: #ffffff;
            opacity: 1;
        }


        /* =========================================================
           FORM
        ========================================================= */

        .sop-form-label {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .sop-form-label .required {
            color: #dc2626;
        }

        .sop-form-control {
            border: 1px solid #dfe5e2;
            border-radius: 6px;
            font-size: 13px;
            color: #334155;
            transition: all 0.2s ease;
        }

        .sop-form-control:focus {
            border-color: #006a37;
            box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.10);
        }

        textarea.sop-form-control {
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
           MODAL FOOTER
        ========================================================= */

        .modal-sop-footer {
            background: #f8faf9;
            border-top: 1px solid #e5ebe8;
            padding: 12px 20px;
        }


        /* =========================================================
           DATATABLES
        ========================================================= */

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dfe5e2;
            border-radius: 6px;
            padding: 5px 9px;
            outline: none;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #006a37;
            box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.08);
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #dfe5e2;
            border-radius: 6px;
            outline: none;
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            color: #64748b;
            font-size: 12px;
        }

        .dataTables_wrapper .pagination .page-link {
            color: #006a37;
            border-color: #e2e8f0;
        }

        .dataTables_wrapper .pagination .page-item.active .page-link {
            background: #006a37;
            border-color: #006a37;
            color: #ffffff;
        }


        /* =========================================================
           LOADER
        ========================================================= */

        #loader-data-sop {
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.75);
            z-index: 10;
        }

        #loader-data-sop i {
            color: #006a37 !important;
        }


        /* =========================================================
           BREADCRUMB
        ========================================================= */

        .master-sop-breadcrumb a {
            color: #64748b;
        }

        .master-sop-breadcrumb .active {
            color: #006a37;
        }


        /* =========================================================
           RESPONSIVE BUTTON
        ========================================================= */

        @media (max-width: 576px) {

            .master-sop-card .card-header {
                padding: 10px 12px;
            }

            .btn-tambah-sop {
                min-width: 120px;
                height: 36px;
                padding: 0 13px;
                font-size: 11px;
            }

        }
    </style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

<div class="content-wrapper">

    <!-- =========================================================
         CONTENT HEADER
    ========================================================= -->

    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-3 align-items-center">

                <div class="col-sm-6">

                    <h1 class="m-0 font-weight-bold text-dark">
                        <?php echo e($title); ?>

                    </h1>

                </div>


                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0 master-sop-breadcrumb">

                        <li class="breadcrumb-item">

                            <a href="#">
                                Master Data
                            </a>

                        </li>

                        <li class="breadcrumb-item active">
                            <?php echo e($title); ?>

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

                    <div class="card master-sop-card">


                        <!-- =================================================
                             LOADER
                        ================================================== -->

                        <div class="overlay"
                             id="loader-data-sop"
                             style="display: none;">

                            <i class="fas fa-2x fa-spinner fa-spin"></i>

                        </div>


                        <!-- =================================================
                             CARD HEADER
                        ================================================== -->

                        <div class="card-header">

                            <button type="button"
                                    class="btn btn-tambah-sop"
                                    onclick="openCreateModal()">

                                <span class="btn-icon">

                                    <i class="fas fa-plus"></i>

                                </span>

                                <span>
                                    Tambah SOP
                                </span>

                            </button>

                        </div>


                        <!-- =================================================
                             CARD BODY
                        ================================================== -->

                        <div class="card-body">

                            <div class="table-responsive">

                                <table id="data-sop"
                                       class="table table-hover text-sm"
                                       style="width: 100%;">

                                    <thead>

                                        <tr>

                                            <th class="text-center"
                                                style="width: 45px;">
                                                No
                                            </th>

                                            <th class="text-center">
                                                Kode
                                            </th>

                                            <th>
                                                Nomor SOP
                                            </th>

                                            <th>
                                                Nama SOP
                                            </th>

                                            <th class="text-center">
                                                SLA
                                            </th>

                                            <th class="text-center">
                                                Status
                                            </th>

                                            <th class="text-center"
                                                style="width: 90px;">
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


<!-- =========================================================
     MODAL FORM MASTER SOP
========================================================= -->

<div class="modal fade"
     id="modal-sop"
     tabindex="-1"
     role="dialog"
     aria-hidden="true"
     data-backdrop="static">

    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">

        <div class="modal-content modal-sop-content">


            <!-- =================================================
                 MODAL HEADER
            ================================================== -->

            <div class="modal-header modal-sop-header">

                <h5 class="modal-title"
                    id="modal-sop-title">

                    <i class="fas fa-plus-circle mr-2"></i>
                    Tambah Master SOP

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
                 MODAL BODY
            ================================================== -->

            <div class="modal-body p-4">

                <form id="form-sop">

                    <input type="hidden"
                           id="id"
                           name="id">


                    <!-- =================================================
                         INFORMASI SOP
                    ================================================== -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-info-circle"></i>

                            Informasi SOP

                        </div>


                        <div class="row">

                            <div class="col-md-4 form-group">

                                <label for="kode"
                                       class="sop-form-label">

                                    Kode SOP

                                </label>

                                <input type="text"
                                       class="form-control form-control-sm sop-form-control"
                                       id="kode"
                                       name="kode"
                                       placeholder="Kode SOP">

                            </div>


                            <div class="col-md-8 form-group">

                                <label for="nomor_sop"
                                       class="sop-form-label">

                                    Nomor SOP

                                    <span class="required">*</span>

                                </label>

                                <input type="text"
                                       class="form-control form-control-sm sop-form-control"
                                       id="nomor_sop"
                                       name="nomor_sop"
                                       placeholder="Nomor SOP">

                            </div>


                            <div class="col-md-12 form-group mb-0">

                                <label for="nama_sop"
                                       class="sop-form-label">

                                    Nama SOP

                                    <span class="required">*</span>

                                </label>

                                <input type="text"
                                       class="form-control form-control-sm sop-form-control"
                                       id="nama_sop"
                                       name="nama_sop"
                                       placeholder="Nama standar operasional prosedur">

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         INFORMASI TANGGAL
                    ================================================== -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-calendar-alt"></i>

                            Informasi Tanggal

                        </div>


                        <div class="row">

                            <div class="col-md-4 form-group mb-md-0">

                                <label for="tanggal_pembuatan"
                                       class="sop-form-label">

                                    Tanggal Pembuatan

                                </label>

                                <input type="date"
                                       class="form-control form-control-sm sop-form-control"
                                       id="tanggal_pembuatan"
                                       name="tanggal_pembuatan">

                            </div>


                            <div class="col-md-4 form-group mb-md-0">

                                <label for="tanggal_revisi"
                                       class="sop-form-label">

                                    Tanggal Revisi

                                </label>

                                <input type="date"
                                       class="form-control form-control-sm sop-form-control"
                                       id="tanggal_revisi"
                                       name="tanggal_revisi">

                            </div>


                            <div class="col-md-4 form-group mb-0">

                                <label for="tanggal_efektif"
                                       class="sop-form-label">

                                    Tanggal Efektif

                                </label>

                                <input type="date"
                                       class="form-control form-control-sm sop-form-control"
                                       id="tanggal_efektif"
                                       name="tanggal_efektif">

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         KETENTUAN SOP
                    ================================================== -->

                    <div class="form-section">

                        <div class="form-section-title">

                            <i class="fas fa-book-open"></i>

                            Ketentuan SOP

                        </div>


                        <div class="row">

                            <div class="col-md-6 form-group">

                                <label for="dasar_hukum"
                                       class="sop-form-label">

                                    Dasar Hukum

                                </label>

                                <textarea
                                    class="form-control form-control-sm sop-form-control"
                                    id="dasar_hukum"
                                    name="dasar_hukum"
                                    rows="3"
                                    placeholder="Dasar hukum yang menjadi landasan SOP"></textarea>

                            </div>


                            <div class="col-md-6 form-group">

                                <label for="kualifikasi_pelaksana"
                                       class="sop-form-label">

                                    Kualifikasi Pelaksana

                                </label>

                                <textarea
                                    class="form-control form-control-sm sop-form-control"
                                    id="kualifikasi_pelaksana"
                                    name="kualifikasi_pelaksana"
                                    rows="3"
                                    placeholder="Kualifikasi yang diperlukan pelaksana"></textarea>

                            </div>


                            <div class="col-md-6 form-group mb-md-0">

                                <label for="peringatan"
                                       class="sop-form-label">

                                    Peringatan

                                </label>

                                <textarea
                                    class="form-control form-control-sm sop-form-control"
                                    id="peringatan"
                                    name="peringatan"
                                    rows="3"
                                    placeholder="Peringatan atau hal yang perlu diperhatikan"></textarea>

                            </div>


                            <div class="col-md-6 form-group mb-0">

                                <label for="output_sop"
                                       class="sop-form-label">

                                    Output SOP

                                </label>

                                <input type="text"
                                       class="form-control form-control-sm sop-form-control"
                                       id="output_sop"
                                       name="output_sop"
                                       placeholder="Output yang dihasilkan">

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         WORKFLOW & SLA
                    ================================================== -->

                    <div class="form-section mb-0">

                        <div class="form-section-title">

                            <i class="fas fa-cogs"></i>

                            Workflow & SLA

                        </div>


                        <div class="row">

                            <div class="col-md-3 form-group">

                                <label for="sla_menit"
                                       class="sop-form-label">

                                    SLA (Menit)

                                </label>

                                <input type="number"
                                       min="0"
                                       class="form-control form-control-sm sop-form-control"
                                       id="sla_menit"
                                       name="sla_menit"
                                       placeholder="0">

                            </div>


                            <div class="col-md-3 form-group">

                                <label for="sla_hari"
                                       class="sop-form-label">

                                    SLA (Hari)

                                </label>

                                <input type="number"
                                       min="0"
                                       class="form-control form-control-sm sop-form-control"
                                       id="sla_hari"
                                       name="sla_hari"
                                       placeholder="0">

                            </div>


                            <div class="col-md-3 form-group">

                                <label for="role_awal"
                                       class="sop-form-label">

                                    Role Awal

                                </label>

                                <input type="text"
                                       class="form-control form-control-sm sop-form-control"
                                       id="role_awal"
                                       name="role_awal"
                                       placeholder="Role awal">

                            </div>


                            <div class="col-md-3 form-group">

                                <label for="status"
                                       class="sop-form-label">

                                    Status

                                </label>

                                <select class="form-control form-control-sm sop-form-control"
                                        id="status"
                                        name="status">

                                    <option value="1">
                                        Aktif
                                    </option>

                                    <option value="0">
                                        Tidak Aktif
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            <!-- =================================================
                 MODAL FOOTER
            ================================================== -->

            <div class="modal-footer modal-sop-footer">

                <button type="button"
                        class="btn btn-secondary btn-sm px-3"
                        data-dismiss="modal"
                        onclick="resetForm()">

                    <i class="fas fa-times mr-1"></i>

                    Batal

                </button>


                <button type="button"
                        class="btn btn-kemenag btn-sm px-4"
                        onclick="submitSop()">

                    <i class="fas fa-save mr-1"></i>

                    Simpan Data

                </button>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('footer'); ?>

    <!-- DataTables & Plugins -->
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/jszip/jszip.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<script>

    $(function() {

        loadDataSop()

    })


    /* =========================================================
       OPEN CREATE
    ========================================================= */

    function openCreateModal()
    {
        resetForm()

        $('#modal-sop-title').html(
            '<i class="fas fa-plus-circle mr-2"></i> Tambah Master SOP'
        )

        $('#modal-sop').modal('show')
    }


    /* =========================================================
       LOAD DATA
    ========================================================= */

    function loadDataSop()
    {
        $('#loader-data-sop').show()

        $.post('<?php echo e(route('master-sop.data')); ?>', {

            _token: '<?php echo e(csrf_token()); ?>'

        }, function(e){

            $("#data-sop").DataTable().destroy()

            $("#data-sop").DataTable({

                data: e,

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
                        className: "text-center align-middle",
                        render: function(data, type, row, meta) {

                            return meta.row + 1

                        }
                    },

                    {
                        data: 'kode',
                        className: "text-center align-middle",
                        render: function(data) {

                            if(!data) {
                                return '<span class="text-muted">-</span>'
                            }

                            return '<span class="sop-code">' + data + '</span>'

                        }
                    },

                    {
                        data: 'nomor_sop',
                        className: "align-middle",

                        render: function(data) {

                            return '<span class="sop-number">' +
                                (data ?? '-') +
                                '</span>'

                        }
                    },

                    {
                        data: 'nama_sop',
                        className: "align-middle",

                        render: function(data) {

                            return '<div class="sop-name">' +
                                (data ?? '-') +
                                '</div>'

                        }
                    },

                    {
                        data: 'sla',
                        className: "text-center align-middle",

                        render: function(data) {

                            return '<span class="sop-sla">' +
                                '<i class="fas fa-clock"></i>' +
                                (data ?? '-') +
                                '</span>'

                        }
                    },

                    {
                        data: 'status_style',
                        className: "text-center align-middle"
                    },

                    {
                        data: 'btn',
                        className: "text-center align-middle"
                    }

                ],

                buttons: ["csv", "excel", "pdf", "print"]

            })

            .buttons()
            .container()
            .appendTo("#data-sop_wrapper .col-md-6:eq(0)")


            $('#loader-data-sop').hide()

        })

    }


    /* =========================================================
       SUBMIT
    ========================================================= */

    function submitSop()
    {
        $('#loader-data-sop').show()

        var data = {

            id: $('#id').val(),

            kode: $('#kode').val(),

            nomor_sop: $('#nomor_sop').val(),

            nama_sop: $('#nama_sop').val(),

            tanggal_pembuatan:
                $('#tanggal_pembuatan').val(),

            tanggal_revisi:
                $('#tanggal_revisi').val(),

            tanggal_efektif:
                $('#tanggal_efektif').val(),

            dasar_hukum:
                $('#dasar_hukum').val(),

            kualifikasi_pelaksana:
                $('#kualifikasi_pelaksana').val(),

            peringatan:
                $('#peringatan').val(),

            output_sop:
                $('#output_sop').val(),

            sla_menit:
                $('#sla_menit').val(),

            sla_hari:
                $('#sla_hari').val(),

            role_awal:
                $('#role_awal').val(),

            status:
                $('#status').val(),

            _token: '<?php echo e(csrf_token()); ?>'

        }


        $.post(
            '<?php echo e(route('master-sop.submit')); ?>',
            data,
            function(e){

                if(e.status == 'success')
                {

                    Toast.fire({

                        icon: 'success',

                        title: e.message

                    })


                    $('#modal-sop').modal('hide')

                    resetForm()

                    loadDataSop()

                }
                else
                {

                    Toast.fire({

                        icon: 'error',

                        title: e.message

                    })

                    $('#loader-data-sop').hide()

                }

            }

        ).fail(function(xhr){

            $('#loader-data-sop').hide()


            var msg =
                (xhr.responseJSON &&
                 xhr.responseJSON.message)

                ? xhr.responseJSON.message

                : 'Terjadi kesalahan saat menyimpan data.'


            Toast.fire({

                icon: 'error',

                title: msg

            })

        })

    }


    /* =========================================================
       EDIT
    ========================================================= */

    function editSop(data)
    {

        $('#id').val(data.id)

        $('#kode').val(data.kode)

        $('#nomor_sop').val(data.nomor_sop)

        $('#nama_sop').val(data.nama_sop)

        $('#tanggal_pembuatan')
            .val(data.tanggal_pembuatan)

        $('#tanggal_revisi')
            .val(data.tanggal_revisi)

        $('#tanggal_efektif')
            .val(data.tanggal_efektif)

        $('#dasar_hukum')
            .val(data.dasar_hukum)

        $('#kualifikasi_pelaksana')
            .val(data.kualifikasi_pelaksana)

        $('#peringatan')
            .val(data.peringatan)

        $('#output_sop')
            .val(data.output_sop)

        $('#sla_menit')
            .val(data.sla_menit)

        $('#sla_hari')
            .val(data.sla_hari)

        $('#role_awal')
            .val(data.role_awal)

        $('#status')
            .val(data.status)


        $('#modal-sop-title').html(
            '<i class="fas fa-edit mr-2"></i> Edit Master SOP'
        )


        $('#modal-sop').modal('show')

    }


    /* =========================================================
       DELETE
    ========================================================= */

    function removeSop(id)
    {
        Swal.fire({

            title: 'Hapus data?',

            text: 'Data Master SOP akan dihapus.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal',

            reverseButtons: true

        }).then(function(result) {

            if (result.isConfirmed)
            {

                $('#loader-data-sop').show()


                $.post(
                    '<?php echo e(route('master-sop.destroy')); ?>',

                    {

                        id: id,

                        _token: '<?php echo e(csrf_token()); ?>'

                    },

                    function(e){

                        if(e.status == 'success')
                        {

                            Toast.fire({

                                icon: 'success',

                                title: e.message

                            })


                            resetForm()

                            loadDataSop()

                        }
                        else
                        {

                            Toast.fire({

                                icon: 'error',

                                title: e.message

                            })

                            $('#loader-data-sop').hide()

                        }

                    }

                ).fail(function(xhr){

                    $('#loader-data-sop').hide()


                    var msg =
                        (xhr.responseJSON &&
                        xhr.responseJSON.message)

                        ? xhr.responseJSON.message

                        : 'Terjadi kesalahan saat menghapus data.'


                    Toast.fire({

                        icon: 'error',

                        title: msg

                    })

                })

            }

        })
    }


    /* =========================================================
       RESET FORM
    ========================================================= */

    function resetForm()
    {

        $('#form-sop')[0].reset()

        $('#id').val('')

        $('#status').val('1')

    }

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/master/sop.blade.php ENDPATH**/ ?>