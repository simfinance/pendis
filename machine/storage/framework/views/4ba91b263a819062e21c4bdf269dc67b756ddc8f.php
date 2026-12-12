<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?php echo e(env("APP_NAME")); ?></title>

        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />

        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/fontawesome-free/css/all.min.css" />

        <!-- Theme style -->
        <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/dist/css/adminlte.min.css" />

        <!-- SweetAlert2 -->
        <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

        <!-- Sweetalert Css -->
        <link href="<?php echo e(env('APP_URL')); ?>/backend/plugins/sweetalert/sweetalert.css" rel="stylesheet" />

        <!-- Toastr -->
        <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/toastr/toastr.min.css">

        <!-- Select2 -->
        <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2/css/select2.min.css">
        <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="<?php echo e(env('APP_URL')); ?>/images/logo-kemenag.png">

        <style>
        /* =========================================================
            MODAL FUTURISTIC LIGHT THEME (KEMENAG GREEN ACCENT)
            ========================================================= */

        .modal-content {
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
            border-radius: 20px !important;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(16px) !important;
            box-shadow: 0 20px 40px -15px rgba(0, 106, 55, 0.2), 0 0 15px rgba(0, 0, 0, 0.05) !important;
            overflow: hidden !important;
        }

        .modal-backdrop.show {
            opacity: 0.4 !important;
            backdrop-filter: blur(4px) !important;
        }

        .modal-header {
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 1.25rem 1.5rem !important;
            background: transparent !important;
        }

        .modal-title {
            font-weight: 700 !important;
            color: #1e293b !important;
            font-size: 1.2rem !important;
            letter-spacing: -0.02em !important;
        }

        .modal-header .close {
            opacity: 0.5 !important;
            transition: all 0.2s ease !important;
            outline: none !important;
        }

        .modal-header .close:hover {
            opacity: 1 !important;
            transform: rotate(90deg) !important;
            color: #006a37 !important;
        }

        .modal-body {
            padding: 1.5rem !important;
        }

        .modal-body label {
            font-weight: 600 !important;
            color: #475569 !important;
            font-size: 0.85rem !important;
            margin-bottom: 0.4rem !important;
        }

        .modal-body .form-control {
            background-color: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 10px !important;
            padding: 0.65rem 1rem !important;
            height: auto !important;
            color: #1e293b !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .modal-body .form-control:focus {
            background-color: #ffffff !important;
            border-color: #006a37 !important;
            box-shadow: 0 0 0 4px rgba(0, 106, 55, 0.12) !important;
        }

        .modal-footer {
            border-top: 1px solid #f1f5f9 !important;
            padding: 1rem 1.5rem !important;
            background: transparent !important;
            gap: 10px !important;
        }

        .modal-footer .btn-success,
        .modal-footer .btn-primary {
            background: linear-gradient(135deg, #00522b 0%, #006a37 60%, #008746 100%) !important;
            border: none !important;
            border-radius: 10px !important;
            padding: 0.6rem 1.4rem !important;
            font-weight: 600 !important;
            font-size: 0.875rem !important;
            box-shadow: 0 4px 12px rgba(0, 106, 55, 0.25) !important;
            transition: all 0.25s ease !important;
        }

        .modal-footer .btn-success:hover,
        .modal-footer .btn-primary:hover {
            background: linear-gradient(135deg, #004021 0%, #00522b 60%, #006a37 100%) !important;
            box-shadow: 0 6px 18px rgba(0, 106, 55, 0.35) !important;
            transform: translateY(-1px) !important;
        }

        .modal-footer .btn-danger,
        .modal-footer .btn-secondary {
            background: #f1f5f9 !important;
            color: #64748b !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            padding: 0.6rem 1.4rem !important;
            font-weight: 600 !important;
            font-size: 0.875rem !important;
            box-shadow: none !important;
            transition: all 0.2s ease !important;
        }

        .modal-footer .btn-danger:hover,
        .modal-footer .btn-secondary:hover {
            background: #e2e8f0 !important;
            color: #334155 !important;
        }
        </style>

        <style>
        /* =========================================================
            ENHANCED USER-FRIENDLY & MODERN LIGHT THEME (KEMENAG)
            ========================================================= */

        :root {
            --kemenag-grad-primary: linear-gradient(135deg, #00522b 0%, #006a37 60%, #008746 100%);
            --kemenag-grad-hover: linear-gradient(135deg, #004021 0%, #00522b 60%, #006a37 100%);
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-soft: #e2e8f0;
            --radius-lg: 12px;
            --radius-md: 8px;
            --shadow-soft: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 10px 25px -5px rgba(0, 106, 55, 0.12);
        }

        body,
        .content-wrapper {
            background-color: var(--bg-page) !important;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            color: var(--text-primary) !important;
        }

        .main-header.navbar {
            border-bottom: 1px solid var(--border-soft) !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03) !important;
        }

        .main-sidebar {
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.03) !important;
        }

        .brand-link {
            background: var(--kemenag-grad-primary) !important;
            border-bottom: none !important;
        }

        .nav-sidebar .nav-link.active {
            background: var(--kemenag-grad-primary) !important;
            box-shadow: 0 4px 12px rgba(0, 106, 55, 0.25) !important;
            border-radius: var(--radius-md) !important;
        }

        .card {
            border: 1px solid var(--border-soft) !important;
            border-radius: var(--radius-lg) !important;
            box-shadow: var(--shadow-soft) !important;
            background: var(--card-bg) !important;
            overflow: hidden;
            transition: box-shadow 0.25s ease, transform 0.25s ease;
        }

        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid var(--border-soft) !important;
            padding: 1rem 1.25rem !important;
        }

        .card-title {
            font-weight: 600 !important;
            color: var(--text-primary) !important;
            font-size: 1.1rem !important;
        }

        .form-control {
            border: 1px solid var(--border-soft) !important;
            border-radius: var(--radius-md) !important;
            padding: 0.6rem 0.9rem !important;
            height: auto !important;
            font-size: 0.9rem !important;
            transition: all 0.2s ease-in-out !important;
        }

        .form-control:focus {
            border-color: #006a37 !important;
            box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.15) !important;
            background-color: #fff !important;
        }

        label {
            font-weight: 500 !important;
            color: var(--text-secondary) !important;
            font-size: 0.875rem !important;
            margin-bottom: 0.4rem !important;
        }

        .table {
            margin-bottom: 0 !important;
            color: var(--text-primary) !important;
        }

        .table thead th {
            background-color: #f8fafc !important;
            border-bottom: 2px solid var(--border-soft) !important;
            color: var(--text-secondary) !important;
            font-size: 0.8rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            padding: 0.85rem 1rem !important;
        }

        .table td {
            padding: 0.85rem 1rem !important;
            vertical-align: middle !important;
            border-top: 1px solid var(--border-soft) !important;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5f9 !important;
        }

        .dt-buttons .btn {
            border-radius: var(--radius-md) !important;
            font-size: 0.85rem !important;
            font-weight: 500 !important;
            background-color: #ffffff !important;
            border: 1px solid var(--border-soft) !important;
            color: var(--text-secondary) !important;
            margin-right: 0.3rem !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        }

        .dt-buttons .btn:hover {
            background-color: var(--bg-page) !important;
            color: var(--text-primary) !important;
        }

        .btn-success,
        .btn-primary {
            background: var(--kemenag-grad-primary) !important;
            border: none !important;
            border-radius: var(--radius-md) !important;
            padding: 0.55rem 1.25rem !important;
            font-weight: 500 !important;
            box-shadow: 0 2px 6px rgba(0, 106, 55, 0.2) !important;
            transition: all 0.2s ease !important;
        }

        .btn-success:hover,
        .btn-primary:hover {
            background: var(--kemenag-grad-hover) !important;
            box-shadow: 0 4px 12px rgba(0, 106, 55, 0.3) !important;
            transform: translateY(-1px);
        }

        .btn-danger {
            border-radius: var(--radius-md) !important;
            padding: 0.55rem 1.25rem !important;
            font-weight: 500 !important;
        }

        .pagination .page-item.active .page-link {
            background: var(--kemenag-grad-primary) !important;
            border-color: transparent !important;
            border-radius: var(--radius-md) !important;
        }

        .pagination .page-link {
            border-radius: var(--radius-md) !important;
            margin: 0 2px !important;
            color: var(--text-secondary) !important;
            border: 1px solid var(--border-soft) !important;
        }

        .main-footer {
            background: var(--kemenag-grad-primary) !important;
            color: #ffffff !important;
            border-top: none !important;
        }

        .main-footer a {
            color: #ffffff !important;
            font-weight: 600;
        }
        </style>

        <style>
        /* =========================================================
            GRADIENT GREEN KEMENAG RI OVERRIDE
            ========================================================= */

        :root {
            --kemenag-gradient: linear-gradient(135deg, #00522b 0%, #006a37 50%, #00964e 100%);
            --kemenag-gradient-hover: linear-gradient(135deg, #004021 0%, #00522b 50%, #007a3f 100%);
            --kemenag-glow: 0 4px 15px rgba(0, 106, 55, 0.35);
        }

        .main-header.navbar-success,
        .brand-link.navbar-success,
        .main-header.bg-success {
            background: var(--kemenag-gradient) !important;
            border-bottom: none !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
        .sidebar-light-primary .nav-sidebar > .nav-item > .nav-link.active,
        .nav-pills .nav-link.active,
        .bg-success {
            background: var(--kemenag-gradient) !important;
            color: #ffffff !important;
            box-shadow: var(--kemenag-glow) !important;
            border: none !important;
        }

        .btn-success {
            background: var(--kemenag-gradient) !important;
            border: none !important;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.25) !important;
            transition: all 0.3s ease !important;
        }

        .btn-success:hover,
        .btn-success:focus {
            background: var(--kemenag-gradient-hover) !important;
            box-shadow: var(--kemenag-glow) !important;
            transform: translateY(-1px);
        }

        .main-footer.bg-success,
        footer.bg-success {
            background: var(--kemenag-gradient) !important;
            color: #ffffff !important;
            border-top: none !important;
        }

        .badge-success,
        .small-box.bg-success {
            background: var(--kemenag-gradient) !important;
            color: #ffffff !important;
        }

        /* =========================================================
            NOTIFICATION
            ========================================================= */

        .notification-nav-item {
            margin-left: 5px;
        }

        .notification-nav-link {
            position: relative;
            display: flex !important;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 50px;
            padding: 0 !important;
        }

        .notification-nav-link .fa-bell {
            font-size: 19px;
        }

        .notification-nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .notification-nav-link .navbar-badge {
            top: 6px !important;
            right: 3px !important;
            font-size: 9px !important;
            min-width: 17px;
            height: 17px;
            line-height: 17px;
            padding: 0 4px;
            border-radius: 20px;
        }

        .notification-dropdown {
            min-width: 380px !important;
            max-width: 380px !important;
            padding: 0 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12) !important;
            overflow: hidden;
        }

        .notification-dropdown .dropdown-header {
            padding: 14px 16px !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            background: #ffffff !important;
        }

        .notification-item {
            position: relative;
            cursor: pointer;
            transition: background-color .2s ease;
        }

        .notification-item.notification-unread {
            background: #f0fdf4 !important;
        }

        .notification-item.notification-unread:hover {
            background: #ecfdf5 !important;
        }

        .notification-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 10px;
            background: #ecfdf5;
            color: #006a37;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.35;
            margin-bottom: 3px;
        }

        .notification-message {
            font-size: 12px;
            color: #64748b;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .notification-date {
            margin-top: 5px;
            font-size: 10px;
            color: #94a3b8;
        }

        .notification-dot {
            width: 8px;
            height: 8px;
            min-width: 8px;
            border-radius: 50%;
            background: #006a37;
            margin-left: 8px;
            margin-top: 5px;
        }

        .notification-dropdown .dropdown-item {
            padding: 12px 15px !important;
            border-bottom: 1px solid #f1f5f9;
        }

        .notification-dropdown .dropdown-item:hover {
            background: #f8fafc !important;
        }

        .notification-dropdown .dropdown-footer {
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: #006a37 !important;
            border-bottom: none !important;
        }
        </style>

        <?php echo $__env->yieldContent('header'); ?>
    </head>

    <body class="hold-transition layout-footer-fixed layout-navbar-fixed layout-fixed sidebar-mini sidebar-collapse light-mode accent-success">

        <div class="wrapper">

            <!-- Navbar -->
            <nav class="main-header navbar navbar-expand navbar-dark navbar-success">

                <!-- =====================================================
                    LEFT NAVBAR LINKS
                    ===================================================== -->
                <ul class="navbar-nav">

                    <!-- Toggle Sidebar -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            data-widget="pushmenu"
                            href="#"
                            role="button"
                        >
                            <i class="fas fa-bars"></i>
                        </a>
                    </li>

                    <!-- Ubah Password -->
                    <li class="nav-item d-none d-sm-inline-block">
                        <a
                            href="javascript:void(0)"
                            onclick="changePassword('<?php echo e(Auth::user()->user); ?>')"
                            class="nav-link"
                        >
                            Ubah Password
                        </a>
                    </li>

                    <!-- Logout -->
                    <li class="nav-item d-none d-sm-inline-block">
                        <a
                            class="nav-link"
                            href="<?php echo e(route('logout')); ?>"
                            onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();"
                        >
                            <?php echo e(__('Logout')); ?>

                        </a>

                        <form
                            id="logout-form"
                            action="<?php echo e(route('logout')); ?>"
                            method="POST"
                            class="d-none"
                        >
                            <?php echo csrf_field(); ?>
                        </form>
                    </li>

                </ul>

                <!-- =====================================================
                    RIGHT NAVBAR LINKS
                ===================================================== -->
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown notification-nav-item">

                        <a class="nav-link notification-nav-link"
                        data-toggle="dropdown"
                        href="javascript:void(0)"
                        id="notificationDropdown">

                            <i class="far fa-bell"></i>

                            <span id="notificationBadge"
                                class="badge badge-danger navbar-badge"
                                style="display:none;">
                                0
                            </span>

                        </a>

                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right notification-dropdown">

                            <span class="dropdown-item dropdown-header">

                                <span id="notificationHeader">
                                    Notifikasi
                                </span>

                            </span>

                            <div id="notificationList">

                                <div class="dropdown-item text-center text-muted py-3">

                                    <i class="fas fa-spinner fa-spin mr-2"></i>

                                    Memuat notifikasi...

                                </div>

                            </div>

                            <div class="dropdown-divider"></div>

                            <a href="javascript:void(0)"
                            onclick="markAllNotificationsRead()"
                            class="dropdown-item dropdown-footer">

                                <i class="fas fa-check-double mr-1"></i>

                                Tandai semua sudah dibaca

                            </a>

                        </div>

                    </li>

                </ul>

            </nav>
            <!-- /.navbar -->


            <!-- =========================================================
                MAIN SIDEBAR
                ========================================================= -->
            <aside class="main-sidebar sidebar-light-success elevation-4">

                <!-- Brand Logo -->
                <a href="/" class="brand-link navbar-success">

                    <img
                        src="<?php echo e(env('APP_URL')); ?>/images/logo-kemenag.png"
                        class="brand-image img-circle"
                    >

                    <span class="brand-text font-weight-light text-light">
                        <?php echo e(env('APP_NAME')); ?>

                    </span>

                </a>

                <!-- Sidebar -->
                <div class="sidebar">

                    <!-- Sidebar User Panel -->
                    <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                        <div class="image">

                            <img
                                src="<?php echo e(env('APP_URL')); ?>/images/user.png"
                                class="img-circle elevation-2"
                                alt="<?php echo e(Auth::user()->nama); ?>"
                            />

                        </div>

                        <div class="info">

                            <a href="#" class="d-block">
                                <?php echo e(Auth::user()->nama); ?>

                            </a>

                        </div>

                    </div>

                    <!-- Sidebar Menu -->
                    <nav class="mt-2">

                        <ul
                            class="nav nav-pills nav-sidebar flex-column"
                            data-widget="treeview"
                            role="menu"
                            data-accordion="false"
                        >

                            <?php echo $__env->make('components.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        </ul>

                    </nav>
                    <!-- /.sidebar-menu -->

                </div>
                <!-- /.sidebar -->

            </aside>


            <!-- Change Password -->
            <?php echo $__env->make('components.change-password', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


            <!-- Content Wrapper -->
            <?php echo $__env->yieldContent('content'); ?>
            <!-- /.content-wrapper -->


            <!-- =========================================================
                MAIN FOOTER
                ========================================================= -->
            <footer class="main-footer bg-success">

                <!-- To the right -->
                <div class="float-right d-none d-sm-inline">

                    <?php echo e(env('COMPANY_NAME')); ?>


                </div>

                <!-- Default to the left -->
                <strong>
                    Copyright &copy; <?php echo e(date("Y")); ?>.
                </strong>

                All rights reserved

            </footer>

        </div>
        <!-- ./wrapper -->


        <!-- =========================================================
            REQUIRED SCRIPTS
            ========================================================= -->

        <!-- jQuery -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/jquery/jquery.min.js"></script>

        <!-- Bootstrap 4 -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- AdminLTE App -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/dist/js/adminlte.min.js"></script>

        <!-- SweetAlert2 -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/sweetalert2/sweetalert2.min.js"></script>

        <!-- Toastr -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/toastr/toastr.min.js"></script>

        <!-- SweetAlert Plugin Js -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/sweetalert/sweetalert.min.js"></script>

        <!-- Select2 -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2/js/select2.full.min.js"></script>

        <!-- ChartJS -->
        <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/chart.js/Chart.min.js"></script>

        <?php echo $__env->yieldContent('footer'); ?>

        <script>

            /**
             * ============================================================
             * NOTIFICATION
             * ============================================================
             *
             * Alur:
             * Bell -> daftar notifikasi -> klik ->
             * halaman detail notifikasi -> detail pengajuan.
             *
             * Bagian/alur lain pada main.blade.php tidak diubah.
             */

            var notificationBaseUrl = "<?php echo e(url('/notifications')); ?>";


            function loadNotificationCount()
            {
                $.ajax({
                    url: "<?php echo e(route('notifications.unread')); ?>",
                    type: "GET",
                    dataType: "json",

                    success: function(response)
                    {
                        var count = parseInt(
                            response && response.count
                                ? response.count
                                : 0
                        );

                        if (count > 0)
                        {
                            $('#notificationBadge')
                                .text(count > 99 ? '99+' : count)
                                .show();

                            $('#notificationHeader')
                                .text(count + ' Notifikasi Belum Dibaca');
                        }
                        else
                        {
                            $('#notificationBadge')
                                .text('0')
                                .hide();

                            $('#notificationHeader')
                                .text('Tidak Ada Notifikasi Baru');
                        }
                    },

                    error: function()
                    {
                        $('#notificationBadge').hide();
                    }
                });
            }


            function loadNotifications()
            {
                $.ajax({
                    url: "<?php echo e(route('notifications.data')); ?>",
                    type: "GET",
                    dataType: "json",

                    success: function(response)
                    {
                        var html = '';

                        if (!Array.isArray(response) || response.length === 0)
                        {
                            $('#notificationList').html(`
                                <div class="dropdown-item text-center text-muted py-4">
                                    <i class="far fa-bell-slash fa-2x mb-2 d-block"></i>
                                    Tidak ada notifikasi
                                </div>
                            `);

                            return;
                        }

                        $.each(response, function(index, item)
                        {
                            var isUnread =
                                parseInt(item.is_read || 0) === 0;

                            var unreadClass =
                                isUnread ? 'notification-unread' : '';

                            var icon = getNotificationIcon(item.type);

                            var title =
                                item.title || 'Notifikasi';

                            var message =
                                item.message || '';

                            var date =
                                item.created_at
                                    ? formatNotificationDate(item.created_at)
                                    : '';

                            html += `
                                <a href="javascript:void(0)"
                                   class="dropdown-item notification-item ${unreadClass}"
                                   data-notification-id="${escapeHtml(item.id)}">

                                    <div class="d-flex align-items-start">

                                        <div class="notification-icon mr-3">
                                            <i class="fas ${icon}"></i>
                                        </div>

                                        <div class="flex-grow-1">

                                            <div class="notification-title">
                                                ${escapeHtml(title)}
                                            </div>

                                            <div class="notification-message">
                                                ${escapeHtml(message)}
                                            </div>

                                            <div class="notification-date">
                                                <i class="far fa-clock mr-1"></i>
                                                ${escapeHtml(date)}
                                            </div>

                                        </div>

                                        ${
                                            isUnread
                                                ? '<span class="notification-dot"></span>'
                                                : ''
                                        }

                                    </div>

                                </a>
                            `;
                        });

                        $('#notificationList').html(html);
                    },

                    error: function()
                    {
                        $('#notificationList').html(`
                            <div class="dropdown-item text-center text-danger py-3">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                Gagal memuat notifikasi
                            </div>
                        `);
                    }
                });
            }


            function getNotificationIcon(type)
            {
                switch (type)
                {
                    case 'PENGAJUAN_BARU':
                        return 'fa-file-signature';

                    case 'WORKFLOW_ASSIGNMENT':
                        return 'fa-clipboard-check';

                    case 'VERIFIKASI_OKH':
                        return 'fa-check-circle';

                    case 'REVIU_SUBSTANSI':
                        return 'fa-search';

                    case 'LEGAL_DRAFTING':
                        return 'fa-gavel';

                    case 'PERSETUJUAN_PIMPINAN':
                        return 'fa-user-check';

                    case 'PENGEMBALIAN':
                        return 'fa-undo';

                    default:
                        return 'fa-bell';
                }
            }


            /**
             * Klik notifikasi.
             *
             * Tidak langsung membuka workflow.
             * User diarahkan ke halaman:
             *
             * /notifications/{id}
             *
             * NotificationController@detail kemudian:
             * - memastikan notifikasi milik user login
             * - menandai is_read = 1
             * - mengambil submission
             * - menampilkan detail notifikasi
             */
            function openNotification(id)
            {
                if (!id)
                {
                    return;
                }

                window.location.href =
                    notificationBaseUrl +
                    '/' +
                    encodeURIComponent(id);
            }


            function markAllNotificationsRead()
            {
                $.ajax({
                    url: "<?php echo e(route('notifications.read-all')); ?>",
                    type: "POST",

                    data: {
                        _token: "<?php echo e(csrf_token()); ?>"
                    },

                    success: function(response)
                    {
                        loadNotificationCount();
                        loadNotifications();

                        if (typeof toastr !== 'undefined')
                        {
                            toastr.success(
                                response && response.message
                                    ? response.message
                                    : 'Semua notifikasi telah dibaca'
                            );
                        }
                    },

                    error: function()
                    {
                        if (typeof toastr !== 'undefined')
                        {
                            toastr.error(
                                'Gagal menandai notifikasi'
                            );
                        }
                    }
                });
            }


            function formatNotificationDate(dateString)
            {
                if (!dateString)
                {
                    return '';
                }

                var normalizedDate =
                    String(dateString).replace(' ', 'T');

                var date = new Date(normalizedDate);

                if (isNaN(date.getTime()))
                {
                    return String(dateString);
                }

                var now = new Date();

                var diff = Math.floor(
                    (now.getTime() - date.getTime()) / 1000
                );

                if (diff < 0)
                {
                    return 'Baru saja';
                }

                if (diff < 60)
                {
                    return 'Baru saja';
                }

                if (diff < 3600)
                {
                    return Math.floor(diff / 60) + ' menit lalu';
                }

                if (diff < 86400)
                {
                    return Math.floor(diff / 3600) + ' jam lalu';
                }

                if (diff < 172800)
                {
                    return 'Kemarin';
                }

                return date.toLocaleDateString(
                    'id-ID',
                    {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    }
                );
            }


            function escapeHtml(text)
            {
                if (
                    text === null ||
                    text === undefined
                )
                {
                    return '';
                }

                return $('<div>')
                    .text(String(text))
                    .html();
            }


            /**
             * Delegated click:
             * elemen .notification-item dibuat secara AJAX,
             * sehingga event dipasang pada document.
             */
            $(document).on(
                'click',
                '.notification-item',
                function(e)
                {
                    e.preventDefault();

                    var id =
                        $(this).attr('data-notification-id');

                    openNotification(id);
                }
            );


            $(document).ready(function()
            {
                loadNotificationCount();
                loadNotifications();


                /*
                 * Refresh notification setiap 5 detik.
                 */
                setInterval(function()
                {
                    loadNotificationCount();

                    if (
                        !$('#notificationDropdown')
                            .parent()
                            .hasClass('show')
                    )
                    {
                        loadNotifications();
                    }

                }, 5000);


                /*
                 * Saat bell diklik, ambil data terbaru.
                 */
                $('#notificationDropdown').on(
                    'click',
                    function()
                    {
                        loadNotificationCount();
                        loadNotifications();
                    }
                );
            });

        </script>

        <script>
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });

            // bsCustomFileInput.init();

            // $(".select2").select2({
            //     theme: 'bootstrap4'
            // })
        </script>
        
        <?php echo $__env->yieldContent('js'); ?>

    </body>
</html><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/layouts/main.blade.php ENDPATH**/ ?>