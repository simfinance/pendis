

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================
           Users page — hi-tech theme (light canvas, selaras tema hijau)
           Semua style di-scope ke .ux / .ux-modal agar halaman lain aman
           ========================================================== */
        .ux, .ux-modal {
            --ux-canvas: #edf4f1;
            --ux-ink: #06241c;
            --ux-text: #12372d;
            --ux-mute: #5a7a6e;
            --ux-line: rgba(0, 107, 60, .14);
            --ux-line-strong: rgba(0, 107, 60, .32);
            --ux-field: #f5faf8;
            --ux-emerald: #059669;
            --ux-emerald-deep: #047857;
            --ux-teal: #0e7490;
            --ux-mint: #5df2bd;
            --ux-danger: #e11d48;
            --ux-radius: 14px;
            font-family: 'Space Grotesk', system-ui, sans-serif;
            color: var(--ux-text);
        }

        .content-wrapper.ux {
            background-color: var(--ux-canvas) !important;
            background-image:
                radial-gradient(820px 380px at 88% -6%, rgba(14, 116, 144, .13), transparent 62%),
                radial-gradient(700px 360px at 0% 0%, rgba(5, 150, 105, .12), transparent 62%),
                linear-gradient(rgba(0, 107, 60, .06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 107, 60, .06) 1px, transparent 1px) !important;
            background-size: auto, auto, 34px 34px, 34px 34px !important;
        }

        .ux h1, .ux h3, .ux h4, .ux-modal h4 { font-family: 'Space Grotesk', sans-serif; letter-spacing: -.01em; }
        .ux .ux-muted { color: var(--ux-mute); }

        /* ---------- Header ---------- */
        .ux .content-header h1 {
            display: flex; align-items: center; gap: 12px;
            font-size: 1.9rem; font-weight: 700;
            color: var(--ux-ink) !important;
            text-shadow: none;
        }
        .ux .content-header h1::before {
            content: '';
            width: 5px; height: 28px; border-radius: 3px;
            background: linear-gradient(180deg, var(--ux-emerald), var(--ux-teal));
            box-shadow: 0 0 14px rgba(5, 150, 105, .55);
        }
        .ux .breadcrumb { background: transparent; font-size: .85rem; }
        .ux .breadcrumb a { color: var(--ux-emerald-deep); }
        .ux .breadcrumb-item.active,
        .ux .breadcrumb-item + .breadcrumb-item::before { color: var(--ux-mute); }

        /* ---------- Stat tiles (satu-satunya elemen gelap: fokus visual) ---------- */
        .ux-stat {
            position: relative;
            display: flex; align-items: center; gap: 16px;
            padding: 18px 20px;
            border-radius: var(--ux-radius);
            background: linear-gradient(135deg, #06241c 0%, #0a3a2f 60%, #0b3b45 100%);
            border: 1px solid rgba(93, 242, 189, .22);
            box-shadow: 0 18px 38px -20px rgba(6, 36, 28, .8), inset 0 1px 0 rgba(255, 255, 255, .06);
            overflow: hidden;
        }
        .ux-stat::before {
            content: '';
            position: absolute; top: 0; bottom: 0; left: 0; width: 40%;
            background: linear-gradient(90deg, transparent, rgba(93, 242, 189, .20), transparent);
            animation: ux-sweep 1.6s .25s ease-out 1 both;
            pointer-events: none;
        }
        .ux-stat::after {
            content: '';
            position: absolute; left: 0; right: 0; bottom: 0; height: 2px;
            background: linear-gradient(90deg, var(--ux-mint), #22d3ee, transparent);
        }
        @keyframes  ux-sweep { from { transform: translateX(-120%); } to { transform: translateX(260%); } }
        .ux-stat-icon {
            width: 46px; height: 46px; flex: none;
            display: grid; place-items: center;
            border-radius: 12px; font-size: 1.1rem;
            color: var(--ux-mint);
            background: rgba(93, 242, 189, .10);
            border: 1px solid rgba(93, 242, 189, .35);
            box-shadow: 0 0 18px rgba(93, 242, 189, .18);
        }
        .ux-stat-value {
            font-size: 1.9rem; font-weight: 700; line-height: 1;
            color: var(--ux-mint);
            text-shadow: 0 0 20px rgba(93, 242, 189, .45);
            font-variant-numeric: tabular-nums;
        }
        .ux-stat-value.is-date { font-size: 1.35rem; font-family: 'JetBrains Mono', monospace; padding: 4px 0; }
        .ux-stat-label { font-size: .82rem; color: #8fc9b5; margin-top: 6px; }

        /* ---------- Panels + HUD corners ---------- */
        .ux .card {
            position: relative;
            background: #fff !important;
            color: var(--ux-text);
            border: 1px solid var(--ux-line) !important;
            border-radius: var(--ux-radius);
            box-shadow: 0 20px 44px -26px rgba(6, 36, 28, .35), 0 1px 0 rgba(255, 255, 255, .8) inset;
        }
        .ux .card::before, .ux .card::after {
            content: '';
            position: absolute; width: 20px; height: 20px;
            pointer-events: none; z-index: 2;
            border: 2px solid var(--ux-emerald);
        }
        .ux .card::before { top: -1px; left: -1px; border-right: 0; border-bottom: 0; border-top-left-radius: var(--ux-radius); }
        .ux .card::after  { bottom: -1px; right: -1px; border-left: 0; border-top: 0; border-bottom-right-radius: var(--ux-radius); }

        .ux .card-header {
            background: linear-gradient(180deg, #f7fbf9, #fff) !important;
            border-bottom: 1px solid var(--ux-line);
            border-radius: var(--ux-radius) var(--ux-radius) 0 0;
            padding: 16px 22px;
        }
        .ux .card-title {
            display: flex; align-items: center; gap: 10px;
            margin: 0; font-size: 1.02rem; font-weight: 600; color: var(--ux-ink);
        }
        .ux .card-title i { color: var(--ux-emerald); }
        .ux .card-body { padding: 22px; }
        .ux .overlay { background: rgba(255, 255, 255, .72) !important; border-radius: var(--ux-radius); z-index: 5; }
        .ux .overlay i { color: var(--ux-emerald) !important; }

        /* ---------- Form ---------- */
        .ux .form-group { margin-bottom: 14px; }
        .ux label.col-form-label, .ux-modal label {
            font-size: .84rem; font-weight: 500; color: var(--ux-mute); padding-bottom: 6px;
        }
        .ux .form-control, .ux-modal .form-control {
            height: 42px;
            background: var(--ux-field);
            color: var(--ux-ink);
            border: 1px solid var(--ux-line-strong);
            border-radius: 10px;
            font-family: inherit;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .ux .form-control::placeholder { color: rgba(90, 122, 110, .6); }
        .ux .form-control:focus, .ux-modal .form-control:focus {
            background: #fff; color: var(--ux-ink);
            border-color: var(--ux-emerald);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .16), 0 0 18px rgba(5, 150, 105, .14);
        }
        .ux .btn-outline-secondary {
            color: var(--ux-mute); background: var(--ux-field);
            border: 1px solid var(--ux-line-strong);
            border-top-right-radius: 10px; border-bottom-right-radius: 10px;
        }
        .ux .btn-outline-secondary:hover { color: var(--ux-emerald-deep); background: #fff; border-color: var(--ux-emerald); }
        .ux .input-group .form-control { border-top-right-radius: 0; border-bottom-right-radius: 0; }

        .ux-strength { display: flex; gap: 5px; margin-top: 10px; }
        .ux-strength span { flex: 1; height: 4px; border-radius: 4px; background: rgba(0, 107, 60, .12); transition: background .2s, box-shadow .2s; }
        .ux-strength[data-level="1"] span:nth-child(-n+1) { background: var(--ux-danger); }
        .ux-strength[data-level="2"] span:nth-child(-n+2) { background: #f59e0b; }
        .ux-strength[data-level="3"] span:nth-child(-n+3) { background: var(--ux-teal); }
        .ux-strength[data-level="4"] span:nth-child(-n+4) { background: var(--ux-emerald); box-shadow: 0 0 10px rgba(5, 150, 105, .5); }
        .ux-strength-text { font-size: .78rem; color: var(--ux-mute); margin-top: 6px; min-height: 1em; }

        /* ---------- Buttons ---------- */
        .ux .btn, .ux-modal .btn { border-radius: 10px; font-weight: 600; font-family: inherit; transition: transform .15s, box-shadow .2s, background .2s; }
        .ux .btn:focus-visible, .ux-modal .btn:focus-visible { outline: 2px solid var(--ux-teal); outline-offset: 2px; }
        .ux .btn-success, .ux-modal .btn-success {
            color: #fff; border: 0;
            background: linear-gradient(135deg, var(--ux-emerald-deep), var(--ux-teal));
            box-shadow: 0 10px 22px -10px rgba(4, 120, 87, .75);
        }
        .ux .btn-success:hover, .ux-modal .btn-success:hover {
            color: #fff; transform: translateY(-1px);
            box-shadow: 0 14px 28px -10px rgba(4, 120, 87, .9);
        }
        .ux .btn-danger {
            color: var(--ux-danger); background: rgba(225, 29, 72, .07);
            border: 1px solid rgba(225, 29, 72, .35);
        }
        .ux .btn-danger:hover { color: #fff; background: var(--ux-danger); border-color: var(--ux-danger); }
        .ux-modal .btn-secondary { background: #fff; color: var(--ux-mute); border: 1px solid var(--ux-line-strong); }
        .ux-modal .btn-secondary:hover { color: var(--ux-ink); background: var(--ux-field); }

        /* ---------- Table ---------- */
        .ux table.dataTable { border-collapse: separate; border-spacing: 0; color: var(--ux-text); }
        .ux .table-bordered, .ux .table-bordered td, .ux .table-bordered th { border-color: transparent; }
        .ux #data-users thead th {
            background: #e8f3ee;
            color: #3d6558;
            font-family: 'Space Grotesk', sans-serif !important;
            font-size: .8rem !important; font-weight: 600 !important;
            text-transform: none !important; letter-spacing: 0 !important;
            padding: 13px 14px;
            border-bottom: 1px solid var(--ux-line-strong);
            cursor: default;
        }
        .ux #data-users thead th:first-child { border-top-left-radius: 10px; }
        .ux #data-users thead th:last-child  { border-top-right-radius: 10px; }
        .ux table.dataTable thead .sorting::before, .ux table.dataTable thead .sorting::after,
        .ux table.dataTable thead .sorting_asc::before, .ux table.dataTable thead .sorting_asc::after,
        .ux table.dataTable thead .sorting_desc::before, .ux table.dataTable thead .sorting_desc::after { display: none !important; }
        .ux #data-users tbody td {
            padding: 13px 14px; background: transparent;
            border-bottom: 1px solid var(--ux-line); vertical-align: middle;
        }
        .ux #data-users td.ux-mono { font-family: 'JetBrains Mono', ui-monospace, monospace; font-size: .8rem; color: #1d4a3c; }
        .ux #data-users tbody tr { transition: background .15s; }
        .ux #data-users tbody tr:hover td { background: rgba(5, 150, 105, .06); }
        .ux #data-users tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 var(--ux-emerald); }
        .ux #data-users .btn { padding: 4px 9px; font-size: .78rem; border-radius: 8px; }
        .ux .dropdown-menu { border: 1px solid var(--ux-line); border-radius: 10px; padding: 6px; box-shadow: 0 16px 36px -14px rgba(6, 36, 28, .4); }
        .ux .dropdown-item { border-radius: 7px; font-size: .85rem; color: var(--ux-text); }
        .ux .dropdown-item:hover { background: rgba(5, 150, 105, .09); color: var(--ux-emerald-deep); }

        .ux-pill {
            display: inline-block; padding: 3px 11px;
            font-size: .76rem; font-weight: 600; white-space: nowrap;
            color: var(--ux-emerald-deep);
            background: rgba(5, 150, 105, .10);
            border: 1px solid rgba(5, 150, 105, .32);
            border-radius: 999px;
        }
        .ux-pill.is-violet {
            color: var(--ux-teal);
            background: rgba(14, 116, 144, .09);
            border-color: rgba(14, 116, 144, .32);
        }

        /* DataTables chrome */
        .ux .dataTables_wrapper .dataTables_filter { margin-bottom: 14px; }
        .ux .dataTables_wrapper .dataTables_filter label { color: transparent; font-size: 0; }
        .ux .dataTables_wrapper .dataTables_filter input {
            width: 260px; margin-left: 0;
            background: var(--ux-field); color: var(--ux-ink);
            border: 1px solid var(--ux-line-strong); border-radius: 10px;
            padding: 8px 14px; font-size: .9rem; font-family: inherit;
        }
        .ux .dataTables_wrapper .dataTables_filter input::placeholder { color: rgba(90, 122, 110, .65); }
        .ux .dataTables_wrapper .dataTables_filter input:focus {
            outline: 0; background: #fff; border-color: var(--ux-emerald);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .16);
        }
        .ux .dataTables_info { color: var(--ux-mute); font-size: .84rem; padding-top: 14px !important; }
        .ux .page-link {
            background: #fff; color: var(--ux-mute);
            border: 1px solid var(--ux-line); margin: 0 3px; border-radius: 9px !important; font-size: .84rem;
        }
        .ux .page-link:hover { color: var(--ux-emerald-deep); background: var(--ux-field); border-color: var(--ux-line-strong); }
        .ux .page-item.active .page-link {
            color: #fff; border-color: transparent;
            background: linear-gradient(135deg, var(--ux-emerald-deep), var(--ux-teal));
        }
        .ux .page-item.disabled .page-link { opacity: .45; }
        .ux .dt-buttons .btn {
            background: #fff; color: var(--ux-text);
            border: 1px solid var(--ux-line-strong); margin-right: 6px; border-radius: 9px; font-size: .8rem;
        }
        .ux .dt-buttons .btn:hover { color: var(--ux-emerald-deep); border-color: var(--ux-emerald); background: var(--ux-field); }

        /* ---------- Modal ---------- */
        .ux-modal .modal-content {
            background: #fff; color: var(--ux-text);
            border: 1px solid var(--ux-line-strong); border-radius: var(--ux-radius);
            box-shadow: 0 30px 80px -24px rgba(6, 36, 28, .6);
            font-family: 'Space Grotesk', system-ui, sans-serif;
            overflow: hidden;
        }
        .ux-modal .modal-content::before {
            content: ''; display: block; height: 3px;
            background: linear-gradient(90deg, var(--ux-emerald), #22d3ee, transparent);
        }
        .ux-modal .modal-header { border-bottom: 1px solid var(--ux-line); padding: 16px 22px; }
        .ux-modal .modal-title { font-size: 1.05rem; font-weight: 600; color: var(--ux-ink); }
        .ux-modal .modal-footer { border-top: 1px solid var(--ux-line); }
        .ux-modal .modal-body { padding: 22px; }
        .ux-modal .close { color: var(--ux-mute); text-shadow: none; opacity: 1; }
        .ux-modal .close:hover { color: var(--ux-ink); }


        /* ---------- Header kartu + tombol Tambah User ---------- */
        .ux .card-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .ux .card-header::before, .ux .card-header::after { display: none !important; }
        .ux .card-header .btn { margin-left: auto; flex: none; padding: 8px 16px; font-size: .85rem; }

        /* Overlay loader di dalam modal */
        .ux-modal .overlay {
            display: none; position: absolute; top: 0; right: 0; bottom: 0; left: 0;
            z-index: 6; background: rgba(255, 255, 255, .75); border-radius: var(--ux-radius);
        }
        .ux-modal .overlay i {
            position: absolute; top: 50%; left: 50%; margin: -16px 0 0 -16px;
            width: 32px; height: 32px; line-height: 32px; text-align: center; color: var(--ux-emerald);
        }

        /* ---------- Responsive & motion ---------- */
        @media (max-width: 575.98px) {
            .ux .dataTables_wrapper .dataTables_filter input { width: 100%; }
            .ux .content-header h1 { font-size: 1.5rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .ux *, .ux-modal * { transition: none !important; animation: none !important; }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper ux">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0"><?php echo e($title); ?></h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">System</a></li>
                        <li class="breadcrumb-item active"><?php echo e($title); ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

            <!-- Ringkasan -->
            <div class="row mb-3">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="ux-stat">
                        <div class="ux-stat-icon"><i class="fas fa-users"></i></div>
                        <div>
                            <div class="ux-stat-value" id="stat-total">0</div>
                            <div class="ux-stat-label">Total user</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="ux-stat">
                        <div class="ux-stat-icon"><i class="fas fa-user-shield"></i></div>
                        <div>
                            <div class="ux-stat-value" id="stat-roles">0</div>
                            <div class="ux-stat-label">Role terpakai</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ux-stat">
                        <div class="ux-stat-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="ux-stat-value is-date" id="stat-latest">—</div>
                            <div class="ux-stat-label">Register terakhir</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card card-outline mb-4">
                        <div class="overlay" id="loader-users" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-database"></i> Data Users
                            </h3>
                            <button type="button" class="btn btn-success btn-sm" onclick="openAddUser()">
                                <i class="fas fa-user-plus mr-1"></i> Tambah User
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-users" class="text-sm table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 5%">Actions</th>
                                            <th class="text-center align-middle" style="width: 15%">Username</th>
                                            <th class="text-center align-middle" style="width: 35%">Nama</th>
                                            <th class="text-center align-middle" style="width: 18%">Email</th>
                                            <th class="text-center align-middle">Role</th>
                                            <th class="text-center align-middle">Divisi</th>
                                            <th class="text-center align-middle" style="width: 20%">Tanggal Register</th>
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

<div class="modal fade ux ux-modal" id="modal-add-user" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="overlay" id="loader-form-users" style="display: none">
                <i class="fas fa-2x fa-spinner fa-spin"></i>
            </div>
            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-user-plus mr-2" style="color:#059669"></i>Tambah User</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                    <label for="add-username" class="col-sm-12 col-form-label">Username</label>
                    <div class="col-sm-12">
                        <input type="text" id="add-username" class="form-control" autocomplete="off" placeholder="mis. budi.santoso">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="add-nama" class="col-sm-12 col-form-label">Nama</label>
                    <div class="col-sm-12">
                        <input type="text" id="add-nama" class="form-control" autocomplete="off" placeholder="Nama lengkap">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="add-email" class="col-sm-12 col-form-label">Email</label>
                    <div class="col-sm-12">
                        <input type="email" id="add-email" class="form-control" autocomplete="off" placeholder="nama@perusahaan.com">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="add-role-id" class="col-sm-12 col-form-label">Role</label>
                    <div class="col-sm-12">
                        <select id="add-role-id" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            <?php $__currentLoopData = $menuGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($menuGroup->id); ?>"><?php echo e($menuGroup->nama); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row" id="add-division-wrap">
                    <label for="add-id-divisi" class="col-sm-12 col-form-label">Divisi</label>
                    <div class="col-sm-12">
                        <select id="add-id-divisi" class="form-control">
                            <option value="">-- Pilih Divisi --</option>
                            <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($division->id); ?>"><?php echo e($division->nama_divisi); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="add-password" class="col-sm-12 col-form-label">Password</label>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <input type="password" id="add-password" class="form-control" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
                            <div class="input-group-append">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    id="toggle-add-password"
                                    onclick="togglePasswordVisibility()"
                                    aria-label="Tampilkan password"
                                    title="Tampilkan password"
                                >
                                    <i class="fas fa-eye" id="add-password-icon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="ux-strength" id="password-strength" data-level="0" aria-hidden="true">
                            <span></span><span></span><span></span><span></span>
                        </div>
                        <div class="ux-strength-text" id="password-strength-text"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" onclick="resetForm()" class="btn btn-danger"><i class="fas fa-undo mr-1"></i> Reset </button>
                <button type="button" onclick="submitUser()" class="btn btn-success"><i class="fas fa-paper-plane mr-1"></i> Submit </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade ux-modal" id="modal-edit-user-access">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-user-cog mr-2" style="color:#22d3ee"></i>Atur Role dan Divisi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-user-id">

                <div class="form-group">
                    <label for="edit-role-id">Role</label>
                    <select id="edit-role-id" class="form-control" required>
                        <?php $__currentLoopData = $menuGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($menuGroup->id); ?>"><?php echo e($menuGroup->nama); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="form-group mb-0" id="edit-division-wrap">
                    <label for="edit-id-divisi">Divisi</label>
                    <select id="edit-id-divisi" class="form-control">
                        <option value="">-- Pilih Divisi --</option>
                        <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($division->id); ?>"><?php echo e($division->nama_divisi); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="saveUserAccess()">Simpan</button>
            </div>
        </div>
    </div>
</div>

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
            loadDataUsers()

            $('#add-role-id').on('change', function() {
                toggleDivisionField(
                    '#add-role-id',
                    '#add-id-divisi',
                    '#add-division-wrap'
                )
            })

            $('#edit-role-id').on('change', function() {
                toggleDivisionField(
                    '#edit-role-id',
                    '#edit-id-divisi',
                    '#edit-division-wrap'
                )
            })

            $('#add-password').on('input', updatePasswordStrength)

            $('#modal-add-user').on('shown.bs.modal', function() {
                $('#add-username').trigger('focus')
            })

            toggleDivisionField(
                '#add-role-id',
                '#add-id-divisi',
                '#add-division-wrap'
            )
        })

        function openAddUser()
        {
            resetForm()

            $('#modal-add-user').modal('show')
        }

        function escapeHtml(value)
        {
            return $('<div>').text(value).html()
        }

        function renderPill(variant)
        {
            return function(data, type) {
                if (type !== 'display') return data

                if (!data) return '<span class="ux-muted">—</span>'

                return '<span class="ux-pill ' + variant + '">' + escapeHtml(data) + '</span>'
            }
        }

        function updateStats(rows)
        {
            var roles      = {}
            var latest     = null
            var latestText = '—'

            rows.forEach(function(row) {
                if (row.role_name) roles[row.role_name] = true

                var m = String(row.tanggal_register || '').match(/(\d{2})\/(\d{2})\/(\d{4})/)

                if (m)
                {
                    var time = new Date(m[3], m[2] - 1, m[1]).getTime()

                    if (latest === null || time > latest)
                    {
                        latest = time
                        latestText = m[0]
                    }
                }
            })

            $('#stat-total').text(rows.length)
            $('#stat-roles').text(Object.keys(roles).length)
            $('#stat-latest').text(latestText)
        }

        function updatePasswordStrength()
        {
            var value = $('#add-password').val() || ''
            var score = 0

            if (value.length >= 8) score++
            if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++
            if (/\d/.test(value)) score++
            if (/[^A-Za-z0-9]/.test(value) || value.length >= 12) score++

            if (!value.length) score = 0

            var labels = ['', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat']

            $('#password-strength').attr('data-level', score)
            $('#password-strength-text').text(labels[score])
        }

        function loadDataUsers()
        {
            $('#loader-users').show()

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
                    responsive: false,
                    language: {
                        search: '',
                        searchPlaceholder: 'Cari user...',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ user',
                        infoEmpty: 'Tidak ada user',
                        infoFiltered: '(disaring dari _MAX_ user)',
                        emptyTable: 'Belum ada user. Tambahkan lewat form di samping.',
                        zeroRecords: 'Tidak ada user yang cocok dengan pencarian.',
                        paginate: { previous: '‹', next: '›' }
                    },
                    columns: [
                            { data: 'button', className:"text-center align-middle"},
                            { data: 'user', className:"align-middle ux-mono"},
                            { data: 'nama', className:"align-middle"},
                            { data: 'email', className:"align-middle ux-mono"},
                            { data: 'role_name', className:"align-middle", render: renderPill('')},
                            { data: 'nama_divisi', className:"align-middle", render: renderPill('is-violet')},
                            { data: 'tanggal_register', className:"text-center align-middle ux-mono"},
                    ],
                    buttons: ["csv", "excel", "pdf", "print"],
                })
                .buttons()
                .container()
                .appendTo("#data-users_wrapper .col-md-6:eq(0)");

                updateStats(e)

                $('#loader-users').hide()

            }).fail(function(xhr) {
                $('#loader-users').hide()

                Toast.fire({
                    icon: 'error',
                    title: getAjaxErrorMessage(xhr, 'Gagal memuat data user.')
                })
            });
        }

        function getAjaxErrorMessage(xhr, fallbackMessage)
        {
            var response = xhr.responseJSON || {}
            var errors = response.errors || {}
            var fieldLabels = {
                username: 'Username',
                nama: 'Nama',
                email: 'Email',
                password: 'Password',
                role_id: 'Role',
                id_divisi: 'Divisi',
                user_id: 'User'
            }

            var messages = []

            Object.keys(errors).forEach(function(field) {
                var fieldLabel = fieldLabels[field] || field

                errors[field].forEach(function(message) {
                    message = message
                        .replace(/The password must be at least (\d+) characters?/i, 'minimal $1 karakter.')
                        .replace(/The (.+) field is required\./i, 'wajib diisi.')
                        .replace(/The email must be a valid email address\./i, 'Format email tidak valid.')
                        .replace(/The username has already been taken\./i, 'Username sudah digunakan.')
                        .replace(/The email has already been taken\./i, 'Email sudah digunakan.')

                    messages.push(fieldLabel + ': ' + message)
                })
            })

            if (messages.length > 0)
            {
                return messages.join(' | ')
            }

            return response.message || fallbackMessage
        }

        function togglePasswordVisibility()
        {
            var passwordInput = $('#add-password')
            var passwordIcon = $('#add-password-icon')
            var isPasswordHidden = passwordInput.attr('type') === 'password'

            passwordInput.attr(
                'type',
                isPasswordHidden ? 'text' : 'password'
            )

            passwordIcon.toggleClass('fa-eye', !isPasswordHidden)
            passwordIcon.toggleClass('fa-eye-slash', isPasswordHidden)

            $('#toggle-add-password')
                .attr(
                    'aria-label',
                    isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password'
                )
                .attr(
                    'title',
                    isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password'
                )
        }

        function toggleDivisionField(roleSelector, divisionSelector, wrapperSelector)
        {
            var isSuperadmin = parseInt($(roleSelector).val(), 10) === 1

            if (isSuperadmin)
            {
                $(divisionSelector).val('')
                $(divisionSelector).prop('required', false)
                $(wrapperSelector).hide()
            }
            else
            {
                $(divisionSelector).prop('required', true)
                $(wrapperSelector).show()
            }
        }

        function editUserAccess(userId, roleId, divisionId)
        {
            $('#edit-user-id').val(userId)
            $('#edit-role-id').val(roleId)
            $('#edit-id-divisi').val(divisionId || '')

            toggleDivisionField(
                '#edit-role-id',
                '#edit-id-divisi',
                '#edit-division-wrap'
            )

            $('#modal-edit-user-access').modal('show')
        }

        function saveUserAccess()
        {
            var user_id = $('#edit-user-id').val()
            var role_id = $('#edit-role-id').val()
            var id_divisi = $('#edit-id-divisi').val()

            if (parseInt(role_id, 10) !== 1 && !id_divisi)
            {
                Toast.fire({
                    icon: 'error',
                    title: 'Divisi wajib dipilih untuk user selain Superadmin.'
                })

                return
            }

            $.post('<?php echo e(route('users.update-access')); ?>', {
                user_id,
                role_id,
                id_divisi,
                _token: '<?php echo e(csrf_token()); ?>'
            }, function(e) {
                if (e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: e.message
                    })

                    $('#modal-edit-user-access').modal('hide')
                    loadDataUsers()
                }
                else
                {
                    Toast.fire({
                        icon: 'error',
                        title: e.message
                    })
                }
            }).fail(function(xhr) {
                Toast.fire({
                    icon: 'error',
                    title: getAjaxErrorMessage(
                        xhr,
                        'Gagal memperbarui role dan divisi.'
                    )
                })
            })
        }

        function suspendUser(username)
        {
            swal({
                title: "Suspend User Ini?",
                text: "User Tidak Bisa Login Setelah Disuspend. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2b982b",
                confirmButtonText: "Ya, Lanjutkan!",
                closeOnConfirm: true
            }, function () {

                var password = "SUSPEND"

                $.post('<?php echo e(route('users.change-password')); ?>', {username, password, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

                    $('#loader-change-password').hide()

                    if(e.status == "success")
                    {
                        Toast.fire({
                            icon: 'success',
                            title: 'User Berhasil Disuspend'
                        })

                        loadDataUsers()
                    }
                    else
                    {
                        Toast.fire({
                            icon: 'error',
                            title: e.message
                        })
                    }

                });

            });
        }

        function removeUser(username)
        {
            swal({
                title: "Hapus User Ini?",
                text: "User Tidak Bisa Dipulihkan Setelah Dihapus. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2b982b",
                confirmButtonText: "Ya, Lanjutkan!",
                closeOnConfirm: true
            }, function () {

                $.post('<?php echo e(route('users.destroy')); ?>', {username, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

                    if(e.status == "success")
                    {
                        Toast.fire({
                            icon: 'success',
                            title: 'User Berhasil Dihapus'
                        })

                        loadDataUsers()
                    }
                    else
                    {
                        Toast.fire({
                            icon: 'error',
                            title: e.message
                        })
                    }

                });

            });
        }

        function submitUser()
        {
            $('#loader-form-users').show()

            var nama        = $('#add-nama').val()
            var email       = $('#add-email').val()
            var username    = $('#add-username').val()
            var password    = $('#add-password').val()
            var role_id     = $('#add-role-id').val()
            var id_divisi   = $('#add-id-divisi').val()

            if (parseInt(role_id, 10) !== 1 && !id_divisi)
            {
                $('#loader-form-users').hide()

                Toast.fire({
                    icon: 'error',
                    title: 'Divisi wajib dipilih untuk user selain Superadmin.'
                })

                return
            }

            $.post('<?php echo e(route('users.submit')); ?>', {nama, email, username, password, role_id, id_divisi, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

                $('#loader-form-users').hide()

                if(e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: 'User Berhasil Ditambahkan'
                    })

                    $('#modal-add-user').modal('hide')

                    loadDataUsers()
                    resetForm()
                }
                else
                {
                    Toast.fire({
                        icon: 'error',
                        title: e.message
                    })
                }

            }).fail(function(xhr) {
                Toast.fire({
                    icon: 'error',
                    title: getAjaxErrorMessage(
                        xhr,
                        'Gagal menambahkan user.'
                    )
                })
            }).always(function() {
                $('#loader-form-users').hide()
            })
        }

        function resetForm()
        {
            $('#loader-form-users').show()

            $('#add-nama').val("")
            $('#add-email').val("")
            $('#add-username').val("")
            $('#add-password').val("")
            $('#add-role-id').val("")
            $('#add-id-divisi').val("")

            updatePasswordStrength()

            toggleDivisionField(
                '#add-role-id',
                '#add-id-divisi',
                '#add-division-wrap'
            )

            $('#loader-form-users').hide()
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/system/users.blade.php ENDPATH**/ ?>