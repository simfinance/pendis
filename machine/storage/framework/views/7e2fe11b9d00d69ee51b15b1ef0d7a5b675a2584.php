

<?php $__env->startSection('header'); ?>

    <link rel="stylesheet"
          href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

    <style>

        .notification-detail-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .notification-detail-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .08);
        }

        .notification-detail-header {
            background: linear-gradient(
                135deg,
                #00522b 0%,
                #006a37 60%,
                #008746 100%
            );
            color: white;
            padding: 28px;
        }

        .notification-detail-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .notification-detail-title {
            font-size: 21px;
            font-weight: 700;
            margin: 0;
        }

        .notification-detail-date {
            font-size: 12px;
            opacity: .8;
            margin-top: 5px;
        }

        .notification-body {
            padding: 28px;
        }

        .notification-message-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            color: #334155;
            line-height: 1.7;
        }

        .submission-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            margin-top: 25px;
        }

        .submission-card-header {
            background: #f8fafc;
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            color: #334155;
        }

        .submission-info {
            padding: 20px;
        }

        .info-label {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 3px;
        }

        .info-value {
            color: #1e293b;
            font-size: 14px;
            font-weight: 600;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .notification-actions {
            border-top: 1px solid #e2e8f0;
            padding: 20px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        @media(max-width: 576px)
        {
            .notification-detail-header {
                padding: 20px;
            }

            .notification-body {
                padding: 20px;
            }

            .notification-actions {
                padding: 15px 20px;
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .notification-actions .btn {
                width: 100%;
            }
        }

    </style>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

<div class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">

                <h1 class="m-0">
                    Detail Notifikasi
                </h1>

            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('landing-page')); ?>">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        Notifikasi
                    </li>

                    <li class="breadcrumb-item active">
                        Detail
                    </li>

                </ol>

            </div>

        </div>

    </div>

</div>


<section class="content">

    <div class="container-fluid">

        <div class="notification-detail-wrapper">

            <div class="card notification-detail-card">

                
                <div class="notification-detail-header">

                    <div class="d-flex align-items-center">

                        <div class="notification-detail-icon mr-3">

                            <i class="fas fa-bell"></i>

                        </div>

                        <div>

                            <h2 class="notification-detail-title">
                                <?php echo e($notification->title); ?>

                            </h2>

                            <div class="notification-detail-date">

                                <i class="far fa-clock mr-1"></i>

                                <?php echo e(\Carbon\Carbon::parse($notification->created_at)->locale('id')->translatedFormat('d F Y, H:i')); ?>


                            </div>

                        </div>

                    </div>

                </div>


                
                <div class="notification-body">

                    <div class="mb-2">

                        <div class="info-label">
                            Pesan Notifikasi
                        </div>

                    </div>

                    <div class="notification-message-box">

                        <?php echo e($notification->message); ?>


                    </div>


                    <?php if($submission): ?>

                        <div class="submission-card">

                            <div class="submission-card-header">

                                <i class="fas fa-file-alt mr-2 text-success"></i>

                                Informasi Pengajuan

                            </div>


                            <div class="submission-info">

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <div class="info-label">
                                            ID Pengajuan
                                        </div>

                                        <div class="info-value">
                                            #<?php echo e($submission->id); ?>

                                        </div>

                                    </div>


                                    <?php if(isset($submission->code)): ?>

                                        <div class="col-md-6 mb-3">

                                            <div class="info-label">
                                                Kode Pengajuan
                                            </div>

                                            <div class="info-value">
                                                <?php echo e($submission->code); ?>

                                            </div>

                                        </div>

                                    <?php endif; ?>


                                    <?php if(isset($submission->judul)): ?>

                                        <div class="col-md-12 mb-3">

                                            <div class="info-label">
                                                Judul Pengajuan
                                            </div>

                                            <div class="info-value">
                                                <?php echo e($submission->judul); ?>

                                            </div>

                                        </div>

                                    <?php endif; ?>


                                    <?php if(isset($submission->nama_mitra)): ?>

                                        <div class="col-md-6 mb-3">

                                            <div class="info-label">
                                                Nama Mitra
                                            </div>

                                            <div class="info-value">

                                                <?php echo e($submission->nama_mitra ?: '-'); ?>


                                            </div>

                                        </div>

                                    <?php endif; ?>


                                    <?php if(isset($submission->unit_pemohon)): ?>

                                        <div class="col-md-6 mb-3">

                                            <div class="info-label">
                                                Unit Pemohon
                                            </div>

                                            <div class="info-value">

                                                <?php echo e($submission->unit_pemohon ?: '-'); ?>


                                            </div>

                                        </div>

                                    <?php endif; ?>


                                    <?php if(isset($submission->status)): ?>

                                        <div class="col-md-6">

                                            <div class="info-label">
                                                Status
                                            </div>

                                            <div class="info-value">

                                                <?php
                                                    $status = (string) $submission->status;

                                                    $statusText = [
                                                        '0' => 'Draft',
                                                        '1' => 'Pengajuan Baru / Verifikasi OKH',
                                                        '2' => 'Reviu Substansi',
                                                        '3' => 'Legal Drafting',
                                                        '4' => 'Persetujuan Pimpinan',
                                                        '5' => 'Repository / Selesai'
                                                    ];

                                                    $statusLabel = $statusText[$status] ?? 'Status Pengajuan';
                                                ?>

                                                <span class="status-badge bg-light text-success">

                                                    <i class="fas fa-circle mr-1"
                                                       style="font-size:6px;"></i>

                                                    <?php echo e($statusLabel); ?>


                                                </span>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>


                
                <div class="notification-actions">

                    <a href="<?php echo e(url()->previous()); ?>"
                       class="btn btn-light">

                        <i class="fas fa-arrow-left mr-1"></i>

                        Kembali

                    </a>


                    <?php if($submission): ?>

                        <a href="<?php echo e(route('workflow.detail-pengajuan', ['id' => $submission->id])); ?>"
                           class="btn btn-success">

                            <i class="fas fa-external-link-alt mr-1"></i>

                            Lihat Detail Pengajuan

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<script>

    $(document).ready(function()
    {
        /*
         * Setelah halaman detail dibuka,
         * refresh badge notification pada navbar.
         */
        if (typeof loadNotificationCount === 'function')
        {
            loadNotificationCount();
        }

        if (typeof loadNotifications === 'function')
        {
            loadNotifications();
        }
    });

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/notifications/detail.blade.php ENDPATH**/ ?>