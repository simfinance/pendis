

<?php $__env->startSection('header'); ?> 
<!-- DataTables -->
<link rel="stylesheet" href="<?php echo e(asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css')); ?>" />

<style>
    :root {
        --brand-green: #084B3D;
        --brand-green-hover: #06382e;
        --bg-subtle: #f8fafc;
        --border-color: #e2e8f0;
    }

    .content-wrapper {
        background: var(--bg-subtle);
    }

    /* Clean Card Style */
    .card-clean {
        border: 1px solid var(--border-color);
        background: #ffffff;
        border-radius: 12px !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .card-clean .card-header {
        background: transparent;
        border-bottom: 1px solid var(--border-color);
        padding: 1rem 1.25rem;
    }

    .card-clean .card-title {
        font-weight: 600;
        font-size: 1rem;
        color: #1e293b;
    }

    /* Standard Form Controls */
    .form-control-custom {
        border-radius: 8px;
        border: 1px solid var(--border-color);
        padding: 8px 12px;
        font-size: 0.875rem;
    }

    .form-control-custom:focus {
        border-color: var(--brand-green);
        box-shadow: 0 0 0 3px rgba(8, 75, 61, 0.15);
        outline: none;
    }

    /* Clean Action Buttons */
    .btn-custom {
        border-radius: 8px;
        padding: 7px 16px;
        font-weight: 500;
        font-size: 0.875rem;
        border: 1px solid transparent;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .btn-custom-primary {
        background-color: var(--brand-green);
        color: #ffffff;
    }

    .btn-custom-primary:hover {
        background-color: var(--brand-green-hover);
        color: #ffffff;
    }

    .btn-custom-secondary {
        background-color: #ffffff;
        border-color: var(--border-color);
        color: #475569;
    }

    .btn-custom-secondary:hover {
        background-color: #f1f5f9;
        color: #1e293b;
    }

    /* DataTables Export Buttons Adjustment */
    .dt-buttons .btn {
        border-radius: 6px !important;
        font-size: 0.8rem !important;
        padding: 5px 12px !important;
        margin-right: 4px !important;
        background-color: #ffffff !important;
        border: 1px solid var(--border-color) !important;
        color: #475569 !important;
        box-shadow: none !important;
    }

    .dt-buttons .btn:hover {
        background-color: #f1f5f9 !important;
        color: #1e293b !important;
    }

    /* Overlay Loader */
    .overlay-loader {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.7);
        z-index: 10;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 12px;
    }

    .text-brand-green {
        color: var(--brand-green) !important;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header pt-4 pb-2">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark" style="font-size: 1.5rem;"><?php echo e($title); ?></h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="#" class="text-muted">System</a></li>
                        <li class="breadcrumb-item active text-brand-green font-weight-bold"><?php echo e($title); ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">

                
                <div class="col-lg-9">
                    <div class="card card-clean position-relative">

                        <div class="overlay-loader" id="loader-role" style="display: none">
                            <i class="fas fa-2x fa-circle-notch fa-spin text-brand-green"></i>
                        </div>

                        <div class="card-header">
                            <h3 class="card-title m-0">
                                <i class="fas fa-shield-alt mr-2 text-brand-green"></i>Data Role
                            </h3>
                        </div>

                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table id="data-role" class="table table-bordered table-striped w-100">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 15%">Actions</th>
                                            <th class="align-middle" style="width: 85%">Nama Role</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

                
                <div class="col-lg-3">
                    <div class="card card-clean position-relative">

                        <div class="overlay-loader" id="loader-form-role" style="display: none">
                            <i class="fas fa-2x fa-circle-notch fa-spin text-brand-green"></i>
                        </div>

                        <div class="card-header">
                            <h3 class="card-title m-0">
                                <i class="fas fa-plus-circle mr-2 text-brand-green"></i>Tambah Role
                            </h3>
                        </div>

                        <div class="card-body p-3">

                            <div class="form-group mb-3">
                                <label for="add-nama" class="text-xs font-weight-bold text-uppercase text-muted mb-2">
                                    Nama Role
                                </label>
                                <input type="text" id="id" value="none" style="display: none;">
                                <input
                                    type="text"
                                    id="add-nama"
                                    class="form-control form-control-custom"
                                    placeholder="Masukkan nama role"
                                    autocomplete="off">
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <button
                                    onclick="resetForm()"
                                    class="btn btn-custom btn-custom-secondary">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </button>

                                <button
                                    onclick="submitRole()"
                                    class="btn btn-custom btn-custom-primary">
                                    <i class="fas fa-paper-plane mr-1"></i> Submit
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
    <script src="<?php echo e(asset('backend/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-buttons/js/dataTables.buttons.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/jszip/jszip.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/pdfmake/pdfmake.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/pdfmake/vfs_fonts.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-buttons/js/buttons.html5.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-buttons/js/buttons.print.min.js')); ?>"></script>
    <script src="<?php echo e(asset('backend/plugins/datatables-buttons/js/buttons.colVis.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>

<script>
    $(function() {
        loadDataRole();
    });

    function loadDataRole() {
        $('#loader-role').show();

        $.post('<?php echo e(route('master-role.data')); ?>', {
                _token: '<?php echo e(csrf_token()); ?>'
            },
            function(e) {

                if ($.fn.DataTable.isDataTable("#data-role")) {
                    $("#data-role").DataTable().destroy();
                }

                var table = $("#data-role").DataTable({
                    data: e,
                    paging: true,
                    lengthChange: false,
                    searching: true,
                    ordering: false,
                    info: true,
                    autoWidth: false,
                    responsive: true,

                    columns: [{
                            data: 'button',
                            className: "text-center align-middle"
                        },
                        {
                            data: 'nama',
                            className: "align-middle"
                        }
                    ],

                    buttons: ["csv", "excel", "pdf", "print"]
                });

                table.buttons().container().appendTo("#data-role_wrapper .col-md-6:eq(0)");

                $('#loader-role').hide();

            }).fail(function() {
                $('#loader-role').hide();
                console.error("Gagal memuat data role dari server.");
            });
    }

    function submitRole() {

        var id = $('#id').val();
        var nama = $('#add-nama').val();

        if (nama == "") {
            Toast.fire({
                icon: 'warning',
                title: 'Nama Role Wajib Diisi'
            });

            $('#add-nama').focus();
            return;
        }

        $('#loader-form-role').show();

        $.post('<?php echo e(route('master-role.submit')); ?>', {
                nama: nama, 
                id: id,
                _token: '<?php echo e(csrf_token()); ?>'
            },
            function(e) {

                $('#loader-form-role').hide();

                if (e.status == "success") {
                    Toast.fire({
                        icon: 'success',
                        title: 'Role Berhasil Ditambahkan'
                    });

                    resetForm();
                    loadDataRole();
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: e.message
                    });
                }

            }).fail(function() {
                $('#loader-form-role').hide();
            });
    }

    function removeRole(id) {
        swal({
            title: "Hapus Role Ini?",
            text: "Role Tidak Bisa Dipulihkan Setelah Dihapus. Lanjutkan?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#084B3D",
            confirmButtonText: "Ya, Lanjutkan!",
            closeOnConfirm: true
        }, function() {

            $.post('<?php echo e(route('master-role.destroy')); ?>', { 
                    id: id, 
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                function(e) {

                    if (e.status == "success") {
                        Toast.fire({
                            icon: 'success',
                            title: e.message
                        });

                        loadDataRole();
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: e.message
                        });
                    }

                });

        });
    }

    function editRole(id, nama)
    {
        console.log(id, nama)
        $('#id').val(id);
        $('#add-nama').val(nama);
        $('#add-nama').focus();   
    }

    function resetForm()
    {
        $('#id').val("none");
        $('#add-nama').val("");
        $('#add-nama').focus();
    }
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/contents/system/role.blade.php ENDPATH**/ ?>