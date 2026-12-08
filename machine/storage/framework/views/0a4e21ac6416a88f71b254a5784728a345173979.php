

<?php $__env->startSection('header'); ?>

    <!-- DataTables -->
    <link rel="stylesheet"
          href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

    <link rel="stylesheet"
          href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <link rel="stylesheet"
          href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <style>

        /* =========================================================
           MASTER JENIS DOKUMEN
           FUTURISTIC - MINIMALIS - KEMENAG
        ========================================================= */

        .master-document-page {
            background: #f8fafc;
        }

        .master-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 82, 43, 0.08);
            background: #ffffff;
        }

        .master-card-header {
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 60%,
                #008746 100%
            );
            color: #ffffff;
            padding: 18px 22px;
            border: 0;
        }

        .master-card-header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .master-title-wrapper {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .master-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .master-title {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.1px;
        }

        .master-subtitle {
            margin: 2px 0 0;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.75);
        }

        .btn-add-master {
            border: 0;
            border-radius: 10px;
            padding: 9px 16px;
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.20);
            transition: all 0.2s ease;
        }

        .btn-add-master:hover {
            background: #ffffff;
            color: #006a37;
            transform: translateY(-1px);
        }

        .master-card-body {
            padding: 22px;
        }

        .table-master {
            margin-bottom: 0 !important;
        }

        .table-master thead th {
            border-top: 0 !important;
            border-bottom: 1px solid #e8eef0 !important;
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 13px 12px;
            vertical-align: middle;
        }

        .table-master tbody td {
            border-top: 1px solid #eef2f3 !important;
            padding: 13px 12px;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
        }

        .table-master tbody tr {
            transition: all 0.15s ease;
        }

        .table-master tbody tr:hover {
            background: #f8fcfa;
        }

        .service-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border-radius: 8px;
            background: #ecfdf3;
            color: #006a37;
            font-size: 12px;
            font-weight: 600;
        }

        .document-name {
            font-weight: 600;
            color: #1e293b;
        }

        .document-description {
            color: #64748b;
            line-height: 1.5;
        }

        .example-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #006a37;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none !important;
        }

        .example-link:hover {
            color: #00522b;
        }

        .file-name {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #475569;
            font-size: 11px;
        }

        /* =========================================================
           MODAL
        ========================================================= */

        .modal-master {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.20);
        }

        .modal-master-header {
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 60%,
                #008746 100%
            );
            color: #ffffff;
            border: 0;
            padding: 18px 22px;
        }

        .modal-master-title-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-master-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.14);
        }

        .modal-master-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }

        .modal-master-subtitle {
            margin: 2px 0 0;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.72);
        }

        .modal-master .close {
            color: #ffffff;
            opacity: 0.8;
            text-shadow: none;
        }

        .modal-master-body {
            padding: 22px;
            background: #ffffff;
        }

        .form-label-master {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .form-label-master .required {
            color: #dc2626;
        }

        .form-control-master {
            width: 100%;
            min-height: 42px;
            border: 1px solid #dbe4e8;
            border-radius: 10px;
            padding: 9px 12px;
            color: #334155;
            font-size: 13px;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control-master:focus {
            outline: none;
            border-color: #008746;
            box-shadow: 0 0 0 3px rgba(0, 135, 70, 0.08);
        }

        textarea.form-control-master {
            min-height: 95px;
            resize: vertical;
        }

        select.form-control-master {
            cursor: pointer;
        }

        .form-hint {
            margin-top: 5px;
            font-size: 11px;
            color: #94a3b8;
        }

        /* =========================================================
           FILE UPLOAD
        ========================================================= */

        .file-upload-wrapper {
            position: relative;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 15px;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .file-upload-wrapper:hover {
            border-color: #008746;
            background: #f8fcfa;
        }

        .file-upload-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #ecfdf3;
            color: #006a37;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .file-upload-label {
            display: block;
            cursor: pointer;
            margin: 0;
        }

        .file-upload-title {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
        }

        .file-upload-description {
            margin-top: 3px;
            font-size: 11px;
            color: #94a3b8;
        }

        .file-upload-input {
            margin-top: 10px;
            width: 100%;
            font-size: 12px;
            color: #64748b;
        }

        .current-file {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 10px;
            padding: 9px 11px;
            border-radius: 9px;
            background: #ecfdf3;
            border: 1px solid #d1fae5;
        }

        .current-file-info {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .current-file-icon {
            color: #006a37;
        }

        .current-file-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 11px;
            color: #475569;
        }

        .current-file-link {
            flex-shrink: 0;
            color: #006a37;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none !important;
        }

        /* =========================================================
           FOOTER
        ========================================================= */

        .modal-master-footer {
            border-top: 1px solid #edf1f2;
            background: #fafcfc;
            padding: 14px 22px;
        }

        .btn-master-cancel {
            border: 1px solid #dbe4e8;
            border-radius: 9px;
            background: #ffffff;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 15px;
        }

        .btn-master-save {
            border: 0;
            border-radius: 9px;
            background: linear-gradient(
                135deg,
                #00522b,
                #008746
            );
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 17px;
            box-shadow: 0 4px 12px rgba(0, 106, 55, 0.18);
        }

        .btn-master-save:hover {
            color: #ffffff;
            transform: translateY(-1px);
        }

        .modal-backdrop.show {
            opacity: 0.35;
        }

        /* =========================================================
           DATATABLE
        ========================================================= */

        .dataTables_wrapper {
            font-size: 12px;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dbe4e8;
            border-radius: 7px;
            padding: 4px 8px;
            outline: none;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #008746;
        }

        .dataTables_wrapper .page-item.active .page-link {
            background-color: #006a37;
            border-color: #006a37;
        }

        .dataTables_wrapper .page-link {
            color: #006a37;
        }

        .dataTables_wrapper .page-link:focus {
            box-shadow: none;
        }

    </style>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

<div class="content-wrapper master-document-page">

    <section class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">

                    <h1 style="font-size: 20px; font-weight: 700; color: #1e293b;">
                        Master Jenis Dokumen
                    </h1>

                </div>

                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">
                            <a href="#">Master</a>
                        </li>

                        <li class="breadcrumb-item active">
                            Jenis Dokumen
                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </section>


    <section class="content">

        <div class="container-fluid">

            <div class="card master-card">

                <div class="master-card-header">

                    <div class="master-card-header-content">

                        <div class="master-title-wrapper">

                            <div class="master-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>

                            <div>

                                <h3 class="master-title">
                                    Data Jenis Dokumen
                                </h3>

                                <p class="master-subtitle">
                                    Kelola jenis dokumen berdasarkan layanan
                                </p>

                            </div>

                        </div>


                        <button type="button"
                                class="btn btn-add-master"
                                onclick="tambahJenisDokumen()">

                            <i class="fas fa-plus mr-1"></i>
                            Tambah Data

                        </button>

                    </div>

                </div>


                <div class="master-card-body">

                    <div class="table-responsive">

                        <table id="data-master-jenis-dokumen"
                               class="table table-master table-hover">

                            <thead>

                                <tr>

                                    <th width="60">
                                        Aksi
                                    </th>

                                    <th width="210">
                                        Jenis Layanan
                                    </th>

                                    <th width="220">
                                        Nama Dokumen
                                    </th>

                                    <th>
                                        Keterangan
                                    </th>

                                    <th width="180">
                                        Contoh Dokumen
                                    </th>

                                </tr>

                            </thead>

                            <tbody>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>


<!-- =========================================================
     MODAL TAMBAH / UBAH
========================================================= -->

<div class="modal fade"
     id="modal-master-jenis-dokumen"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">

        <div class="modal-content modal-master">


            <!-- HEADER -->

            <div class="modal-header modal-master-header">

                <div class="modal-master-title-wrapper">

                    <div class="modal-master-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>

                    <div>

                        <h5 class="modal-master-title"
                            id="modal-title-jenis-dokumen">

                            Tambah Jenis Dokumen

                        </h5>

                        <div class="modal-master-subtitle">

                            Lengkapi informasi jenis dokumen

                        </div>

                    </div>

                </div>


                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">
                        &times;
                    </span>

                </button>

            </div>


            <!-- BODY -->

            <div class="modal-master-body">

                <input type="hidden"
                       id="id">


                <div class="row">


                    <!-- JENIS LAYANAN -->

                    <div class="col-md-6">

                        <div class="form-group">

                            <label class="form-label-master">

                                Jenis Layanan

                                <span class="required">
                                    *
                                </span>

                            </label>


                            <select id="id_master_layanan"
                                    class="form-control-master">

                                <option value="">
                                    -- Pilih Jenis Layanan --
                                </option>

                                <?php $__currentLoopData = $layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <option value="<?php echo e($item->id); ?>">
                                        <?php echo e($item->nama_layanan); ?>

                                    </option>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </select>


                            <div class="form-hint">

                                Pilih layanan yang memiliki jenis dokumen ini.

                            </div>

                        </div>

                    </div>


                    <!-- NAMA DOKUMEN -->

                    <div class="col-md-6">

                        <div class="form-group">

                            <label class="form-label-master">

                                Nama Dokumen

                                <span class="required">
                                    *
                                </span>

                            </label>


                            <input type="text"
                                   id="nama_dokumen"
                                   class="form-control-master"
                                   placeholder="Contoh: Nota Kesepahaman (MoU)"
                                   autocomplete="off">


                            <div class="form-hint">

                                Masukkan nama atau jenis dokumen.

                            </div>

                        </div>

                    </div>


                    <!-- KETERANGAN -->

                    <div class="col-md-12">

                        <div class="form-group">

                            <label class="form-label-master">
                                Keterangan
                            </label>


                            <textarea id="keterangan"
                                      class="form-control-master"
                                      placeholder="Masukkan keterangan atau penjelasan mengenai dokumen..."></textarea>

                        </div>

                    </div>


                    <!-- CONTOH DOKUMEN -->

                    <div class="col-md-12">

                        <div class="form-group mb-0">

                            <label class="form-label-master">

                                Contoh Dokumen

                            </label>


                            <div class="file-upload-wrapper">

                                <label class="file-upload-label"
                                       for="contoh_dokumen">

                                    <div class="file-upload-icon">

                                        <i class="fas fa-cloud-upload-alt"></i>

                                    </div>


                                    <div class="file-upload-title">

                                        Upload contoh dokumen

                                    </div>


                                    <div class="file-upload-description">

                                        Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX.
                                        Maksimal 10 MB.

                                    </div>

                                </label>


                                <input type="file"
                                       id="contoh_dokumen"
                                       class="file-upload-input"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">


                                <!-- FILE LAMA -->

                                <div id="current-file"
                                     class="current-file">

                                    <div class="current-file-info">

                                        <i id="current-file-icon"
                                           class="fas fa-file-alt current-file-icon">
                                        </i>

                                        <span id="current-file-name"
                                              class="current-file-name">
                                        </span>

                                    </div>


                                    <a id="current-file-link"
                                       href="#"
                                       target="_blank"
                                       class="current-file-link">

                                        <i class="fas fa-eye mr-1"></i>
                                        Lihat

                                    </a>

                                </div>

                            </div>


                            <div class="form-hint">

                                Saat mengubah data, upload file baru hanya jika ingin mengganti
                                contoh dokumen yang lama.

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- FOOTER -->

            <div class="modal-footer modal-master-footer">

                <button type="button"
                        class="btn btn-master-cancel"
                        data-dismiss="modal">

                    <i class="fas fa-times mr-1"></i>
                    Batal

                </button>


                <button type="button"
                        class="btn btn-master-save"
                        id="btn-submit-jenis-dokumen"
                        onclick="submitJenisDokumen()">

                    <i class="fas fa-save mr-1"></i>
                    Simpan Data

                </button>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('footer'); ?>

    <!-- DataTables -->

    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables/jquery.dataTables.min.js"></script>

    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>

    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<script>

    var tableJenisDokumen;


    /* =========================================================
       LOAD DATA
    ========================================================= */

    function loadDataJenisDokumen()
    {
        tableJenisDokumen = $('#data-master-jenis-dokumen').DataTable({

            processing: true,

            responsive: true,

            destroy: true,

            ajax: {

                url: "<?php echo e(route('master-jenis-dokumen.data')); ?>",

                type: "POST",

                data: {
                    _token: "<?php echo e(csrf_token()); ?>"
                },

                dataSrc: ''

            },

            columns: [

                {
                    data: 'button',
                    name: 'button',
                    orderable: false,
                    searchable: false
                },


                {
                    data: 'nama_layanan',
                    name: 'nama_layanan',

                    render: function(data)
                    {
                        if (!data)
                        {
                            return '<span class="text-muted">-</span>';
                        }

                        return `
                            <span class="service-badge">
                                <i class="fas fa-layer-group"></i>
                                ${data}
                            </span>
                        `;
                    }
                },


                {
                    data: 'nama_dokumen',
                    name: 'nama_dokumen',

                    render: function(data)
                    {
                        return `
                            <div class="document-name">
                                ${data ?? '-'}
                            </div>
                        `;
                    }
                },


                {
                    data: 'keterangan',
                    name: 'keterangan',

                    render: function(data)
                    {
                        if (!data)
                        {
                            return '<span class="text-muted">Tidak ada keterangan</span>';
                        }

                        return `
                            <div class="document-description">
                                ${data}
                            </div>
                        `;
                    }
                },


                {
                    data: 'contoh_dokumen_url',
                    name: 'contoh_dokumen',

                    render: function(data, type, row)
                    {
                        if (!data)
                        {
                            return '<span class="text-muted">Belum ada file</span>';
                        }

                        return `
                            <a href="${data}"
                               target="_blank"
                               class="example-link"
                               title="${row.contoh_dokumen_nama ?? 'Lihat Dokumen'}">

                                <i class="fas fa-file-alt"></i>

                                <span class="file-name">
                                    ${row.contoh_dokumen_nama ?? 'Lihat Dokumen'}
                                </span>

                            </a>
                        `;
                    }
                }

            ],


            language: {

                search: "Cari:",

                lengthMenu: "Tampilkan _MENU_ data",

                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",

                infoEmpty: "Tidak ada data",

                zeroRecords: "Data tidak ditemukan",

                emptyTable: "Belum ada data jenis dokumen",

                paginate: {

                    first: "Awal",

                    last: "Akhir",

                    next: "›",

                    previous: "‹"

                }

            },


            pageLength: 10,


            order: [
                [1, 'asc']
            ]

        });
    }


    /* =========================================================
       TAMBAH DATA
    ========================================================= */

    function tambahJenisDokumen()
    {
        resetFormJenisDokumen();


        $('#modal-title-jenis-dokumen')
            .html('Tambah Jenis Dokumen');


        $('#btn-submit-jenis-dokumen')
            .html('<i class="fas fa-save mr-1"></i> Simpan Data');


        $('#modal-master-jenis-dokumen')
            .modal('show');
    }


    /* =========================================================
       UBAH DATA
    ========================================================= */

    function changeJenisDokumen(id)
    {
        resetFormJenisDokumen();


        $.ajax({

            url: "<?php echo e(route('master-jenis-dokumen.detail')); ?>",

            type: "POST",

            data: {

                id: id,

                _token: "<?php echo e(csrf_token()); ?>"

            },


            success: function(response)
            {
                if (response)
                {
                    $('#id')
                        .val(response.id);


                    $('#id_master_layanan')
                        .val(response.id_master_layanan);


                    $('#nama_dokumen')
                        .val(response.nama_dokumen);


                    $('#keterangan')
                        .val(response.keterangan);


                    /*
                     * File lama
                     */

                    if (response.contoh_dokumen_url)
                    {
                        $('#current-file')
                            .css('display', 'flex');


                        $('#current-file-name')
                            .text(response.contoh_dokumen_nama);


                        $('#current-file-link')
                            .attr(
                                'href',
                                response.contoh_dokumen_url
                            );
                    }


                    $('#modal-title-jenis-dokumen')
                        .html('Ubah Jenis Dokumen');


                    $('#btn-submit-jenis-dokumen')
                        .html(
                            '<i class="fas fa-save mr-1"></i> Simpan Perubahan'
                        );


                    $('#modal-master-jenis-dokumen')
                        .modal('show');
                }
                else
                {
                    Swal.fire({

                        icon: 'warning',

                        title: 'Data Tidak Ditemukan',

                        text: 'Data jenis dokumen tidak ditemukan.'

                    });
                }
            },


            error: function(xhr)
            {
                Swal.fire({

                    icon: 'error',

                    title: 'Oopps..',

                    text: 'Gagal mengambil detail data.'

                });
            }

        });
    }


    /* =========================================================
       SUBMIT
    ========================================================= */

    function submitJenisDokumen()
    {
        var id                  = $('#id').val();

        var id_master_layanan   = $('#id_master_layanan').val();

        var nama_dokumen        = $('#nama_dokumen').val();

        var keterangan          = $('#keterangan').val();

        var file                = $('#contoh_dokumen')[0].files[0];


        /*
         * Validasi layanan
         */

        if (id_master_layanan == '')
        {
            Swal.fire({

                icon: 'warning',

                title: 'Perhatian',

                text: 'Jenis layanan wajib dipilih.'

            });


            $('#id_master_layanan').focus();

            return;
        }


        /*
         * Validasi nama
         */

        if (nama_dokumen == '')
        {
            Swal.fire({

                icon: 'warning',

                title: 'Perhatian',

                text: 'Nama dokumen wajib diisi.'

            });


            $('#nama_dokumen').focus();

            return;
        }


        /*
         * Validasi file
         */

        if (file)
        {
            var allowedExtensions = [
                'pdf',
                'doc',
                'docx',
                'xls',
                'xlsx',
                'ppt',
                'pptx'
            ];


            var fileName = file.name;

            var fileExtension =
                fileName
                    .split('.')
                    .pop()
                    .toLowerCase();


            if ($.inArray(fileExtension, allowedExtensions) === -1)
            {
                Swal.fire({

                    icon: 'warning',

                    title: 'Format File Tidak Sesuai',

                    text: 'File harus berformat PDF, DOC, DOCX, XLS, XLSX, PPT atau PPTX.'

                });

                return;
            }


            /*
             * 10 MB
             */

            if (file.size > 10 * 1024 * 1024)
            {
                Swal.fire({

                    icon: 'warning',

                    title: 'Ukuran File Terlalu Besar',

                    text: 'Ukuran file maksimal adalah 10 MB.'

                });

                return;
            }
        }


        /*
         * FormData
         */

        var formData = new FormData();


        formData.append(
            'id',
            id
        );


        formData.append(
            'id_master_layanan',
            id_master_layanan
        );


        formData.append(
            'nama_dokumen',
            nama_dokumen
        );


        formData.append(
            'keterangan',
            keterangan
        );


        formData.append(
            '_token',
            "<?php echo e(csrf_token()); ?>"
        );


        /*
         * Jika ada file
         */

        if (file)
        {
            formData.append(
                'contoh_dokumen',
                file
            );
        }


        /*
         * Button loading
         */

        var button = $('#btn-submit-jenis-dokumen');


        button
            .prop('disabled', true)
            .html(
                '<i class="fas fa-spinner fa-spin mr-1"></i> Mengupload...'
            );


        /*
         * AJAX
         */

        $.ajax({

            url: "<?php echo e(route('master-jenis-dokumen.submit')); ?>",

            type: "POST",

            data: formData,

            processData: false,

            contentType: false,


            success: function(response)
            {
                if (response.status == 'success')
                {
                    $('#modal-master-jenis-dokumen')
                        .modal('hide');


                    Swal.fire({

                        icon: 'success',

                        title: response.title,

                        text: response.message,

                        timer: 1500,

                        showConfirmButton: false

                    });


                    loadDataJenisDokumen();
                }
                else
                {
                    Swal.fire({

                        icon: 'error',

                        title: response.title,

                        text: response.message

                    });
                }
            },


            error: function(xhr)
            {
                var message =
                    'Terjadi kesalahan saat memproses data.';


                /*
                 * Laravel validation error
                 */

                if (
                    xhr.responseJSON
                    &&
                    xhr.responseJSON.errors
                )
                {
                    var errors = xhr.responseJSON.errors;

                    var firstError = Object.values(errors)[0];

                    if (firstError && firstError.length > 0)
                    {
                        message = firstError[0];
                    }
                }
                else if (
                    xhr.responseJSON
                    &&
                    xhr.responseJSON.message
                )
                {
                    message = xhr.responseJSON.message;
                }


                Swal.fire({

                    icon: 'error',

                    title: 'Oopps..',

                    text: message

                });
            },


            complete: function()
            {
                button
                    .prop('disabled', false)
                    .html(
                        '<i class="fas fa-save mr-1"></i> Simpan Data'
                    );
            }

        });
    }


    /* =========================================================
       HAPUS DATA
    ========================================================= */

    function removeJenisDokumen(id)
    {
        Swal.fire({

            icon: 'warning',

            title: 'Hapus Data?',

            text: 'Data akan dihapus dari daftar aktif.',

            showCancelButton: true,

            confirmButtonColor: '#006a37',

            cancelButtonColor: '#64748b',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed)
            {
                $.ajax({

                    url: "<?php echo e(route('master-jenis-dokumen.destroy')); ?>",

                    type: "POST",

                    data: {

                        id: id,

                        _token: "<?php echo e(csrf_token()); ?>"

                    },


                    success: function(response)
                    {
                        if (response.status == 'success')
                        {
                            Swal.fire({

                                icon: 'success',

                                title: response.title,

                                text: response.message,

                                timer: 1500,

                                showConfirmButton: false

                            });


                            loadDataJenisDokumen();
                        }
                        else
                        {
                            Swal.fire({

                                icon: 'error',

                                title: response.title,

                                text: response.message

                            });
                        }
                    },


                    error: function(xhr)
                    {
                        Swal.fire({

                            icon: 'error',

                            title: 'Oopps..',

                            text: 'Gagal menghapus data.'

                        });
                    }

                });
            }

        });
    }


    /* =========================================================
       RESET FORM
    ========================================================= */

    function resetFormJenisDokumen()
    {
        $('#id')
            .val('');


        $('#id_master_layanan')
            .val('');


        $('#nama_dokumen')
            .val('');


        $('#keterangan')
            .val('');


        $('#contoh_dokumen')
            .val('');


        $('#current-file')
            .hide();


        $('#current-file-name')
            .text('');


        $('#current-file-link')
            .attr('href', '#');


        $('#btn-submit-jenis-dokumen')
            .prop('disabled', false)
            .html(
                '<i class="fas fa-save mr-1"></i> Simpan Data'
            );
    }


    /* =========================================================
       MODAL HIDDEN
    ========================================================= */

    $('#modal-master-jenis-dokumen')
        .on(
            'hidden.bs.modal',
            function()
            {
                resetFormJenisDokumen();
            }
        );


    /* =========================================================
       FILE CHANGE
    ========================================================= */

    $('#contoh_dokumen')
        .on(
            'change',
            function()
            {
                if (this.files && this.files.length > 0)
                {
                    var fileName =
                        this.files[0].name;


                    $('#current-file')
                        .css('display', 'flex');


                    $('#current-file-name')
                        .text(
                            'File baru: ' + fileName
                        );


                    $('#current-file-link')
                        .hide();
                }
            }
        );


    /* =========================================================
       INITIAL LOAD
    ========================================================= */

    $(document).ready(function()
    {
        loadDataJenisDokumen();
    });

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/machine/resources/views/contents/master/jenis-dokumen.blade.php ENDPATH**/ ?>