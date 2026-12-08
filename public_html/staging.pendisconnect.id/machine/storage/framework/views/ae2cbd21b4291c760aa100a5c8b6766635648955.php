

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />
    <!-- Select2 -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2/css/select2.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css" />
    
    <style>
        :root {
            --brand-primary: #084B3D;
            --brand-primary-hover: #06382e;
            --bg-subtle: #f8fafc;
            --border-color: #e2e8f0;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body, .content-wrapper {
            background-color: var(--bg-subtle);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        /* Modern Card Styling */
        .card-custom {
            border: 1px solid var(--border-color);
            background: #ffffff;
            border-radius: 12px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
            overflow: hidden;
        }

        .card-custom .card-header {
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 1.1rem 1.25rem;
        }

        .card-custom .card-title {
            font-weight: 600;
            font-size: 1rem;
            color: var(--text-dark);
            display: flex;
            align-items: center;
        }

        .card-custom .card-title i {
            color: var(--brand-primary);
            margin-right: 8px;
        }

        /* Modern Form Controls */
        .form-group label {
            font-weight: 500;
            font-size: 0.825rem;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .form-control-custom {
            border-radius: 8px !important;
            border: 1px solid var(--border-color);
            padding: 9px 13px;
            font-size: 0.875rem;
            color: var(--text-dark);
            transition: all 0.2s ease-in-out;
            height: auto;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(8, 75, 61, 0.12);
            outline: none;
        }

        /* Select2 Customization */
        .select2-container--bootstrap4 .select2-selection--single {
            border-radius: 8px !important;
            border: 1px solid var(--border-color) !important;
            height: calc(2.25rem + 2px) !important;
            padding: 0.375rem 0.75rem;
        }

        .select2-container--bootstrap4.select2-container--focus .select2-selection--single {
            border-color: var(--brand-primary) !important;
            box-shadow: 0 0 0 3px rgba(8, 75, 61, 0.12) !important;
        }

        /* Custom Action Buttons */
        .btn-custom {
            border-radius: 8px !important;
            padding: 8px 18px;
            font-weight: 500;
            font-size: 0.875rem;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-custom-primary {
            background-color: var(--brand-primary);
            color: #ffffff;
        }

        .btn-custom-primary:hover {
            background-color: var(--brand-primary-hover);
            color: #ffffff;
            box-shadow: 0 2px 4px rgba(8, 75, 61, 0.2);
        }

        .btn-custom-secondary {
            background-color: #ffffff;
            border-color: var(--border-color);
            color: var(--text-muted);
        }

        .btn-custom-secondary:hover {
            background-color: #f1f5f9;
            color: var(--text-dark);
        }

        /* Table Enhancements */
        .table-custom {
            border-collapse: separate;
            border-spacing: 0;
            width: 100% !important;
        }

        .table-custom thead th {
            background-color: #f8fafc !important;
            color: var(--text-dark) !important;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border-color) !important;
            padding: 12px 10px;
        }

        .table-custom tbody td {
            font-size: 0.85rem;
            color: #334155;
            padding: 10px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }

        .table-custom tbody tr:hover {
            background-color: #f1f5f9/50 !important;
        }

        /* DataTables Buttons Adjustment */
        .dt-buttons .btn {
            border-radius: 6px !important;
            font-size: 0.775rem !important;
            font-weight: 500 !important;
            padding: 6px 14px !important;
            margin-right: 6px !important;
            background-color: #ffffff !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-muted) !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
        }

        .dt-buttons .btn:hover {
            background-color: #f8fafc !important;
            color: var(--text-dark) !important;
            border-color: #cbd5e1 !important;
        }

        /* Loader Backdrop */
        .overlay-loader {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(2px);
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Header Halaman -->
    <div class="content-header py-3">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold" style="color: var(--text-dark); font-size: 1.5rem;"><?php echo e($title); ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0 text-sm">
                        <li class="breadcrumb-item"><a href="#" class="text-muted">System</a></li>
                        <li class="breadcrumb-item active text-dark font-weight-semibold"><?php echo e($title); ?></li>
                    </ol>
                </div>    
            </div>            
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Sisi Tabel Data Users -->
                <div class="col-lg-8 mb-4">
                    <div class="card card-custom position-relative">
                        <div class="overlay-loader" id="loader-users" style="display: none">
                            <i class="fas fa-circle-notch fa-spin fa-2x" style="color: var(--brand-primary)"></i>
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-users"></i> Data Users
                            </h3>
                        </div>
                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table id="data-users" class="table table-custom w-100">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 10%">Aksi</th>
                                            <th style="width: 15%">Username</th>
                                            <th style="width: 20%">Nama</th>
                                            <th style="width: 20%">Email</th>
                                            <th class="text-center" style="width: 15%">Role</th>
                                            <th style="width: 20%">Unit Kerja</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sisi Form Tambah User -->
                <div class="col-lg-4 mb-4">
                    <div class="card card-custom position-relative">
                        <div class="overlay-loader" id="loader-form-users" style="display: none">
                            <i class="fas fa-circle-notch fa-spin fa-2x" style="color: var(--brand-primary)"></i>
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user-plus"></i> Tambah User
                            </h3>
                        </div>
                        <div class="card-body p-3">
                            <form id="form-add-user" onsubmit="return false;" autocomplete="off">
                            <!-- Tambahkan dummy input tersembunyi untuk mengecoh autofill browser -->
                            <input type="text" style="display:none" name="fake_username" />
                            <input type="password" style="display:none" name="fake_password" />

                            <div class="form-group">
                                <label for="add-unit-kerja"><i class="far fa-building text-muted mr-1"></i> Unit Kerja <span class="text-danger">*</span></label>
                                <select id="add-unit-kerja" class="form-control select2bs4" style="width: 100%;">
                                    <option value="" disabled selected>-- Pilih Unit Kerja --</option>
                                    <?php if(isset($data_unit)): ?>
                                        <?php $__currentLoopData = $data_unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($unit->id); ?>"><?php echo e($unit->nama); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="add-role"><i class="fas fa-user-shield text-muted mr-1"></i> Role <span class="text-danger">*</span></label>
                                <select id="add-role" class="form-control select2bs4" style="width: 100%;">
                                    <option value="" disabled selected>-- Pilih Role --</option>
                                    <?php if(isset($data_role)): ?>
                                        <?php $__currentLoopData = $data_role; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($role->id); ?>"><?php echo e($role->nama); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="add-username"><i class="far fa-id-card text-muted mr-1"></i> Username / NIP <span class="text-danger">*</span></label>
                                <input type="text" id="add-username" name="new-username" class="form-control form-control-custom" placeholder="Masukkan Username atau NIP" autocomplete="chrome-off">
                                <input type="text" id="id" style="display: none;">
                            </div>

                            <div class="form-group">
                                <label for="add-nama"><i class="far fa-user text-muted mr-1"></i> Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" id="add-nama" class="form-control form-control-custom" placeholder="Masukkan Nama Lengkap">
                            </div>

                            <div class="form-group">
                                <label for="add-email"><i class="far fa-envelope text-muted mr-1"></i> Email <span class="text-danger">*</span></label>
                                <input type="email" id="add-email" class="form-control form-control-custom" placeholder="contoh@domain.com">
                            </div>

                            <div class="form-group">
                                <label for="add-password"><i class="fas fa-lock text-muted mr-1"></i> Password Default <span class="text-danger">*</span></label>
                                <input type="password" id="add-password" name="new-password" class="form-control form-control-custom" placeholder="••••••••" autocomplete="new-password">
                            </div>

                            <div class="pt-3 d-flex justify-content-end align-items-center" style="gap: 8px;">
                                <button type="button" onclick="resetForm()" class="btn btn-custom btn-custom-secondary">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </button>
                                <button type="button" onclick="submitUser()" class="btn btn-custom btn-custom-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan
                                </button>
                            </div>
                        </form>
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
    <!-- Select2 JS -->
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2/js/select2.full.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script>
        $(function() {
            // Inisialisasi Select2
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            });

            loadDataUsers();
            document.getElementById('add-username').disabled = false;

            // Paksa kosongkan field saat halaman selesai di-load untuk menangani autofill agresif browser
            setTimeout(function() {
                $('#add-username').val('');
                $('#add-password').val('');
            }, 100);
        });

        function loadDataUsers() {
            $('#loader-users').show();

            $.post('<?php echo e(route('users.data')); ?>', {_token: '<?php echo e(csrf_token()); ?>'}, function(e){

                $("#data-users").DataTable().destroy();

                $("#data-users").DataTable({
                    data: e,
                    paging: true,
                    lengthChange: false,
                    searching: true,
                    ordering: false,
                    info: true,
                    autoWidth: false,
                    responsive: true,
                    columns: [
                        { data: 'button', className: "text-center align-middle" },
                        { data: 'user', className: "align-middle" },
                        { data: 'nama', className: "align-middle" },
                        { data: 'email', className: "align-middle" },
                        { data: 'role', className: "align-middle text-center" },
                        { data: 'unit_kerja', className: "align-middle" }
                    ],
                    buttons: ["csv", "excel", "pdf", "print"],
                })
                .buttons()
                .container()
                .appendTo("#data-users_wrapper .col-md-6:eq(0)");

                $('#loader-users').hide();
            });
        }

        function suspendUser(username) {
            swal({
                title: "Suspend User Ini?",
                text: "User Tidak Bisa Login Setelah Disuspend. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#084B3D",
                confirmButtonText: "Ya, Lanjutkan!",
                closeOnConfirm: true
            }, function () {
                var password = "SUSPEND";

                $.post('<?php echo e(route('users.change-password')); ?>', {username, password, _token: '<?php echo e(csrf_token()); ?>'}, function(e){
                    if(e.status == "success") {
                        Toast.fire({
                            icon: 'success',
                            title: 'User Berhasil Disuspend'
                        });
                        loadDataUsers();
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: e.message
                        });
                    }
                });
            });
        }

        function removeUser(username) {
            swal({
                title: "Hapus User Ini?",
                text: "User Tidak Bisa Dipulihkan Setelah Dihapus. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!",
                closeOnConfirm: true
            }, function () {
                $.post('<?php echo e(route('users.destroy')); ?>', {username, _token: '<?php echo e(csrf_token()); ?>'}, function(e){
                    if(e.status == "success") {
                        Toast.fire({
                            icon: 'success',
                            title: 'User Berhasil Dihapus'
                        });
                        loadDataUsers();
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: e.message
                        });
                    }
                });
            });
        }

        function submitUser() {
            $('#loader-form-users').show();

            var unit_kerja  = $('#add-unit-kerja').val();
            var role        = $('#add-role').val();
            var username    = $('#add-username').val();
            var nama        = $('#add-nama').val();
            var email       = $('#add-email').val();
            var password    = $('#add-password').val();

            $.post('<?php echo e(route('users.submit')); ?>', {
                unit_kerja, 
                role, 
                username, 
                nama, 
                email, 
                password,
                _token: '<?php echo e(csrf_token()); ?>'
            }, function(e){
                $('#loader-form-users').hide();

                if(e.status == "success") {
                    Toast.fire({
                        icon: 'success',
                        title: e.message
                    });
                    resetForm();
                    loadDataUsers();
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: e.message
                    });
                }
            });
        }

        function ubahUser(user)
        {
            $.post('<?php echo e(route('users.detail')); ?>', {
                user,
                _token: '<?php echo e(csrf_token()); ?>'
            }, function(e){
                $('#loader-form-users').hide();

                $('#add-unit-kerja').val(e.unit_id).trigger('change');
                $('#add-role').val(e.role_id).trigger('change');
                $('#add-username').val(e.user);
                $('#add-nama').val(e.nama);
                $('#add-email').val(e.email);

                document.getElementById('add-username').disabled = true;
                
            });
        }

        function resetForm() {
            $('#add-unit-kerja').val('').trigger('change');
            $('#add-role').val('').trigger('change');
            $('#add-username').val("");
            $('#add-nama').val("");
            $('#add-email').val("");
            $('#add-password').val("");

            document.getElementById('add-username').disabled = false;
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/contents/system/users.blade.php ENDPATH**/ ?>