

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />

    <style>
        /* =========================================================
           SUBMISSION INDEX - CLEAN KEMENAG STYLE
        ========================================================= */
        .submission-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);
            overflow: hidden;
        }

        .submission-card .card-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 18px;
            min-height: 58px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .btn-tambah-pengajuan {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 170px;
            height: 38px;
            padding: 0 17px;
            border: 1px solid #00552d !important;
            border-radius: 7px !important;
            background: linear-gradient(135deg, #064e3b 0%, #006a37 55%, #008746 100%) !important;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.01em;
            box-shadow: 0 3px 8px rgba(0, 106, 55, 0.18), inset 0 1px 0 rgba(255,255,255,0.10);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            overflow: hidden;
            text-decoration: none;
        }

        .btn-tambah-pengajuan:hover {
            color: #ffffff !important;
            transform: translateY(-1px);
            filter: brightness(1.04);
            box-shadow: 0 6px 14px rgba(0, 106, 55, 0.24), inset 0 1px 0 rgba(255,255,255,0.12);
            text-decoration: none;
        }

        .btn-tambah-pengajuan .btn-icon {
            width: 22px; height: 22px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 5px;
            background: rgba(255,255,255,0.14);
            font-size: 11px;
        }

        /* TABLE */
        #data-submission { width: 100% !important; border-collapse: separate; border-spacing: 0; }
        #data-submission thead th {
            background: #f8faf9; color: #475569; border-top: none; border-bottom: 1px solid #dfe7e3;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em;
            padding: 11px 10px; white-space: nowrap;
        }
        #data-submission tbody td { border-color: #edf1ef; padding: 12px 10px; color: #334155; vertical-align: middle; font-size: 13px; }
        #data-submission tbody tr:hover { background: #f8fcfa; }

        .status-active { display: inline-block; padding: 4px 12px; font-size: 11px; font-weight: 600; border-radius: 20px; }
        .status-inactive { display: inline-block; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; border-radius: 20px; padding: 4px 12px; font-size: 11px; font-weight: 600; }

        .btn-action { width: 30px; height: 30px; padding: 0; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; }
        .btn-action-edit { color: #006a37; background: #ecfdf5; border: 1px solid #d1fae5; }
        .btn-action-edit:hover { color: #ffffff; background: #006a37; }

        .dataTables_wrapper .dataTables_filter input { border: 1px solid #dfe5e2; border-radius: 6px; padding: 5px 9px; outline: none; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #006a37; box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.08); }
        .dataTables_wrapper .pagination .page-item.active .page-link { background: #006a37; border-color: #006a37; color: #ffffff; }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark"><?php echo e($title); ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="#" style="color: #64748b;">Workflow</a></li>
                        <li class="breadcrumb-item active" style="color: #006a37;"><?php echo e($title); ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card submission-card">
                        
                        <div class="card-header">
                            <a href="<?php echo e(route('submission.input-pengajuan')); ?>" class="btn-tambah-pengajuan">
                                <span class="btn-icon"><i class="fas fa-plus"></i></span>
                                <span>Buat Pengajuan Baru</span>
                            </a>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-submission" class="table table-hover text-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>No. Tracking</th>
                                            <th>Tanggal Pengajuan</th>
                                            <th>Informasi Layanan & SOP</th>
                                            <th>Unit Kerja</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center" style="width: 70px;">Aksi</th>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
    $(function() {
        loadDataSubmission();
    });

    function loadDataSubmission() {
        $.post('<?php echo e(route('submission.data')); ?>', {
            _token: '<?php echo e(csrf_token()); ?>'
        }, function(e){
            $("#data-submission").DataTable().destroy();

            $("#data-submission").DataTable({
                data: e,
                paging: true, lengthChange: true, searching: true, ordering: true, info: true, autoWidth: false, responsive: true,
                order: [[1, "desc"]],
                columns: [
                    { 
                        data: 'nomor_tracking', className: "align-middle font-weight-bold",
                        render: function(data) {
                            return '<span class="text-primary">' + data + '</span>';
                        }
                    },
                    { data: 'tanggal_style', className: "align-middle" },
                    { data: 'layanan_sop', className: "align-middle" },
                    { data: 'nama_unit_kerja', className: "align-middle" },
                    { data: 'status_style', className: "text-center align-middle" },
                    { data: 'btn', className: "text-center align-middle" }
                ]
            });
        });
    }

    function lihatDetail(id) {
        // Akan mengarahkan ke halaman detail pengajuan
        window.location.href = "<?php echo e(url('submission')); ?>/" + id + "/show";
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/submissions/index.blade.php ENDPATH**/ ?>