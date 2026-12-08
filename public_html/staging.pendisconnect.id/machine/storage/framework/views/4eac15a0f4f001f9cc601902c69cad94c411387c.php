

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <style>
        .master-unit-card {
            border-top: 3px solid #006a37;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        }

        .master-unit-card .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 14px 18px;
        }

        .master-unit-card .card-title {
            font-size: 15px;
            font-weight: 600;
            color: #343a40;
        }

        .master-unit-card .card-body {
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

        #data-unit-kerja {
            width: 100% !important;
        }

        #data-unit-kerja thead th {
            background: #f7f9f8;
            color: #495057;
            border-bottom: 1px solid #dee2e6;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .2px;
            padding: 11px 10px;
        }

        #data-unit-kerja tbody td {
            font-size: 13px;
            padding: 11px 10px;
            vertical-align: middle;
        }

        #data-unit-kerja tbody tr:hover {
            background-color: #f9fbfa;
        }

        .unit-form-actions {
            border-top: 1px solid #edf0ee;
            padding-top: 15px;
            margin-top: 20px;
        }

        .btn-unit-reset {
            border-radius: 5px;
            font-size: 13px;
            padding: 7px 15px;
        }

        .btn-unit-submit {
            border-radius: 5px;
            font-size: 13px;
            padding: 7px 18px;
        }

        .unit-required {
            color: #dc3545;
        }

        .unit-empty-state {
            color: #6c757d;
            font-size: 13px;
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

        .unit-action-button {
            min-width: 36px;
        }

        .unit-form-mode {
            font-size: 11px;
            font-weight: 500;
            color: #6c757d;
            margin-left: 5px;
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

                <!-- Data -->
                <div class="col-lg-8">
                    <div class="card master-unit-card">

                        <div class="overlay" id="loader-unit-kerja" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i>
                        </div>

                        <div class="card-header">
                            <h3 class="card-title">
                                Data Unit Kerja
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-unit-kerja"
                                       class="table table-bordered table-hover text-sm">

                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 8%">
                                                Aksi
                                            </th>
                                            <th class="align-middle" style="width: 32%">
                                                Unit Kerja
                                            </th>
                                            <th class="align-middle" style="width: 60%">
                                                Catatan
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody></tbody>

                                </table>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Form -->
                <div class="col-lg-4">
                    <div class="card master-unit-card">

                        <div class="overlay" id="loader-form-unit" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i>
                        </div>

                        <div class="card-header">
                            <h3 class="card-title">
                                <span id="form-title">
                                    Tambah Unit Kerja
                                </span>
                            </h3>
                        </div>

                        <div class="card-body">

                            <input type="hidden" id="id" value="">

                            <div class="form-group">
                                <label for="nama" class="form-label">
                                    Unit Kerja
                                    <span class="unit-required">*</span>
                                </label>

                                <input type="text"
                                       id="nama"
                                       class="form-control"
                                       placeholder="Masukkan nama unit kerja"
                                       autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="catatan" class="form-label">
                                    Catatan
                                </label>

                                <textarea id="catatan"
                                          class="form-control"
                                          placeholder="Masukkan catatan jika diperlukan"></textarea>
                            </div>

                            <div class="unit-form-actions">
                                <button type="button"
                                        onclick="resetForm()"
                                        class="btn btn-danger btn-unit-reset">
                                    <i class="fas fa-redo-alt mr-1"></i>
                                    Reset
                                </button>

                                <button type="button"
                                        onclick="submitUnitKerja()"
                                        class="btn btn-success float-right btn-unit-submit">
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
        loadDataUnitKerja();
    });


    /**
     * Load Data Unit Kerja
     */
    function loadDataUnitKerja()
    {
        $('#loader-unit-kerja').show();

        $.post('<?php echo e(route('unit-kerja.data')); ?>', {
            _token: '<?php echo e(csrf_token()); ?>'
        }, function (e) {

            if ($.fn.DataTable.isDataTable('#data-unit-kerja')) {
                $('#data-unit-kerja').DataTable().destroy();
            }

            $('#data-unit-kerja').DataTable({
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
                    emptyTable: "Belum ada data Unit Kerja",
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
                        data: 'nama',
                        className: 'align-middle'
                    },
                    {
                        data: 'catatan',
                        className: 'align-middle',
                        defaultContent: '-'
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
            .appendTo('#data-unit-kerja_wrapper .col-md-6:eq(0)');

            $('#loader-unit-kerja').hide();

        }).fail(function () {

            $('#loader-unit-kerja').hide();

            Toast.fire({
                icon: 'error',
                title: 'Gagal mengambil data Unit Kerja'
            });
        });
    }


    /**
     * Hapus Unit Kerja
     */
    function removeUnit(id)
    {
        swal({
            title: "Hapus Unit Kerja Ini?",
            text: "Unit Kerja Tidak Bisa Dipulihkan Setelah Dihapus. Lanjutkan?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#2b982b",
            confirmButtonText: "Ya, Lanjutkan!",
            cancelButtonText: "Batal",
            closeOnConfirm: true
        }, function () {

            $.post('<?php echo e(route('unit-kerja.destroy')); ?>', {
                id: id,
                _token: '<?php echo e(csrf_token()); ?>'
            }, function (e) {

                if (e.status == "success" || e.status === true) {

                    Toast.fire({
                        icon: 'success',
                        title: e.message || 'Unit Kerja Berhasil Dihapus'
                    });

                    loadDataUnitKerja();
                }
                else {

                    Toast.fire({
                        icon: 'error',
                        title: e.message || 'Data Unit Kerja gagal dihapus'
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
     * Submit Unit Kerja
     */
    function submitUnitKerja()
    {
        var id      = $('#id').val();
        var nama    = $('#nama').val().trim();
        var catatan = $('#catatan').val();

        if (nama === '') {

            Toast.fire({
                icon: 'warning',
                title: 'Unit Kerja wajib diisi'
            });

            $('#nama').focus();

            return;
        }

        $('#loader-form-unit').show();

        $.post('<?php echo e(route('unit-kerja.submit')); ?>', {
            id: id,
            nama: nama,
            catatan: catatan,
            _token: '<?php echo e(csrf_token()); ?>'
        }, function (e) {

            $('#loader-form-unit').hide();

            if (e.status == "success" || e.status === true) {

                Toast.fire({
                    icon: 'success',
                    title: e.message || 'Unit Kerja Berhasil Disimpan'
                });

                resetForm();
                loadDataUnitKerja();

            }
            else {

                Toast.fire({
                    icon: 'error',
                    title: e.message || 'Data Unit Kerja gagal disimpan'
                });
            }

        }).fail(function () {

            $('#loader-form-unit').hide();

            Toast.fire({
                icon: 'error',
                title: 'Terjadi kesalahan saat menyimpan data'
            });

        });
    }


    /**
     * Detail / Edit Unit Kerja
     */
    function changeUnitKerja(id)
    {
        $('#loader-form-unit').show();

        $.post('<?php echo e(route('unit-kerja.detail')); ?>', {
            id: id,
            _token: '<?php echo e(csrf_token()); ?>'
        }, function (e) {

            $('#loader-form-unit').hide();

            if (!e) {

                Toast.fire({
                    icon: 'error',
                    title: 'Data Unit Kerja tidak ditemukan'
                });

                return;
            }

            $('#id').val(e.id);
            $('#nama').val(e.nama);
            $('#catatan').val(e.catatan);

            $('#form-title').text('Ubah Unit Kerja');
            $('#form-mode').text('Mode Edit');

            $('#nama').focus();

        }).fail(function () {

            $('#loader-form-unit').hide();

            Toast.fire({
                icon: 'error',
                title: 'Gagal mengambil detail Unit Kerja'
            });

        });
    }


    /**
     * Reset Form
     */
    function resetForm()
    {
        $('#loader-form-unit').show();

        $('#id').val('');
        $('#nama').val('');
        $('#catatan').val('');

        $('#form-title').text('Tambah Unit Kerja');
        $('#form-mode').text('Data Baru');

        $('#loader-form-unit').hide();

        $('#nama').focus();
    }

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/master/unit.blade.php ENDPATH**/ ?>