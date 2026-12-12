
<div class="card card-outline card-primary">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-history mr-2"></i>
            Riwayat Proses
        </h3>

    </div>

    <div class="card-body">

        <div class="timeline timeline-inverse">

            <?php if(isset($histories) && count($histories) > 0): ?>

            <?php $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div>

                <?php if($history->status_tujuan == 1): ?>
                    <i class="fas fa-paper-plane bg-success"></i>

                    <div class="timeline-item">

                        <span class="time">
                            <i class="far fa-paper-clock"></i>
                            <?php echo e(date('d/m/Y H:i', strtotime($history->created_at))); ?>

                        </span>

                        <h3 class="timeline-header">
                            <span style="color:<?php echo e(getNamaStatus($history->status_tujuan, "color")); ?>; background-color: <?php echo e(getNamaStatus($history->status_tujuan, "color")); ?>20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600">
                                Pengajuan Baru
                            </span>
                        </h3>

                        
                        <?php if(!empty($history->userid)): ?>
                        <div class="px-3 pt-2">
                            <small class="text-muted">
                                <i class="fas fa-user mr-1"></i>
                                Oleh: <strong><?php echo e(getNamaUser($history->userid)); ?></strong>
                            </small>
                        </div>
                        <?php endif; ?>

                        <div class="timeline-body">
                            <?php echo e($history->activity); ?>

                            <?php if(!empty($history->catatan)): ?>
                            Catatan: <?php echo nl2br(e($history->catatan)); ?>

                            <?php endif; ?>

                        </div>

                    </div>
                <?php else: ?>
                    <i class="fas fa-circle" style="color:<?php echo e(getNamaStatus($history->status_tujuan, "color")); ?>; background-color: <?php echo e(getNamaStatus($history->status_tujuan, "color")); ?>20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;"></i>

                    <div class="timeline-item">

                        <span class="time">
                            <i class="far fa-clock"></i>
                            <?php echo e(date('d/m/Y H:i', strtotime($history->created_at))); ?>

                        </span>

                        <h3 class="timeline-header">
                            <span style="color:<?php echo e(getNamaStatus($history->status_tujuan, "color")); ?>; background-color: <?php echo e(getNamaStatus($history->status_tujuan, "color")); ?>20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;"><?php echo e(getNamaStatus($history->status_tujuan, "nama_status")); ?></span>
                        </h3>

                        
                        <?php if(!empty($history->userid)): ?>
                        <div class="px-3 pt-2">
                            <small class="text-muted">
                                <i class="fas fa-user mr-1"></i>
                                Oleh: <strong><?php echo e(getNamaUser($history->userid)); ?></strong>
                            </small>
                        </div>
                        <?php endif; ?>

                        <div class="timeline-body">
                            <?php echo e($history->activity); ?> <br><br>
                            <?php if(!empty($history->catatan)): ?>
                            <strong>Catatan: <?php echo nl2br(e($history->catatan)); ?></strong>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php else: ?>

            <div>
                <i class="fas fa-info bg-secondary"></i>

                <div class="timeline-item">

                    <div class="timeline-body text-muted">
                        Belum ada riwayat proses.
                    </div>

                </div>
            </div>

            <?php endif; ?>

            <div>
                <i class="fas fa-clock bg-gray"></i>
            </div>

        </div>

    </div>

</div><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/workflow/history.blade.php ENDPATH**/ ?>