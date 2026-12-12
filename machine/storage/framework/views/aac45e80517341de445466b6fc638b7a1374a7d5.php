

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?php echo e($title); ?></h1>
                </div>
                
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Workflow</a></li>
                        <li class="breadcrumb-item active"><?php echo e($title); ?></li>
                    </ol>
                </div>    
            </div>            
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-success card-outline">
                        <div class="overlay" id="loader-data-pengajuan" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-3">
                                    <select
                                        onchange="loadDataPengajuan()"
                                        name="filter_status"
                                        id="filter_status"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Status Pengajuan --
                                        </option>

                                        <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($stat->id); ?>">
                                                <?php echo e($stat->nama_status); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select
                                        onchange="loadDataPengajuan()"
                                        name="filter_jenis_dokumen"
                                        id="filter_jenis_dokumen"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Jenis Pengajuan --
                                        </option>

                                        <?php $__currentLoopData = $jenis_dokumen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dokumen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($dokumen->id); ?>">
                                                <?php echo e($dokumen->nama_dokumen); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select
                                        onchange="loadDataPengajuan()"
                                        name="filter_unit"
                                        id="filter_unit"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Unit Pemohon --
                                        </option>

                                        <?php $__currentLoopData = $unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $div): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($div->id); ?>">
                                                <?php echo e($div->nama_unit_kerja); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-success float-right" onclick="openModalFormPengajuan()"> <i class="fas fa-plus-circle"></i> &nbsp; Buat Pengajuan</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-pengajuan" class="text-xs table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 15%">Kode</th>
                                            <th class="text-center align-middle" style="width: 30%">Judul Pengajuan</th>
                                            <th class="text-center align-middle" style="width: 5%">Jenis</th>
                                            <th class="text-center align-middle" style="width: 20%">Pemohon</th>
                                            <th class="text-center align-middle" style="width: 10%">Status</th>
                                            <th class="text-center align-middle" style="width: 15%">Diperbarui</th>
                                            <th class="text-center align-middle" style="width: 5%">#</th>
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

<?php echo $__env->make('contents.workflow.form-pengajuan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>
    <!-- DataTables  & Plugins -->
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
            loadDataPengajuan()
        })

        function loadDataPengajuan()
        {
            $('#loader-data-pengajuan').show()

            var status          = $('#filter_status').val()
            var jenis_dokumen   = $('#filter_jenis_dokumen').val()
            var unit_pemohon    = $('#filter_unit').val()

            $.post('<?php echo e(route('workflow.data-pengajuan')); ?>', {status, jenis_dokumen, unit_pemohon, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

                $("#data-pengajuan").DataTable().destroy();

                $("#data-pengajuan").DataTable({
                    data: e,
                    paging: false,
                    lengthChange: false,
                    searching: true,
                    ordering: false,
                    info: false,
                    autoWidth: false,
                    responsive: false,
                    columns: [
                            { data: 'code', className:"text-center align-middle"},
                            { data: 'judul', className:"align-middle"},
                            { data: 'nama_dokumen', className:"align-middle text-center"},
                            { data: 'nama_unit_kerja', className:"align-middle"},
                            { data: 'status_style', className:"align-middle text-center"},
                            { data: 'last_updated', className:"align-middle text-center"},
                            { data: 'btn', className:"align-middle text-center"},
                    ],
                    buttons: ["csv", "excel", "pdf", "print"],
                })
                .buttons()
                .container()
                .appendTo("#data-pengajuan_wrapper .col-md-6:eq(0)");

                $('#loader-data-pengajuan').hide()

            });
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/workflow/pengajuan.blade.php ENDPATH**/ ?>