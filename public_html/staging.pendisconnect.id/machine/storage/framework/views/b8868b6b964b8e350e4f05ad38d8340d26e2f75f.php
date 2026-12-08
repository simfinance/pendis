

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <style>
        .master-layanan-card {
            border-top: 3px solid #006a37;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        }

        .master-layanan-card .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 14px 18px;
        }

        .master-layanan-card .card-title {
            font-size: 15px;
            font-weight: 600;
            color: #343a40;
        }

        .master-layanan-card .card-body {
            padding: 18px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 5px;
            border-color: #ced4da;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #006a37;
            box-shadow: 0 0 0 .15rem rgba(0, 106, 55, .12);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 105px;
        }

        #data-layanan {
            width: 100% !important;
        }

        #data-layanan thead th {
            background: #f7f9f8;
            color: #495057;
            border-bottom: 1px solid #dee2e6;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .2px;
            padding: 11px 10px;
        }

        #data-layanan tbody td {
            font-size: 13px;
            padding: 11px 10px;
            vertical-align: middle;
        }

        #data-layanan tbody tr:hover {
            background-color: #f9fbfa;
        }

        .unit-form-actions {
            border-top: 1px solid #edf0ee;
            padding-top: 15px;
            margin-top: 20px;
        }

        .btn-layanan-reset {
            border-radius: 5px;
            font-size: 13px;
            padding: 7px 15px;
        }

        .btn-layanan-submit {
            border-radius: 5px;
            font-size: 13px;
            padding: 7px 18px;
        }

        .required {
            color: #dc3545;
        }

        .form-mode {
            font-size: 11px;
            font-weight: 500;
            color: #6c757d;
            margin-left: 5px;
        }

        .status-select {
            cursor: pointer;
        }

        .badge-status {
            font-size: 11px;
            font-weight: 500;
            padding: 5px 9px;
        }

        .dataTables_wrapper .dt-buttons .btn {
            font-size: 12px;
            padding: 4px 9px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 4px 8px;
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
        }

        .dropdown-menu {
            font-size: 13px;
            min-width: 150px;
        }

        .dropdown-item {
            padding: 7px 12px;
        }

        .dropdown-item:hover {
            background: #f1f8f4;
            color: #006a37;
        }
    </style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0"><?php echo e($title); ?></h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0)">Master</a>
                        </li>

                        <li class="breadcrumb-item active">
                            <?php echo e($title); ?>

                        </li>
                    </ol>
                </div>

            </div>

        </div>
    </div>


    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">

                <!-- Data Layanan -->
                <div class="col-lg-8">

                    <div class="card master-layanan-card">

                        <div class="overlay"
                             id="loader-layanan"
                             style="display: none">

                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i>

                        </div>

                        <div class="card-header">

                            <h3 class="card-title">
                                Data Layanan
                            </h3>

                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table id="data-layanan"
                                       class="table table-bordered table-hover text-sm">

                                    <thead>
                                        <tr>

                                            <th class="text-center align-middle"
                                                style="width: 8%">
                                                Aksi
                                            </th>

                                            <th class="align-middle"
                                                style="width: 28%">
                                                Nama Layanan
                                            </th>

                                            <th class="align-middle"
                                                style="width: 44%">
                                                Deskripsi
                                            </th>

                                            <th class="text-center align-middle"
                                                style="width: 20%">
                                                Status
                                            </th>

                                        </tr>
                                    </thead>

                                    <tbody></tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Form Layanan -->
                <div class="col-lg-4">

                    <div class="card master-layanan-card">

                        <div class="overlay"
                             id="loader-form-layanan"
                             style="display: none">

                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i>

                        </div>

                        <div class="card-header">

                            <h3 class="card-title">

                                <span id="form-title">
                                    Tambah Layanan
                                </span>

                                <span id="form-mode"
                                      class="form-mode">
                                    Data Baru
                                </span>

                            </h3>

                        </div>

                        <div class="card-body">

                            <input type="hidden"
                                   id="id"
                                   value="">


                            <!-- Nama Layanan -->
                            <div class="form-group">

                                <label for="nama_layanan"
                                       class="form-label">

                                    Nama Layanan
                                    <span class="required">*</span>

                                </label>

                                <input type="text"
                                       id="nama_layanan"
                                       class="form-control"
                                       placeholder="Masukkan nama layanan"
                                       autocomplete="off">

                            </div>


                            <!-- Deskripsi -->
                            <div class="form-group">

                                <label for="deskripsi"
                                       class="form-label">

                                    Deskripsi

                                </label>

                                <textarea id="deskripsi"
                                          class="form-control"
                                          placeholder="Masukkan deskripsi layanan"></textarea>

                            </div>


                            <!-- Status -->
                            <div class="form-group">

                                <label for="status"
                                       class="form-label">

                                    Status

                                </label>

                                <select id="status"
                                        class="form-control status-select">

                                    <option value="1">
                                        Aktif
                                    </option>

                                    <option value="0">
                                        Tidak Aktif
                                    </option>

                                </select>

                            </div>


                            <!-- Action -->
                            <div class="unit-form-actions">

                                <button type="button"
                                        onclick="resetForm()"
                                        class="btn btn-danger btn-layanan-reset">

                                    <i class="fas fa-redo-alt mr-1"></i>
                                    Reset

                                </button>


                                <button type="button"
                                        onclick="submitLayanan()"
                                        class="btn btn-success float-right btn-layanan-submit">

                                    <i class="fas fa-save mr-1"></i>
                                    Simpan

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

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

    $(function () {

        loadDataLayanan();

    });


    /**
     * Load Data Layanan
     */
    function loadDataLayanan()
    {
        $('#loader-layanan').show();

        $.post('<?php echo e(route('master-layanan.data')); ?>', {

            _token: '<?php echo e(csrf_token()); ?>'

        }, function (e) {

            if ($.fn.DataTable.isDataTable('#data-layanan')) {

                $('#data-layanan').DataTable().destroy();

            }


            $('#data-layanan').DataTable({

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

                    emptyTable: "Belum ada data Layanan",

                    zeroRecords: "Data tidak ditemukan",

                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",

                    infoEmpty: "Tidak ada data",

                    paginate: {

                        previous: "Sebelumnya",

                        next: "Berikutnya"

                    }

                },

                columns: [

                    {
                        data: 'button',

                        className: 'text-center align-middle',

                        orderable: false,

                        searchable: false
                    },

                    {
                        data: 'nama_layanan',

                        className: 'align-middle'
                    },

                    {
                        data: 'deskripsi',

                        className: 'align-middle',

                        defaultContent: '-'
                    },

                    {
                        data: 'status_style',

                        className: 'text-center align-middle',

                        orderable: false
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

            .appendTo('#data-layanan_wrapper .col-md-6:eq(0)');


            $('#loader-layanan').hide();


        }).fail(function () {

            $('#loader-layanan').hide();

            Toast.fire({

                icon: 'error',

                title: 'Gagal mengambil data Layanan'

            });

        });
    }


    /**
     * Hapus Layanan
     */
    function removeLayanan(id)
    {
        swal({

            title: "Hapus Layanan Ini?",

            text: "Data Layanan akan dihapus dan tidak ditampilkan lagi. Lanjutkan?",

            type: "warning",

            showCancelButton: true,

            confirmButtonColor: "#2b982b",

            confirmButtonText: "Ya, Lanjutkan!",

            cancelButtonText: "Batal",

            closeOnConfirm: true

        }, function () {

            $.post('<?php echo e(route('master-layanan.destroy')); ?>', {

                id: id,

                _token: '<?php echo e(csrf_token()); ?>'

            }, function (e) {

                if (e.status == "success" || e.status === true) {

                    Toast.fire({

                        icon: 'success',

                        title: e.message || 'Layanan Berhasil Dihapus'

                    });

                    loadDataLayanan();

                }
                else {

                    Toast.fire({

                        icon: 'error',

                        title: e.message || 'Data Layanan gagal dihapus'

                    });

                }

            }).fail(function () {

                Toast.fire({

                    icon: 'error',

                    title: 'Terjadi kesalahan saat menghapus data'

                });

            });

        });
    }


    /**
     * Submit Layanan
     */
    function submitLayanan()
    {
        var id            = $('#id').val();

        var nama_layanan  = $('#nama_layanan').val().trim();

        var deskripsi     = $('#deskripsi').val();

        var status        = $('#status').val();


        if (nama_layanan === '') {

            Toast.fire({

                icon: 'warning',

                title: 'Nama Layanan wajib diisi'

            });

            $('#nama_layanan').focus();

            return;
        }


        $('#loader-form-layanan').show();


        $.post('<?php echo e(route('master-layanan.submit')); ?>', {

            id: id,

            nama_layanan: nama_layanan,

            deskripsi: deskripsi,

            status: status,

            _token: '<?php echo e(csrf_token()); ?>'

        }, function (e) {

            $('#loader-form-layanan').hide();


            if (e.status == "success" || e.status === true) {

                Toast.fire({

                    icon: 'success',

                    title: e.message || 'Layanan Berhasil Disimpan'

                });

                resetForm();

                loadDataLayanan();

            }
            else {

                Toast.fire({

                    icon: 'error',

                    title: e.message || 'Data Layanan gagal disimpan'

                });

            }

        }).fail(function () {

            $('#loader-form-layanan').hide();

            Toast.fire({

                icon: 'error',

                title: 'Terjadi kesalahan saat menyimpan data'

            });

        });
    }


    /**
     * Detail / Edit Layanan
     */
    function changeLayanan(id)
    {
        $('#loader-form-layanan').show();


        $.post('<?php echo e(route('master-layanan.detail')); ?>', {

            id: id,

            _token: '<?php echo e(csrf_token()); ?>'

        }, function (e) {

            $('#loader-form-layanan').hide();


            if (!e || e.status === 'error') {

                Toast.fire({

                    icon: 'error',

                    title: e.message || 'Data Layanan tidak ditemukan'

                });

                return;
            }


            $('#id').val(e.id);

            $('#nama_layanan').val(e.nama_layanan);

            $('#deskripsi').val(e.deskripsi);

            $('#status').val(e.status);


            $('#form-title').text('Ubah Layanan');

            $('#form-mode').text('Mode Edit');


            $('#nama_layanan').focus();


        }).fail(function () {

            $('#loader-form-layanan').hide();

            Toast.fire({

                icon: 'error',

                title: 'Gagal mengambil detail Layanan'

            });

        });
    }


    /**
     * Reset Form
     */
    function resetForm()
    {
        $('#loader-form-layanan').show();


        $('#id').val('');

        $('#nama_layanan').val('');

        $('#deskripsi').val('');

        $('#status').val('1');


        $('#form-title').text('Tambah Layanan');

        $('#form-mode').text('Data Baru');


        $('#loader-form-layanan').hide();

        $('#nama_layanan').focus();
    }

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/master/layanan.blade.php ENDPATH**/ ?>