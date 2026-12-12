

<?php $__env->startSection('header'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">

    
    <div class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0"><?php echo e($title); ?></h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="#">Workflow</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route('workflow.pengajuan')); ?>">
                                Pengajuan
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


    
    <div class="content">
        <div class="container-fluid">

            <div class="row">

                <div class="col-md-12">

                    
                    <div class="card card-success card-outline">

                        <div class="card-header">

                            <div class="row align-items-center">

                                <div class="col-md-8">

                                    <h3 class="card-title">
                                        <i class="fas fa-file-signature mr-2"></i>
                                        Informasi Pengajuan
                                    </h3>

                                </div>

                                <div class="col-md-4 text-right">
                                    <span class="px-3 py-2 font-weight-bolder" style="color:<?php echo e(getNamaStatus($submission->status, "color")); ?>; background-color: <?php echo e(getNamaStatus($submission->status, "color")); ?>20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;"><?php echo e(getNamaStatus($submission->status, "nama_status")); ?></span>

                                </div>

                            </div>

                        </div>


                        <div class="card-body">

                            <div class="row">

                                
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Kode Pengajuan
                                        </label>

                                        <div class="font-weight-bold">
                                            <?php echo e($submission->code); ?>

                                        </div>

                                    </div>

                                </div>


                                
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Jenis Dokumen
                                        </label>

                                        <div class="font-weight-bold">
                                            <?php echo e($submission->nama_dokumen ?? $submission->jenis_dokumen); ?>

                                        </div>

                                    </div>

                                </div>


                                
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Tipe Pengajuan
                                        </label>

                                        <div class="font-weight-bold">
                                            <?php echo e($submission->nama_pengajuan ?? $submission->tipe_pengajuan); ?>

                                        </div>

                                    </div>

                                </div>


                                
                                <div class="col-md-12">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Judul Pengajuan
                                        </label>

                                        <div class="font-weight-bold">
                                            <?php echo e($submission->judul); ?>

                                        </div>

                                    </div>

                                </div>


                                
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Nama Pemohon/Pengusul
                                        </label>

                                        <div>
                                            <?php echo e($submission->nama_mitra ?: '-'); ?>

                                        </div>

                                    </div>

                                </div>

                                
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Email Pemohon/Pengusul
                                        </label>

                                        <div>
                                            <?php echo e($submission->email_mitra ?: '-'); ?>

                                        </div>

                                    </div>

                                </div>


                                
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Unit Pemohon
                                        </label>

                                        <div>
                                            <?php echo e($submission->nama_unit_kerja ?? $submission->unit_pemohon); ?>

                                        </div>

                                    </div>

                                </div>


                                
                                <div class="col-md-12">

                                    <div class="form-group">

                                        <label class="text-muted">
                                            Deskripsi
                                        </label>

                                        <div class="border rounded p-3 bg-light">

                                            <?php if($submission->ruang_lingkup): ?>

                                                <?php echo nl2br(e($submission->ruang_lingkup)); ?>


                                            <?php else: ?>

                                                <span class="text-muted">
                                                    Belum ada Deskripsi.
                                                </span>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    
                    <div class="card card-success card-outline">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-paperclip mr-2"></i>
                                Dokumen Pengajuan
                            </h3>

                        </div>


                        <div class="card-body">

                            <?php if($submission->dokumen_awal): ?>

                                <div class="d-flex align-items-center">

                                    <div class="mr-3">

                                        <i class="far fa-file-pdf fa-2x text-danger"></i>

                                    </div>

                                    <div class="flex-grow-1">

                                        <div class="font-weight-bold">
                                            Dokumen Awal
                                        </div>

                                        <small class="text-muted">
                                            <?php echo e(basename($submission->dokumen_awal)); ?>

                                        </small>

                                    </div>

                                    <div>

                                        <a href="<?php echo e(route('workflow.document', $submission->id)); ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-danger">
                                            <i class="fas fa-eye mr-1"></i>
                                            Lihat Dokumen
                                        </a>

                                        <a href="<?php echo e(route('workflow.document-download', $submission->id)); ?>"
                                            class="btn btn-sm btn-success">
                                                <i class="fas fa-download mr-1"></i>
                                                Download
                                        </a>

                                    </div>

                                </div>

                            <?php else: ?>

                                <div class="text-center text-muted py-4">

                                    <i class="far fa-file fa-3x mb-3"></i>

                                    <p class="mb-0">
                                        Belum ada dokumen yang diunggah.
                                    </p>

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>


                    
                    <div class="card card-success card-outline">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-history mr-2"></i>
                                Informasi Pengajuan
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="info-box bg-light">

                                        <span class="info-box-icon">
                                            <i class="far fa-calendar-plus"></i>
                                        </span>

                                        <div class="info-box-content">

                                            <span class="info-box-text">
                                                Dibuat
                                            </span>

                                            <span class="info-box-number">

                                                <?php if($submission->created_at): ?>
                                                    <?php echo e(\Carbon\Carbon::parse($submission->created_at)->format('d-m-Y H:i')); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>

                                            </span>

                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="info-box bg-light">

                                        <span class="info-box-icon">
                                            <i class="far fa-calendar-check"></i>
                                        </span>

                                        <div class="info-box-content">

                                            <span class="info-box-text">
                                                Terakhir Diperbarui
                                            </span>

                                            <span class="info-box-number">

                                                <?php if($submission->updated_at): ?>
                                                    <?php echo e(\Carbon\Carbon::parse($submission->updated_at)->format('d-m-Y H:i')); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    
                    <div class="card">

                        <div class="card-body">

                            <a href="<?php echo e(route('workflow.pengajuan')); ?>"
                               class="btn btn-default">

                                <i class="fas fa-arrow-left mr-1"></i>
                                Kembali

                            </a>

                            <a href="<?php echo e(route('workflow.sop.ui', ['id' => $submission->id])); ?>" class="btn btn-primary">
                                <i class="fas fa-project-diagram mr-1"></i>
                                Buka Proses SOP OKH
                            </a>

                            <?php if($submission->status == 0): ?>

                                <button type="button"
                                        class="btn btn-success float-right"
                                        onclick="submitPengajuan(<?php echo e($submission->id); ?>)">

                                    <i class="fas fa-paper-plane mr-1"></i>
                                    Kirim Pengajuan

                                </button>

                            <?php endif; ?>

                        </div>

                    </div>
                </div>

                <div class="col-md-4">
                    <?php echo $__env->make('contents.workflow.history', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>

            </div>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('footer'); ?>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<script>

    function submitPengajuan(id)
    {
        Swal.fire({
            title: 'Kirim Pengajuan?',
            text: 'Pengajuan akan dikirim untuk diproses.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed)
            {
                $.post(
                    '<?php echo e(route('workflow.update-status')); ?>',
                    {
                        id: id,
                        status: 1,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    function(response)
                    {
                        if (response.status === 'success')
                        {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });

                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        }
                        else
                        {
                            Toast.fire({
                                icon: 'error',
                                title: response.message
                            });
                        }
                    }
                );
            }

        });
    }

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/workflow/detail-pengajuan.blade.php ENDPATH**/ ?>