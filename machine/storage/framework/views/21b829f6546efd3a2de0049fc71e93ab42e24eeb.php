

<?php $__env->startSection('header'); ?>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================
           Daftar Tugas Alur — hi-tech theme (skala font ringkas)
           Selaras dengan halaman Users dan Alur Pengajuan
           ========================================================== */
        .tg {
            --tg-canvas: #edf4f1;
            --tg-ink: #06241c;
            --tg-text: #12372d;
            --tg-mute: #5a7a6e;
            --tg-line: rgba(0, 107, 60, .14);
            --tg-line-strong: rgba(0, 107, 60, .30);
            --tg-field: #f5faf8;
            --tg-emerald: #059669;
            --tg-emerald-deep: #047857;
            --tg-teal: #0e7490;
            --tg-mint: #5df2bd;
            --tg-radius: 12px;
            font-family: 'Space Grotesk', system-ui, sans-serif;
            font-size: .875rem;
            color: var(--tg-text);
        }

        .content-wrapper.tg {
            background-color: var(--tg-canvas) !important;
            background-image:
                radial-gradient(820px 380px at 88% -6%, rgba(14, 116, 144, .12), transparent 62%),
                radial-gradient(700px 360px at 0% 0%, rgba(5, 150, 105, .11), transparent 62%),
                linear-gradient(rgba(0, 107, 60, .055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 107, 60, .055) 1px, transparent 1px) !important;
            background-size: auto, auto, 32px 32px, 32px 32px !important;
        }

        /* ---------- Header ---------- */
        .tg .page-heading {
            display: flex; align-items: center; gap: 10px;
            margin: 0; font-size: 1.35rem; font-weight: 600; letter-spacing: -.01em;
            color: var(--tg-ink) !important;
        }
        .tg .page-heading::before {
            content: '';
            width: 4px; height: 22px; border-radius: 3px;
            background: linear-gradient(180deg, var(--tg-emerald), var(--tg-teal));
            box-shadow: 0 0 12px rgba(5, 150, 105, .5);
        }
        .tg .helper-text { margin-top: 4px; padding-left: 14px; color: var(--tg-mute); font-size: .78rem; }

        /* ---------- Kartu ringkasan (fokus visual halaman) ---------- */
        .tg-stat {
            position: relative;
            display: flex; align-items: center; gap: 13px;
            padding: 13px 16px;
            border-radius: var(--tg-radius);
            background: linear-gradient(135deg, #06241c 0%, #0a3a2f 60%, #0b3b45 100%);
            border: 1px solid rgba(93, 242, 189, .22);
            box-shadow: 0 16px 32px -20px rgba(6, 36, 28, .8), inset 0 1px 0 rgba(255, 255, 255, .06);
            overflow: hidden;
        }
        .tg-stat::before {
            content: '';
            position: absolute; top: 0; bottom: 0; left: 0; width: 40%;
            background: linear-gradient(90deg, transparent, rgba(93, 242, 189, .18), transparent);
            animation: tg-sweep 1.6s .25s ease-out 1 both;
            pointer-events: none;
        }
        .tg-stat::after {
            content: '';
            position: absolute; left: 0; right: 0; bottom: 0; height: 2px;
            background: linear-gradient(90deg, var(--tg-mint), #22d3ee, transparent);
        }
        @keyframes  tg-sweep { from { transform: translateX(-120%); } to { transform: translateX(260%); } }
        .tg-stat-icon {
            width: 36px; height: 36px; flex: none;
            display: grid; place-items: center;
            border-radius: 10px; font-size: .9rem;
            color: var(--tg-mint);
            background: rgba(93, 242, 189, .10);
            border: 1px solid rgba(93, 242, 189, .32);
            box-shadow: 0 0 14px rgba(93, 242, 189, .16);
        }
        .tg-stat-value {
            font-size: 1.4rem; font-weight: 600; line-height: 1;
            color: var(--tg-mint);
            text-shadow: 0 0 16px rgba(93, 242, 189, .4);
            font-variant-numeric: tabular-nums;
        }
        .tg-stat-label { margin-top: 5px; font-size: .74rem; color: #8fc9b5; }

        /* ---------- Panel + siku HUD ---------- */
        .tg .card {
            position: relative;
            background: #fff !important;
            color: var(--tg-text);
            border: 1px solid var(--tg-line) !important;
            border-radius: var(--tg-radius);
            box-shadow: 0 18px 40px -26px rgba(6, 36, 28, .35), 0 1px 0 rgba(255, 255, 255, .8) inset;
        }
        .tg .card::before, .tg .card::after {
            content: '';
            position: absolute; width: 16px; height: 16px;
            pointer-events: none; z-index: 2;
            border: 2px solid var(--tg-emerald);
        }
        .tg .card::before { top: -1px; left: -1px; border-right: 0; border-bottom: 0; border-top-left-radius: var(--tg-radius); }
        .tg .card::after  { bottom: -1px; right: -1px; border-left: 0; border-top: 0; border-bottom-right-radius: var(--tg-radius); }

        .tg .card-header {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
            background: linear-gradient(180deg, #f7fbf9, #fff) !important;
            border-bottom: 1px solid var(--tg-line);
            border-radius: var(--tg-radius) var(--tg-radius) 0 0;
            padding: 12px 18px;
        }
        .tg .card-header::before, .tg .card-header::after { display: none !important; }
        .tg .card-title {
            float: none; display: flex; align-items: center; gap: 9px;
            margin: 0; font-size: .92rem; font-weight: 600; color: var(--tg-ink);
        }
        .tg .card-title i { color: var(--tg-emerald); font-size: .85rem; }
        .tg .card-body { padding: 16px 18px; }
        .tg-tools { display: flex; align-items: center; gap: 8px; }

        .tg-loader {
            position: absolute; top: 0; right: 0; bottom: 0; left: 0; z-index: 5;
            background: rgba(255, 255, 255, .72); border-radius: var(--tg-radius);
        }
        .tg-loader i {
            position: absolute; top: 50%; left: 50%; margin: -14px 0 0 -14px;
            width: 28px; height: 28px; line-height: 28px; text-align: center;
            color: var(--tg-emerald); font-size: 1.4rem;
        }

        /* ---------- Kontrol ---------- */
        .tg-search { position: relative; width: 250px; max-width: 100%; }
        .tg-search i { position: absolute; top: 50%; left: 12px; transform: translateY(-50%); color: var(--tg-mute); font-size: .78rem; pointer-events: none; }
        .tg-search input {
            width: 100%; height: 34px; padding: 6px 12px 6px 32px;
            background: var(--tg-field); color: var(--tg-ink);
            border: 1px solid var(--tg-line-strong); border-radius: 9px;
            font-family: inherit; font-size: .82rem;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .tg-search input::placeholder { color: rgba(90, 122, 110, .65); }
        .tg-search input:focus { outline: 0; background: #fff; border-color: var(--tg-emerald); box-shadow: 0 0 0 3px rgba(5, 150, 105, .15); }

        .tg-btn {
            width: 34px; height: 34px; display: grid; place-items: center; padding: 0;
            color: var(--tg-mute); background: #fff;
            border: 1px solid var(--tg-line-strong); border-radius: 9px; font-size: .8rem;
            transition: color .15s, border-color .15s, background .15s;
        }
        .tg-btn:hover { color: var(--tg-emerald-deep); border-color: var(--tg-emerald); background: var(--tg-field); }
        .tg-btn:focus-visible { outline: 2px solid var(--tg-teal); outline-offset: 2px; }

        .tg-chip {
            display: inline-block; padding: 3px 10px;
            font-size: .72rem; font-weight: 600; white-space: nowrap;
            color: var(--tg-emerald-deep);
            background: rgba(5, 150, 105, .10);
            border: 1px solid rgba(5, 150, 105, .30);
            border-radius: 999px;
        }
        .tg-chip.is-teal {
            color: var(--tg-teal);
            background: rgba(14, 116, 144, .09);
            border-color: rgba(14, 116, 144, .30);
        }

        /* ---------- Tabel ---------- */
        .tg .tg-table { margin: 0; border-collapse: separate; border-spacing: 0; color: var(--tg-text); font-size: .82rem; }
        .tg .tg-table thead th {
            background: #e8f3ee; color: #3d6558;
            font-size: .74rem; font-weight: 600;
            padding: 10px 12px; border: 0;
            border-bottom: 1px solid var(--tg-line-strong);
            white-space: nowrap;
        }
        .tg .tg-table thead th:first-child { border-top-left-radius: 9px; }
        .tg .tg-table thead th:last-child  { border-top-right-radius: 9px; }
        .tg .tg-table tbody td {
            padding: 11px 12px; vertical-align: middle;
            border: 0; border-bottom: 1px solid var(--tg-line);
            background: transparent !important;
        }
        .tg .tg-table tbody tr { transition: background .15s; }
        .tg .tg-table tbody tr.tg-row:hover td { background: rgba(5, 150, 105, .06) !important; }
        .tg .tg-table tbody tr.tg-row:hover td:first-child { box-shadow: inset 3px 0 0 var(--tg-emerald); }
        .tg .tg-code, .tg .tg-date { font-family: 'JetBrains Mono', ui-monospace, monospace; font-size: .74rem; color: #1d4a3c; white-space: nowrap; }
        .tg .tg-code { font-weight: 500; }
        .tg .tg-judul { font-weight: 600; color: var(--tg-ink); }
        .tg .tg-muted { color: var(--tg-mute); }

        /* Tombol aksi dari server */
        .tg .tg-table .btn {
            padding: 4px 11px; font-size: .74rem; font-weight: 600; font-family: inherit;
            border-radius: 8px; transition: transform .15s, box-shadow .2s, background .2s;
        }
        .tg .tg-table .btn-success, .tg .tg-table .btn-primary, .tg .tg-table .btn-info {
            color: #fff; border: 0;
            background: linear-gradient(135deg, var(--tg-emerald-deep), var(--tg-teal));
            box-shadow: 0 8px 16px -10px rgba(4, 120, 87, .8);
        }
        .tg .tg-table .btn:hover { color: #fff; transform: translateY(-1px); }
        .tg .tg-table .btn:focus-visible { outline: 2px solid var(--tg-teal); outline-offset: 2px; }
        .tg .tg-table .btn-outline-success, .tg .tg-table .btn-outline-primary, .tg .tg-table .btn-light {
            color: var(--tg-emerald-deep); background: #fff; border: 1px solid var(--tg-line-strong);
        }

        .tg-empty { padding: 30px 0 22px; text-align: center; color: var(--tg-mute); font-size: .82rem; }
        .tg-empty i {
            display: grid; place-items: center; margin: 0 auto 10px;
            width: 42px; height: 42px; border-radius: 12px; font-size: 1rem;
            color: var(--tg-emerald-deep);
            background: rgba(5, 150, 105, .10); border: 1px solid rgba(5, 150, 105, .26);
        }

        @media (max-width: 767.98px) {
            .tg .page-heading { font-size: 1.2rem; }
            .tg .card-body { padding: 12px; }
            .tg-tools { width: 100%; }
            .tg-search { flex: 1; width: auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            .tg * { transition: none !important; animation: none !important; }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper tg">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h1 class="page-heading"><?php echo e($title); ?></h1>
                    <div class="helper-text">Daftar Pengajuan sesuai role dan divisi.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <!-- Ringkasan -->
            <div class="row mb-3">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="tg-stat">
                        <div class="tg-stat-icon"><i class="fas fa-tasks"></i></div>
                        <div>
                            <div class="tg-stat-value" id="stat-tugas">0</div>
                            <div class="tg-stat-label">Total Pengajuan</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="tg-stat">
                        <div class="tg-stat-icon"><i class="fas fa-stream"></i></div>
                        <div>
                            <div class="tg-stat-value" id="stat-tahapan">0</div>
                            <div class="tg-stat-label">Jenis tahapan</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tg-stat">
                        <div class="tg-stat-icon"><i class="fas fa-user-friends"></i></div>
                        <div>
                            <div class="tg-stat-value" id="stat-pemohon">0</div>
                            <div class="tg-stat-label">Pemohon</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="tg-loader" id="loader-steps" style="display: none">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list"></i> Daftar Pengajuan
                        <span class="tg-chip" id="steps-count">0 pengajuan</span>
                    </h3>
                    <div class="tg-tools">
                        <div class="tg-search">
                            <i class="fas fa-search"></i>
                            <input type="text" id="filter-steps" placeholder="Cari kode, judul, atau pemohon..." autocomplete="off">
                        </div>
                        <button type="button" class="tg-btn" id="btn-refresh-steps" onclick="loadWorkflowSteps()" title="Muat ulang" aria-label="Muat ulang">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table tg-table" id="workflow-steps-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Judul Pengajuan</th>
                                    <th>Pemohon</th>
                                    <th>Divisi</th>
                                    <th>Tahapan</th>
                                    <th>Diperbarui</th>
                                    <th class="text-center">Aksi</th>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
    $(function ()
    {
        loadWorkflowSteps();

        $('#filter-steps').on('input', applyWorkflowFilter);
    });

    function escapeStepHtml(value)
    {
        return $('<div>').text(value == null ? '' : value).html();
    }

    function loadWorkflowSteps()
    {
        $('#loader-steps').show();
        $('#btn-refresh-steps i').addClass('fa-spin');

        $.post('<?php echo e(route('workflow.steps.data')); ?>', {
            _token: '<?php echo e(csrf_token()); ?>'
        }, function (rows)
        {
            renderWorkflowSteps(rows);
        }).fail(function (xhr)
        {
            Toast.fire({
                icon: 'error',
                title: (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal memuat daftar pengajuan.'
            });
        }).always(function ()
        {
            $('#loader-steps').hide();
            $('#btn-refresh-steps i').removeClass('fa-spin');
        });
    }

    function renderWorkflowSteps(rows)
    {
        var body      = $('#workflow-steps-table').find('tbody');
        var tahapan   = {};
        var pemohon   = {};

        body.empty();

        $.each(rows, function (index, row)
        {
            if (row.nama_tahapan) tahapan[row.nama_tahapan] = true;
            if (row.nama_pemohon) pemohon[row.nama_pemohon] = true;

            body.append(
                '<tr class="tg-row">' +
                    '<td><span class="tg-code">' + escapeStepHtml(row.code) + '</span></td>' +
                    '<td class="tg-judul">' + escapeStepHtml(row.judul) + '</td>' +
                    '<td>' + escapeStepHtml(row.nama_pemohon) + '</td>' +
                    '<td>' + (row.nama_divisi
                        ? '<span class="tg-chip is-teal">' + escapeStepHtml(row.nama_divisi) + '</span>'
                        : '<span class="tg-muted">-</span>') + '</td>' +
                    '<td><span class="tg-chip">' + escapeStepHtml(row.nama_tahapan) + '</span></td>' +
                    '<td class="tg-date">' + escapeStepHtml(row.updated_label) + '</td>' +
                    '<td class="text-center">' + row.button + '</td>' +
                '</tr>'
            );
        });

        body.append(
            '<tr id="steps-empty" style="display: none"><td colspan="7">' +
                '<div class="tg-empty"><i class="fas fa-inbox"></i>' +
                '<div id="steps-empty-text"></div></div>' +
            '</td></tr>'
        );

        $('#stat-tugas').text(rows.length);
        $('#stat-tahapan').text(Object.keys(tahapan).length);
        $('#stat-pemohon').text(Object.keys(pemohon).length);

        applyWorkflowFilter();
    }

    function applyWorkflowFilter()
    {
        var keyword = $.trim($('#filter-steps').val()).toLowerCase();
        var rows    = $('#workflow-steps-table tbody tr.tg-row');
        var shown   = 0;

        rows.each(function ()
        {
            var match = $(this).text().toLowerCase().indexOf(keyword) > -1;

            $(this).toggle(match);

            if (match)
            {
                shown++;
            }
        });

        $('#steps-count').text(shown + ' pengajuan');

        $('#steps-empty-text').text(
            rows.length === 0
                ? 'Belum ada pengajuan untuk akun ini.'
                : 'Tidak ada pengajuan yang cocok dengan pencarian.'
        );

        $('#steps-empty').toggle(shown === 0);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/contents/workflow/steps.blade.php ENDPATH**/ ?>