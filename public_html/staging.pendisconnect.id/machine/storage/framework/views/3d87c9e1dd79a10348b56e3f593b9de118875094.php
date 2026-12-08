<?php
    $menu   = getMenuParent();
?>

<?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <?php
        $menu_child     = getMenuChild($value->id);
        $current_url    = Route::current()->getName();
        $current_modul  = getModul($current_url);
    ?>

    <?php if(count($menu_child) == 0): ?>
        <li class="<?php echo e($value->class); ?>">
            <?php if($value->class != "nav-header"): ?>
                <a href="<?php if($value->route_name != NULL): ?> <?php echo e(route($value->route_name)); ?> <?php else: ?>#<?php endif; ?>" class="nav-link <?php if($value->route_name == $current_url): ?> active <?php endif; ?>">
                    <i class="nav-icon <?php echo e($value->icon); ?>"></i>
                    <p>
                        <?php echo e($value->nama_menu); ?>

                    </p>
                </a>
            <?php else: ?>
                <li class="<?php echo e($value->class); ?>"><?php echo e($value->nama_menu); ?></li>
            <?php endif; ?>
        </li>
    <?php else: ?>
        <li class="nav-item <?php if($value->modul == $current_modul): ?> menu-open <?php endif; ?>">
            <a href="#" class="nav-link">
                <i class="nav-icon <?php echo e($value->icon); ?>"></i>
                <p>
                    <?php echo e($value->nama_menu); ?>

                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <?php $__currentLoopData = $menu_child; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $menu_grand_child     = getMenuChild($child->id);
                    ?>

                    <?php if(count($menu_grand_child) == 0): ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route($child->route_name)); ?>" class="nav-link <?php if($child->route_name == $current_url): ?> active <?php endif; ?>">
                                <i class="far <?php echo e($child->icon); ?> nav-icon"></i>
                                <p> <?php echo e($child->nama_menu); ?></p>
                            </a>
                        </li>
                    <?php else: ?>
                        <ul class="nav nav-treeview">
                            <?php $__currentLoopData = $menu_grand_child; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grand_child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="nav-item">
                                    <a href="<?php echo e(route($grand_child->route_name)); ?>" class="nav-link <?php if($grand_child->route_name == $current_url): ?> active <?php endif; ?>">
                                        <i class="far <?php echo e($grand_child->icon); ?> nav-icon"></i>
                                        <p> <?php echo e($grand_child->nama_menu); ?></p>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </li>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/components/menu.blade.php ENDPATH**/ ?>