

<?php $__env->startSection('header'); ?>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================
           Data Alur Pengajuan — hi-tech theme
           Selaras dengan halaman Users dan Pengaturan Alur
           ========================================================== */
        .wf {
            --wf-canvas: #edf4f1;
            --wf-ink: #06241c;
            --wf-text: #12372d;
            --wf-mute: #5a7a6e;
            --wf-line: rgba(0, 107, 60, .14);
            --wf-line-strong: rgba(0, 107, 60, .32);
            --wf-field: #f5faf8;
            --wf-emerald: #059669;
            --wf-emerald-deep: #047857;
            --wf-teal: #0e7490;
            --wf-mint: #5df2bd;
            --wf-radius: 14px;
            font-family: 'Space Grotesk', system-ui, sans-serif;
            color: var(--wf-text);
        }

        .content-wrapper.wf {
            background-color: var(--wf-canvas) !important;
            background-image:
                radial-gradient(820px 380px at 88% -6%, rgba(14, 116, 144, .13), transparent 62%),
                radial-gradient(700px 360px at 0% 0%, rgba(5, 150, 105, .12), transparent 62%),
                linear-gradient(rgba(0, 107, 60, .06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 107, 60, .06) 1px, transparent 1px) !important;
            background-size: auto, auto, 34px 34px, 34px 34px !important;
        }

        /* ---------- Header ---------- */
        .wf .page-heading {
            display: flex; align-items: center; gap: 12px;
            font-size: 1.9rem; font-weight: 700; letter-spacing: -.01em;
            color: var(--wf-ink) !important;
        }
        .wf .page-heading::before {
            content: '';
            width: 5px; height: 28px; border-radius: 3px;
            background: linear-gradient(180deg, var(--wf-emerald), var(--wf-teal));
            box-shadow: 0 0 14px rgba(5, 150, 105, .55);
        }
        .wf .helper-text { color: var(--wf-mute); font-size: .82rem; }

        /* ---------- Kartu ringkasan (fokus visual halaman) ---------- */
        .wf-stat {
            position: relative;
            display: flex; align-items: center; gap: 16px;
            padding: 18px 20px;
            border-radius: var(--wf-radius);
            background: linear-gradient(135deg, #06241c 0%, #0a3a2f 60%, #0b3b45 100%);
            border: 1px solid rgba(93, 242, 189, .22);
            box-shadow: 0 18px 38px -20px rgba(6, 36, 28, .8), inset 0 1px 0 rgba(255, 255, 255, .06);
            overflow: hidden;
        }
        .wf-stat::before {
            content: '';
            position: absolute; top: 0; bottom: 0; left: 0; width: 40%;
            background: linear-gradient(90deg, transparent, rgba(93, 242, 189, .20), transparent);
            animation: wf-sweep 1.6s .25s ease-out 1 both;
            pointer-events: none;
        }
        .wf-stat::after {
            content: '';
            position: absolute; left: 0; right: 0; bottom: 0; height: 2px;
            background: linear-gradient(90deg, var(--wf-mint), #22d3ee, transparent);
        }
        @keyframes  wf-sweep { from { transform: translateX(-120%); } to { transform: translateX(260%); } }
        .wf-stat-icon {
            width: 46px; height: 46px; flex: none;
            display: grid; place-items: center;
            border-radius: 12px; font-size: 1.1rem;
            color: var(--wf-mint);
            background: rgba(93, 242, 189, .10);
            border: 1px solid rgba(93, 242, 189, .35);
            box-shadow: 0 0 18px rgba(93, 242, 189, .18);
        }
        .wf-stat-value {
            font-size: 1.9rem; font-weight: 700; line-height: 1;
            color: var(--wf-mint);
            text-shadow: 0 0 20px rgba(93, 242, 189, .45);
            font-variant-numeric: tabular-nums;
        }
        .wf-stat-value.is-date { font-size: 1.2rem; font-family: 'JetBrains Mono', monospace; padding: 5px 0; }
        .wf-stat-label { font-size: .82rem; color: #8fc9b5; margin-top: 6px; }

        /* ---------- Panel + siku HUD ---------- */
        .wf .card {
            position: relative;
            background: #fff !important;
            color: var(--wf-text);
            border: 1px solid var(--wf-line) !important;
            border-radius: var(--wf-radius);
            box-shadow: 0 20px 44px -26px rgba(6, 36, 28, .35), 0 1px 0 rgba(255, 255, 255, .8) inset;
        }
        .wf .card::before, .wf .card::after {
            content: '';
            position: absolute; width: 20px; height: 20px;
            pointer-events: none; z-index: 2;
            border: 2px solid var(--wf-emerald);
        }
        .wf .card::before { top: -1px; left: -1px; border-right: 0; border-bottom: 0; border-top-left-radius: var(--wf-radius); }
        .wf .card::after  { bottom: -1px; right: -1px; border-left: 0; border-top: 0; border-bottom-right-radius: var(--wf-radius); }

        .wf .card-header {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
            background: linear-gradient(180deg, #f7fbf9, #fff) !important;
            border-bottom: 1px solid var(--wf-line);
            border-radius: var(--wf-radius) var(--wf-radius) 0 0;
            padding: 16px 22px;
        }
        .wf .card-header::before, .wf .card-header::after { display: none !important; }
        .wf .card-title {
            float: none; display: flex; align-items: center; gap: 10px;
            margin: 0; font-size: 1.02rem; font-weight: 600; color: var(--wf-ink);
        }
        .wf .card-title i { color: var(--wf-emerald); }
        .wf .card-body { padding: 22px; }

        /* ---------- Tombol ---------- */
        .wf .btn { border-radius: 10px; font-weight: 600; font-family: inherit; transition: transform .15s, box-shadow .2s, background .2s; }
        .wf .btn:focus-visible { outline: 2px solid var(--wf-teal); outline-offset: 2px; }
        .wf .btn-success {
            color: #fff; border: 0;
            background: linear-gradient(135deg, var(--wf-emerald-deep), var(--wf-teal));
            box-shadow: 0 10px 22px -10px rgba(4, 120, 87, .75);
        }
        .wf .btn-success:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 14px 28px -10px rgba(4, 120, 87, .9); }
        .wf .btn-outline-success {
            color: var(--wf-emerald-deep); background: #fff;
            border: 1px solid var(--wf-line-strong); border-radius: 9px;
        }
        .wf .btn-outline-success:hover { color: #fff; border-color: transparent; background: linear-gradient(135deg, var(--wf-emerald-deep), var(--wf-teal)); }

        /* ---------- Pencarian ---------- */
        .wf-search { position: relative; width: 280px; max-width: 100%; }
        .wf-search i { position: absolute; top: 50%; left: 13px; transform: translateY(-50%); color: var(--wf-mute); font-size: .85rem; pointer-events: none; }
        .wf-search input {
            width: 100%; height: 40px; padding: 8px 14px 8px 36px;
            background: var(--wf-field); color: var(--wf-ink);
            border: 1px solid var(--wf-line-strong); border-radius: 10px;
            font-family: inherit; font-size: .9rem;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .wf-search input::placeholder { color: rgba(90, 122, 110, .65); }
        .wf-search input:focus { outline: 0; background: #fff; border-color: var(--wf-emerald); box-shadow: 0 0 0 3px rgba(5, 150, 105, .16); }

        /* ---------- Tabel ---------- */
        .wf .wf-table { margin: 0; border-collapse: separate; border-spacing: 0; color: var(--wf-text); }
        .wf .wf-table thead th {
            background: #e8f3ee; color: #3d6558;
            font-size: .8rem; font-weight: 600;
            padding: 13px 14px; border: 0;
            border-bottom: 1px solid var(--wf-line-strong);
            white-space: nowrap;
        }
        .wf .wf-table thead th:first-child { border-top-left-radius: 10px; }
        .wf .wf-table thead th:last-child  { border-top-right-radius: 10px; }
        .wf .wf-table tbody td {
            padding: 14px; vertical-align: middle;
            border: 0; border-bottom: 1px solid var(--wf-line);
            background: transparent !important;
        }
        .wf .wf-table tbody tr { transition: background .15s; }
        .wf .wf-table tbody tr.alur-row:hover td { background: rgba(5, 150, 105, .06) !important; }
        .wf .wf-table tbody tr.alur-row:hover td:first-child { box-shadow: inset 3px 0 0 var(--wf-emerald); }
        .wf .wf-no, .wf .wf-date { font-family: 'JetBrains Mono', ui-monospace, monospace; font-size: .8rem; color: #1d4a3c; }
        .wf .wf-layanan { font-weight: 600; color: var(--wf-ink); }
        .wf .wf-judul { font-weight: 700; color: var(--wf-ink); }

        .wf-pill {
            display: inline-block; padding: 3px 11px;
            font-size: .76rem; font-weight: 600; white-space: nowrap;
            color: var(--wf-emerald-deep);
            background: rgba(5, 150, 105, .10);
            border: 1px solid rgba(5, 150, 105, .32);
            border-radius: 999px;
        }
        .wf-pill.is-teal {
            color: var(--wf-teal);
            background: rgba(14, 116, 144, .09);
            border-color: rgba(14, 116, 144, .32);
        }

        .wf-empty { padding: 38px 0 30px; text-align: center; color: var(--wf-mute); }
        .wf-empty i {
            display: grid; place-items: center; margin: 0 auto 12px;
            width: 52px; height: 52px; border-radius: 14px; font-size: 1.2rem;
            color: var(--wf-emerald-deep);
            background: rgba(5, 150, 105, .10); border: 1px solid rgba(5, 150, 105, .28);
        }

        @media (max-width: 767.98px) {
            .wf .page-heading { font-size: 1.5rem; }
            .wf .card-body { padding: 14px; }
            .wf-search { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            .wf * { transition: none !important; animation: none !important; }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $configs      = collect($workflowConfigs);
    $totalAlur    = $configs->count();
    $totalTahap   = (int) $configs->sum('jumlah_tahapan');
    $terakhirUbah = $configs->max('updated_at');
?>
<div class="content-wrapper wf">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-md-8">
                    <h1 class="page-heading m-0">Data Alur Pengajuan</h1>
                    <div class="helper-text mt-1">Daftar alur pengajuan yang sudah tersimpan.</div>
                </div>
                <div class="col-md-4 text-md-right mt-2 mt-md-0">
                    <a href="<?php echo e(route('system.workflow-config')); ?>" class="btn btn-success">
                        <i class="fas fa-plus mr-1"></i> Tambah Alur
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <!-- Ringkasan -->
            <div class="row mb-3">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="wf-stat">
                        <div class="wf-stat-icon"><i class="fas fa-project-diagram"></i></div>
                        <div>
                            <div class="wf-stat-value"><?php echo e($totalAlur); ?></div>
                            <div class="wf-stat-label">Total alur</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="wf-stat">
                        <div class="wf-stat-icon"><i class="fas fa-stream"></i></div>
                        <div>
                            <div class="wf-stat-value"><?php echo e($totalTahap); ?></div>
                            <div class="wf-stat-label">Total tahapan</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="wf-stat">
                        <div class="wf-stat-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="wf-stat-value is-date"><?php echo e($terakhirUbah ? date('d-m-Y H:i', strtotime($terakhirUbah)) : '—'); ?></div>
                            <div class="wf-stat-label">Terakhir diubah</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-database"></i> Daftar Alur
                    </h3>
                    <div class="wf-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="filter-alur" placeholder="Cari judul, divisi, atau layanan..." autocomplete="off">
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table wf-table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Judul Alur</th>
                                <th>Divisi Pemroses</th>
                                <th>Jenis Layanan</th>
                                <th style="width: 140px;">Jumlah Tahapan</th>
                                <th style="width: 180px;">Terakhir Diubah</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-alur">
                            <?php $__empty_1 = true; $__currentLoopData = $workflowConfigs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="alur-row">
                                    <td class="wf-no"><?php echo e($index + 1); ?></td>
                                    <td class="wf-judul"><?php echo e($config->judul_alur); ?></td>
                                    <td><span class="wf-pill is-teal"><?php echo e($config->nama_divisi); ?></span></td>
                                    <td class="wf-layanan"><?php echo e($config->nama_layanan); ?></td>
                                    <td><span class="wf-pill"><?php echo e($config->jumlah_tahapan); ?> tahapan</span></td>
                                    <td class="wf-date"><?php echo e($config->updated_at ? date('d-m-Y H:i', strtotime($config->updated_at)) : '-'); ?></td>
                                    <td class="text-center">
                                        <a
                                            href="<?php echo e(route('system.workflow-config.edit', $config->id)); ?>"
                                            class="btn btn-sm btn-outline-success"
                                            title="Ubah alur"
                                            aria-label="Ubah alur"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="wf-empty">
                                            <i class="fas fa-project-diagram"></i>
                                            <div class="mb-3">Belum ada alur pengajuan yang tersimpan.</div>
                                            <a href="<?php echo e(route('system.workflow-config')); ?>" class="btn btn-success btn-sm">
                                                <i class="fas fa-plus mr-1"></i> Buat Alur Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <tr id="alur-empty" style="display: none">
                                <td colspan="7">
                                    <div class="wf-empty">
                                        <i class="fas fa-search"></i>
                                        <div>Tidak ada alur yang cocok dengan pencarian.</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
    $(function()
    {
        $('#filter-alur').on('input', function()
        {
            var keyword = $.trim($(this).val()).toLowerCase();
            var rows    = $('#tbody-alur tr.alur-row');
            var shown   = 0;

            rows.each(function()
            {
                var match = $(this).text().toLowerCase().indexOf(keyword) > -1;

                $(this).toggle(match);

                if (match)
                {
                    shown++;
                }
            });

            $('#alur-empty').toggle(rows.length > 0 && shown === 0);
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/system/workflow-config-list.blade.php ENDPATH**/ ?>