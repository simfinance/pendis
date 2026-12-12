

<?php $__env->startSection('header'); ?>

    <!-- DataTables -->
    <link rel="stylesheet"
        href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />

    <link rel="stylesheet"
        href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />

    <link rel="stylesheet"
        href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <style>

        /* =========================================================
           MASTER JENIS LAYANAN
           FUTURISTIC MINIMALIST THEME
           ========================================================= */

        .master-page-header {
            margin-bottom: 20px;
        }

        .master-page-header h1 {
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: #1e293b;
        }

        .master-page-header .breadcrumb {
            font-size: 0.82rem;
        }

        /* Main Card */

        .master-card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            box-shadow:
                0 4px 18px rgba(15, 23, 42, 0.04),
                0 1px 3px rgba(15, 23, 42, 0.03) !important;
            overflow: hidden;
        }

        .master-card .card-header {
            background: #ffffff !important;
            border-bottom: 1px solid #edf2f7 !important;
            padding: 18px 20px !important;
        }

        .master-card .card-title {
            font-size: 1rem !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .master-card .card-title-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 55%,
                #00964e 100%
            );
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.20);
        }

        .master-card .card-body {
            padding: 20px !important;
        }

        /* Add Button */

        .btn-add-master {
            border: none !important;
            border-radius: 9px !important;
            padding: 8px 14px !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 55%,
                #00964e 100%
            ) !important;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.18) !important;
            transition: all 0.2s ease;
        }

        .btn-add-master:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(0, 106, 55, 0.25) !important;
        }

        /* Table */

        #data-master-layanan {
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        #data-master-layanan thead th {
            background: #f8fafc !important;
            color: #64748b !important;
            border-top: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            padding: 13px 14px !important;
        }

        #data-master-layanan tbody td {
            border-top: 1px solid #f1f5f9 !important;
            padding: 13px 14px !important;
            color: #334155 !important;
            font-size: 0.86rem !important;
            vertical-align: middle !important;
        }

        #data-master-layanan tbody tr {
            transition: background-color 0.18s ease;
        }

        #data-master-layanan tbody tr:hover {
            background-color: #f8fafc !important;
        }

        /* Service Name */

        .layanan-name {
            font-weight: 600;
            color: #1e293b;
        }

        .layanan-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            color: #006a37;
            background: rgba(0, 106, 55, 0.08);
        }

        /* Action Buttons */

        .master-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
            margin: 0 2px;
        }

        .master-action-edit {
            color: #006a37;
            background: rgba(0, 106, 55, 0.07);
        }

        .master-action-edit:hover {
            color: #ffffff;
            background: #006a37;
            transform: translateY(-1px);
        }

        .master-action-delete {
            color: #dc2626;
            background: rgba(220, 38, 38, 0.07);
        }

        .master-action-delete:hover {
            color: #ffffff;
            background: #dc2626;
            transform: translateY(-1px);
        }

        /* DataTables */

        .dataTables_wrapper {
            font-size: 0.84rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            padding: 6px 10px !important;
            margin-left: 6px !important;
            outline: none !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #006a37 !important;
            box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.10) !important;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #e2e8f0 !important;
            border-radius: 7px !important;
            padding: 4px 8px !important;
            outline: none !important;
        }

        .dataTables_wrapper .dataTables_info {
            color: #64748b !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 7px !important;
            margin: 0 2px !important;
        }

        .dataTables_wrapper .dataTables_paginate
        .paginate_button.current {
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 100%
            ) !important;
            border: none !important;
            color: #ffffff !important;
        }

        .dt-buttons .btn {
            border-radius: 7px !important;
            font-size: 0.78rem !important;
            padding: 5px 9px !important;
        }

        /* =========================================================
           MODAL
           ========================================================= */

        #modal-master-layanan .modal-dialog {
            max-width: 520px;
        }

        #modal-master-layanan .modal-content {
            border: 1px solid #e2e8f0 !important;
            border-radius: 18px !important;
            overflow: hidden !important;
            background: #ffffff !important;
            box-shadow:
                0 25px 60px rgba(15, 23, 42, 0.16),
                0 5px 20px rgba(0, 106, 55, 0.08) !important;
        }

        #modal-master-layanan .modal-header {
            padding: 18px 20px !important;
            border-bottom: 1px solid #eef2f7 !important;
            background: #ffffff !important;
        }

        #modal-master-layanan .modal-title {
            color: #1e293b !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
        }

        .modal-title-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            margin-right: 8px;
            color: #ffffff;
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 55%,
                #00964e 100%
            );
        }

        #modal-master-layanan .modal-body {
            padding: 22px 20px !important;
        }

        #modal-master-layanan .modal-footer {
            padding: 14px 20px !important;
            border-top: 1px solid #eef2f7 !important;
            background: #fafbfc !important;
        }

        .master-form-label {
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            color: #475569 !important;
            margin-bottom: 7px !important;
        }

        .master-form-control {
            width: 100%;
            border: 1px solid #dfe6ee !important;
            background: #f8fafc !important;
            border-radius: 9px !important;
            padding: 9px 12px !important;
            color: #1e293b !important;
            font-size: 0.87rem !important;
            outline: none !important;
            transition: all 0.2s ease;
        }

        .master-form-control:focus {
            background: #ffffff !important;
            border-color: #006a37 !important;
            box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.10) !important;
        }

        .master-form-control::placeholder {
            color: #94a3b8;
        }

        .master-form-help {
            color: #94a3b8;
            font-size: 0.72rem;
            margin-top: 5px;
        }

        .btn-modal-cancel {
            background: #ffffff !important;
            color: #64748b !important;
            border: 1px solid #dbe3ec !important;
            border-radius: 8px !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            padding: 8px 14px !important;
        }

        .btn-modal-cancel:hover {
            background: #f8fafc !important;
        }

        .btn-modal-save {
            border: none !important;
            border-radius: 8px !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            padding: 8px 16px !important;
            color: #ffffff !important;
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 55%,
                #00964e 100%
            ) !important;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.18) !important;
        }

        .btn-modal-save:hover {
            box-shadow: 0 6px 14px rgba(0, 106, 55, 0.25) !important;
            transform: translateY(-1px);
        }

        /* Loading Overlay */

        .master-loader {
            position: absolute;
            z-index: 20;
            inset: 0;
            background: rgba(255,255,255,0.72);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .master-loader-box {
            text-align: center;
            color: #006a37;
        }

        .master-loader-box i {
            font-size: 1.6rem;
        }

        .master-loader-box div {
            margin-top: 7px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        /* Empty description */

        .empty-description {
            color: #94a3b8;
            font-style: italic;
        }

        /* Mobile */

        @media (max-width: 767.98px) {

            #modal-master-layanan .modal-dialog {
                margin: 10px;
            }

            .master-card .card-header {
                padding: 15px !important;
            }

            .master-card .card-body {
                padding: 12px !important;
            }

            .btn-add-master span {
                display: none;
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

            <div class="row mb-2">

                <div class="col-sm-6 master-page-header">

                    <h1 class="m-0">
                        <?php echo e($title); ?>

                    </h1>

                </div>

                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">
                            <a href="#">
                                Master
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

                    <div class="card master-card">

                        <!-- Loading -->
                        <div
                            class="master-loader"
                            id="loader-master-layanan"
                            style="display:none;"
                        >

                            <div class="master-loader-box">

                                <i class="fas fa-circle-notch fa-spin"></i>

                                <div>
                                    Memuat data...
                                </div>

                            </div>

                        </div>


                        <!-- Card Header -->

                        <div class="card-header">

                            <div class="d-flex justify-content-between align-items-center">

                                <h3 class="card-title mb-0"></h3>


                                <button
                                    type="button"
                                    class="btn btn-success btn-add-master"
                                    onclick="tambahJenisLayanan()"
                                >

                                    <i class="fas fa-plus mr-1"></i>

                                    <span>
                                        Tambah Jenis Layanan
                                    </span>

                                </button>

                            </div>

                        </div>


                        <!-- Card Body -->

                        <div class="card-body">

                            <div class="table-responsive">

                                <table
                                    id="data-master-layanan"
                                    class="table table-hover"
                                    width="100%"
                                >

                                    <thead>

                                        <tr>

                                            <th
                                                class="text-center"
                                                style="width: 90px;"
                                            >
                                                Aksi
                                            </th>

                                            <th class="text-center">
                                                Nama Layanan
                                            </th>

                                            <th class="text-center">
                                                Deskripsi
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
     MODAL TAMBAH / UBAH JENIS LAYANAN
     ========================================================= -->

<div
    class="modal fade"
    id="modal-master-layanan"
    tabindex="-1"
    role="dialog"
    aria-hidden="true"
>

    <div
        class="modal-dialog modal-dialog-centered"
        role="document"
    >

        <div class="modal-content">

            <!-- Modal Header -->

            <div class="modal-header">

                <h5 class="modal-title d-flex align-items-center">

                    <span class="modal-title-icon">

                        <i class="fas fa-concierge-bell"></i>

                    </span>

                    <span id="modal-master-layanan-title">
                        Tambah Jenis Layanan
                    </span>

                </h5>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close"
                >
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>


            <!-- Modal Body -->

            <div class="modal-body">

                <!-- Loader Modal -->

                <div
                    class="master-loader"
                    id="loader-form-master-layanan"
                    style="display:none;"
                >

                    <div class="master-loader-box">

                        <i class="fas fa-circle-notch fa-spin"></i>

                        <div>
                            Menyimpan data...
                        </div>

                    </div>

                </div>


                <!-- Hidden ID -->

                <input
                    type="hidden"
                    id="id"
                    value=""
                >


                <!-- Nama Layanan -->

                <div class="form-group">

                    <label
                        for="nama_layanan"
                        class="master-form-label"
                    >
                        Nama Layanan
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_layanan"
                        class="master-form-control"
                        placeholder="Contoh: Penyusunan MoU"
                        maxlength="255"
                        autocomplete="off"
                    >

                    <div class="master-form-help">
                        Masukkan nama jenis layanan.
                    </div>

                </div>


                <!-- Deskripsi -->

                <div class="form-group mb-0">

                    <label
                        for="deskripsi"
                        class="master-form-label"
                    >
                        Deskripsi
                    </label>

                    <textarea
                        id="deskripsi"
                        class="master-form-control"
                        rows="4"
                        placeholder="Masukkan deskripsi jenis layanan..."
                    ></textarea>

                    <div class="master-form-help">
                        Deskripsi bersifat opsional.
                    </div>

                </div>

            </div>


            <!-- Modal Footer -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-modal-cancel"
                    data-dismiss="modal"
                >

                    <i class="fas fa-times mr-1"></i>

                    Batal

                </button>


                <button
                    type="button"
                    class="btn btn-modal-save"
                    onclick="submitJenisLayanan()"
                >

                    <i class="fas fa-save mr-1"></i>

                    Simpan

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

    /* =========================================================
       INITIAL LOAD
       ========================================================= */

    $(function()
    {
        loadDataJenisLayanan();
    });


    /* =========================================================
       LOAD DATA
       ========================================================= */

    function loadDataJenisLayanan()
    {
        $('#loader-master-layanan').show();

        $.post(
            '<?php echo e(route('master-layanan.data')); ?>',
            {
                _token: '<?php echo e(csrf_token()); ?>'
            },
            function(e)
            {
                $("#data-master-layanan").DataTable().destroy();

                $("#data-master-layanan").DataTable({

                    data: e,

                    paging: true,

                    lengthChange: false,

                    searching: true,

                    ordering: false,

                    info: true,

                    autoWidth: false,

                    responsive: true,

                    pageLength: 10,

                    language: {
                        search: "Cari:",
                        emptyTable: "Belum ada data jenis layanan",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        infoEmpty: "Tidak ada data",
                        paginate: {
                            previous: "‹",
                            next: "›"
                        }
                    },

                    columns: [

                        {
                            data: 'button',
                            className: "text-center align-middle",
                            orderable: false,
                            searchable: false
                        },

                        {
                            data: 'nama_layanan',
                            className: "align-middle",
                            render: function(data)
                            {
                                return `
                                    <div class="d-flex align-items-center">

                                        <span class="layanan-name">
                                            ${data || '-'}
                                        </span>

                                    </div>
                                `;
                            }
                        },

                        {
                            data: 'deskripsi',
                            className: "align-middle",
                            render: function(data)
                            {
                                if (!data) {

                                    return `
                                        <span class="empty-description">
                                            Tidak ada deskripsi
                                        </span>
                                    `;

                                }

                                return data;
                            }
                        }

                    ],

                    buttons: [

                        {
                            extend: 'csv',
                            text: '<i class="fas fa-file-csv mr-1"></i> CSV'
                        },

                        {
                            extend: 'excel',
                            text: '<i class="fas fa-file-excel mr-1"></i> Excel'
                        },

                        {
                            extend: 'pdf',
                            text: '<i class="fas fa-file-pdf mr-1"></i> PDF'
                        },

                        {
                            extend: 'print',
                            text: '<i class="fas fa-print mr-1"></i> Print'
                        }

                    ]

                })

                .buttons()
                .container()
                .appendTo(
                    "#data-master-layanan_wrapper .col-md-6:eq(0)"
                );

                $('#loader-master-layanan').hide();

            }
        )
        .fail(function()
        {
            $('#loader-master-layanan').hide();

            Toast.fire({
                icon: 'error',
                title: 'Gagal memuat data jenis layanan'
            });
        });
    }


    /* =========================================================
       TAMBAH DATA
       ========================================================= */

    function tambahJenisLayanan()
    {
        resetFormJenisLayanan();

        $('#modal-master-layanan-title')
            .text('Tambah Jenis Layanan');

        $('#modal-master-layanan')
            .modal({
                backdrop: 'static',
                keyboard: false
            });

        setTimeout(function()
        {
            $('#nama_layanan').focus();

        }, 400);
    }


    /* =========================================================
       EDIT DATA
       ========================================================= */

    function changeJenisLayanan(id)
    {
        $('#loader-form-master-layanan').show();

        $.post(
            '<?php echo e(route('master-layanan.detail')); ?>',
            {
                id: id,
                _token: '<?php echo e(csrf_token()); ?>'
            },
            function(e)
            {
                $('#loader-form-master-layanan').hide();

                $('#id').val(e.id);

                $('#nama_layanan')
                    .val(e.nama_layanan);

                $('#deskripsi')
                    .val(e.deskripsi);

                $('#modal-master-layanan-title')
                    .text('Ubah Jenis Layanan');

                $('#modal-master-layanan')
                    .modal({
                        backdrop: 'static',
                        keyboard: false
                    });

                setTimeout(function()
                {
                    $('#nama_layanan').focus();

                }, 400);

            }
        )
        .fail(function(xhr)
        {
            $('#loader-form-master-layanan').hide();

            Toast.fire({
                icon: 'error',
                title: 'Gagal mengambil detail jenis layanan'
            });
        });
    }


    /* =========================================================
       SUBMIT / SIMPAN DATA
       ========================================================= */

    function submitJenisLayanan()
    {
        var id              = $('#id').val();
        var nama_layanan    = $.trim($('#nama_layanan').val());
        var deskripsi       = $.trim($('#deskripsi').val());


        /* Validasi */

        if (!nama_layanan)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Nama layanan wajib diisi'
            });

            $('#nama_layanan').focus();

            return;
        }


        $('#loader-form-master-layanan').show();


        $.post(
            '<?php echo e(route('master-layanan.submit')); ?>',
            {
                id: id,
                nama_layanan: nama_layanan,
                deskripsi: deskripsi,
                _token: '<?php echo e(csrf_token()); ?>'
            },
            function(e)
            {
                $('#loader-form-master-layanan').hide();


                if (e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: e.message
                    });


                    $('#modal-master-layanan')
                        .modal('hide');


                    resetFormJenisLayanan();

                    loadDataJenisLayanan();

                }
                else
                {
                    Toast.fire({
                        icon: 'error',
                        title: e.message
                    });
                }

            }
        )
        .fail(function(xhr)
        {
            $('#loader-form-master-layanan').hide();

            var message = 'Gagal menyimpan data jenis layanan';

            if (
                xhr.responseJSON &&
                xhr.responseJSON.message
            ) {
                message = xhr.responseJSON.message;
            }

            Toast.fire({
                icon: 'error',
                title: message
            });
        });
    }


    /* =========================================================
       HAPUS DATA
       ========================================================= */

    function removeJenisLayanan(id)
    {
        swal({

            title: "Hapus Jenis Layanan Ini?",

            text: "Data yang dihapus tidak dapat dipulihkan. Lanjutkan?",

            type: "warning",

            showCancelButton: true,

            confirmButtonColor: "#006a37",

            confirmButtonText: "Ya, Hapus",

            cancelButtonText: "Batal",

            closeOnConfirm: true

        }, function()
        {
            $('#loader-master-layanan').show();

            $.post(
                '<?php echo e(route('master-layanan.destroy')); ?>',
                {
                    id: id,
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                function(e)
                {
                    $('#loader-master-layanan').hide();


                    if (e.status == "success")
                    {
                        Toast.fire({
                            icon: 'success',
                            title: e.message
                        });

                        loadDataJenisLayanan();

                    }
                    else
                    {
                        Toast.fire({
                            icon: 'error',
                            title: e.message
                        });
                    }

                }
            )
            .fail(function(xhr)
            {
                $('#loader-master-layanan').hide();

                var message = 'Gagal menghapus jenis layanan';

                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {
                    message = xhr.responseJSON.message;
                }

                Toast.fire({
                    icon: 'error',
                    title: message
                });
            });

        });
    }


    /* =========================================================
       RESET FORM
       ========================================================= */

    function resetFormJenisLayanan()
    {
        $('#id').val('');

        $('#nama_layanan').val('');

        $('#deskripsi').val('');

        $('#modal-master-layanan-title')
            .text('Tambah Jenis Layanan');
    }


    /* =========================================================
       RESET KETIKA MODAL DITUTUP
       ========================================================= */

    $('#modal-master-layanan').on(
        'hidden.bs.modal',
        function()
        {
            resetFormJenisLayanan();
        }
    );


    /* =========================================================
       ENTER UNTUK SIMPAN
       ========================================================= */

    $('#nama_layanan').on(
        'keypress',
        function(e)
        {
            if (e.which === 13)
            {
                e.preventDefault();

                submitJenisLayanan();
            }
        }
    );

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/master/jenis-layanan.blade.php ENDPATH**/ ?>