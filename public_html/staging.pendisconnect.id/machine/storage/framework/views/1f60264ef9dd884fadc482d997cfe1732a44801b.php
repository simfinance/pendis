

<?php $__env->startSection('header'); ?>
    <style>
        /* =========================================================
           DETAIL NOTIFIKASI - CLEAN KEMENAG STYLE
        ========================================================= */
        .notification-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            background: #ffffff;
            margin-bottom: 25px;
        }

        .notification-header {
            background: linear-gradient(135deg, #064e3b 0%, #006a37 65%, #008746 100%);
            color: #ffffff;
            padding: 20px 25px;
            border-bottom: none;
            display: flex;
            align-items: center;
        }

        .notification-icon-box {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 20px;
            margin-right: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .notification-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            line-height: 1.2;
        }

        .notification-subtitle {
            font-size: 12px;
            color: #d1fae5;
            margin-top: 4px;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .message-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            color: #334155;
            line-height: 1.7;
            font-size: 14px;
            position: relative;
        }

        .message-box::before {
            content: "\f10d";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            top: -12px;
            left: 20px;
            background: #ffffff;
            color: #cbd5e1;
            padding: 0 10px;
            font-size: 18px;
        }

        .submission-link-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
        }
        
        .submission-link-box:hover {
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.1);
            transform: translateY(-2px);
        }

        .status-timeline {
            position: relative;
            padding-left: 30px;
        }

        .status-timeline::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 5px;
            bottom: -5px;
            width: 2px;
            background: #e2e8f0;
        }

        .status-item {
            position: relative;
            margin-bottom: 20px;
        }

        .status-item:last-child {
            margin-bottom: 0;
        }

        .status-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 4px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid #006a37;
            z-index: 1;
        }

        .status-item.pending::before { border-color: #94a3b8; }
        .status-item.pending .status-title { color: #94a3b8; }

        .status-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .status-time {
            font-size: 12px;
            color: #64748b;
        }

        .badge-kemenag {
            display: inline-block;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
        
        .btn-kemenag-primary {
            background: #006a37;
            border: 1px solid #006a37;
            color: #ffffff;
            border-radius: 6px;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.2s;
        }
        
        .btn-kemenag-primary:hover {
            background: #00552d;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.2);
        }

        .btn-kemenag-outline {
            color: #475569;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.2s;
        }
        
        .btn-kemenag-outline:hover {
            background: #f1f5f9;
            color: #1e293b;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    
    <!-- Header Content -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark">Detail Notifikasi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>" style="color: #64748b;">Dashboard</a></li>
                        <li class="breadcrumb-item active" style="color: #006a37;">Detail Notifikasi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                
                <!-- Kolom Utama: Isi Notifikasi -->
                <div class="col-lg-8">
                    <div class="card notification-card">
                        
                        <div class="notification-header">
                            <div class="notification-icon-box">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>
                                <h3 class="notification-title text-white"><?php echo e($notification->title); ?></h3>
                                <div class="notification-subtitle"><i class="fas fa-shield-alt mr-1"></i> Notifikasi Sistem</div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            
                            <!-- Metadata -->
                            <div class="row mb-4">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="info-label">Kategori Notifikasi</div>
                                    <span class="badge-kemenag text-uppercase"><?php echo e($notification->type); ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-label">Waktu Diterima</div>
                                    <div class="font-weight-bold text-dark">
                                        <i class="far fa-calendar-alt mr-1 text-muted"></i> 
                                        <?php echo e(optional($notification->created_at)->format('d M Y, H:i')); ?>

                                    </div>
                                </div>
                            </div>

                            <hr style="border-color: #f1f5f9; margin-bottom: 25px;">

                            <!-- Pesan -->
                            <div class="mb-4">
                                <div class="info-label mb-3">Isi Pesan</div>
                                <div class="message-box">
                                    <?php echo e($notification->message); ?>

                                </div>
                            </div>

                            <!-- Tautan Pengajuan (Jika Ada) -->
                            <?php if(!empty($notification->submission_id)): ?>
                                <div class="info-label mb-2">Terkait Pengajuan</div>
                                <div class="submission-link-box">
                                    <div class="d-flex align-items-center">
                                        <div class="mr-3" style="width: 40px; height: 40px; background: #ffffff; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #047857; font-size: 18px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                                            <i class="fas fa-file-signature"></i>
                                        </div>
                                        <div>
                                            <div class="font-weight-bold text-dark" style="font-size: 15px;">Submission #<?php echo e($notification->submission_id); ?></div>
                                            <div class="text-muted" style="font-size: 12px;">Klik tombol di samping untuk melihat detail dokumen.</div>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(route('submission.show', ['id' => $notification->submission_id])); ?>" class="btn btn-kemenag-primary btn-sm px-3">
                                        Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

                <!-- Kolom Samping: Status & Log -->
                <div class="col-lg-4">
                    <div class="card notification-card">
                        <div class="card-header bg-white" style="border-bottom: 1px solid #f1f5f9; padding: 18px 20px;">
                            <h3 class="card-title font-weight-bold" style="color: #1e293b; font-size: 16px;">
                                <i class="fas fa-info-circle mr-2 text-info"></i> Log Status
                            </h3>
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="status-timeline">
                                
                                <!-- Status: Terkirim -->
                                <div class="status-item">
                                    <div class="status-title">Terkirim ke Pengguna</div>
                                    <div class="status-time">
                                        <?php echo e(optional($notification->created_at)->format('d M Y, H:i')); ?>

                                    </div>
                                </div>

                                <!-- Status: Dibaca -->
                                <?php if(!empty($notification->read_at)): ?>
                                    <div class="status-item">
                                        <div class="status-title text-success">Telah Dibaca</div>
                                        <div class="status-time">
                                            <?php echo e(optional($notification->read_at)->format('d M Y, H:i')); ?>

                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="status-item pending">
                                        <div class="status-title">Belum Dibaca</div>
                                        <div class="status-time">-</div>
                                    </div>
                                <?php endif; ?>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/notifications/detail.blade.php ENDPATH**/ ?>