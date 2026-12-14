@extends('layouts.main')

@section('header')
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================
           Pengaturan Alur Pengajuan — hi-tech theme
           Selaras dengan halaman Users (kanvas terang, aksen emerald/teal)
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
        .wf .breadcrumb { background: transparent; font-size: .85rem; }
        .wf .breadcrumb-item, .wf .breadcrumb-item.active,
        .wf .breadcrumb-item + .breadcrumb-item::before { color: var(--wf-mute); }

        /* ---------- Panel + siku HUD ---------- */
        .wf .config-card {
            position: relative;
            background: #fff !important;
            color: var(--wf-text);
            border: 1px solid var(--wf-line) !important;
            border-radius: var(--wf-radius);
            box-shadow: 0 20px 44px -26px rgba(6, 36, 28, .35), 0 1px 0 rgba(255, 255, 255, .8) inset;
        }
        .wf .config-card::before, .wf .config-card::after {
            content: '';
            position: absolute; width: 20px; height: 20px;
            pointer-events: none; z-index: 2;
            border: 2px solid var(--wf-emerald);
        }
        .wf .config-card::before { top: -1px; left: -1px; border-right: 0; border-bottom: 0; border-top-left-radius: var(--wf-radius); }
        .wf .config-card::after  { bottom: -1px; right: -1px; border-left: 0; border-top: 0; border-bottom-right-radius: var(--wf-radius); }

        .wf .config-card > .card-header {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            background: linear-gradient(180deg, #f7fbf9, #fff) !important;
            border-bottom: 1px solid var(--wf-line);
            border-radius: var(--wf-radius) var(--wf-radius) 0 0;
            padding: 16px 22px;
        }
        .wf .config-card > .card-header::before,
        .wf .config-card > .card-header::after { display: none !important; }
        .wf .card-title {
            float: none; display: flex; align-items: center; gap: 10px;
            margin: 0; font-size: 1.02rem; font-weight: 600; color: var(--wf-ink);
        }
        .wf .card-title i { color: var(--wf-emerald); }
        .wf .config-card > .card-body { padding: 22px; }

        /* ---------- Form ---------- */
        .wf .section-label { display: block; margin-bottom: 6px; color: var(--wf-mute); font-size: .84rem; font-weight: 500; }
        .wf .form-control {
            height: 42px;
            background: var(--wf-field);
            color: var(--wf-ink);
            border: 1px solid var(--wf-line-strong);
            border-radius: 10px;
            font-family: inherit;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .wf .form-control::placeholder { color: rgba(90, 122, 110, .6); }
        .wf .form-control:focus {
            background: #fff; color: var(--wf-ink);
            border-color: var(--wf-emerald);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .16), 0 0 18px rgba(5, 150, 105, .14);
        }

        /* ---------- Tombol ---------- */
        .wf .btn { border-radius: 10px; font-weight: 600; font-family: inherit; transition: transform .15s, box-shadow .2s, background .2s; }
        .wf .btn:focus-visible { outline: 2px solid var(--wf-teal); outline-offset: 2px; }
        .wf .btn-success {
            color: #fff; border: 0;
            background: linear-gradient(135deg, var(--wf-emerald-deep), var(--wf-teal));
            box-shadow: 0 10px 22px -10px rgba(4, 120, 87, .75);
        }
        .wf .btn-success:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 14px 28px -10px rgba(4, 120, 87, .9); }
        .wf .btn-light { color: var(--wf-text); background: #fff; border: 1px solid var(--wf-line-strong); }
        .wf .btn-light:hover { color: var(--wf-emerald-deep); border-color: var(--wf-emerald); background: var(--wf-field); }
        .wf-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; margin: 18px 0 28px; }

        /* ---------- Tahapan (editor) ---------- */
        .wf .step-item {
            position: relative;
            display: flex; align-items: flex-start; gap: 14px;
            padding: 16px; margin-bottom: 22px;
            border: 1px solid var(--wf-line);
            border-radius: 12px;
            background: #fbfdfc;
            transition: border-color .18s, box-shadow .18s;
        }
        .wf .step-item:last-child { margin-bottom: 0; }
        .wf .step-item:hover, .wf .step-item:focus-within {
            border-color: var(--wf-emerald);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .08);
        }
        .wf .step-item:not(:last-child)::after {
            content: '';
            position: absolute; left: 32px; bottom: -23px;
            width: 2px; height: 22px;
            background: linear-gradient(180deg, var(--wf-emerald), var(--wf-teal));
            opacity: .55;
        }
        .wf .step-number {
            display: flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; flex: 0 0 34px;
            border-radius: 10px;
            color: #fff; font-weight: 700;
            background: linear-gradient(135deg, var(--wf-emerald-deep), var(--wf-teal));
            box-shadow: 0 8px 18px -8px rgba(4, 120, 87, .8);
        }
        .wf .step-content { flex: 1; min-width: 0; }
        .wf .step-actions { display: flex; gap: 6px; }
        .wf .step-actions button {
            width: 32px; height: 32px;
            border: 1px solid var(--wf-line-strong); border-radius: 8px;
            background: #fff; color: var(--wf-mute);
            transition: color .15s, border-color .15s, background .15s;
        }
        .wf .step-actions button:hover { color: var(--wf-emerald-deep); border-color: var(--wf-emerald); background: var(--wf-field); }
        .wf .step-actions button:last-child:hover { color: #e11d48; border-color: #e11d48; background: rgba(225, 29, 72, .06); }
        .wf .step-actions button:focus-visible { outline: 2px solid var(--wf-teal); outline-offset: 2px; }

        /* ---------- Pratinjau (panel gelap = fokus visual halaman) ---------- */
        .wf .card.wf-preview {
            background: linear-gradient(145deg, #06241c 0%, #0a3a2f 62%, #0b3b45 100%) !important;
            border-color: rgba(93, 242, 189, .25) !important;
            box-shadow: 0 24px 50px -24px rgba(6, 36, 28, .85), inset 0 1px 0 rgba(255, 255, 255, .06);
        }
        .wf .wf-preview::before, .wf .wf-preview::after { border-color: var(--wf-mint); }
        .wf .wf-preview > .card-header { background: transparent !important; border-bottom: 1px solid rgba(93, 242, 189, .18); }
        .wf .wf-preview .card-title { color: #fff; }
        .wf .wf-preview .card-title i { color: var(--wf-mint); }
        .wf .wf-preview > .card-body { min-height: 220px; }

        .wf-chip {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 11px; border-radius: 999px;
            font-size: .78rem; font-weight: 600; white-space: nowrap;
            color: var(--wf-mint);
            background: rgba(93, 242, 189, .10);
            border: 1px solid rgba(93, 242, 189, .30);
        }
        .wf-chip.is-empty { color: #86ad9f; background: transparent; border-style: dashed; border-color: rgba(134, 173, 159, .45); font-weight: 500; }
        #preview-context { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }

        .wf .preview-step {
            display: flex; align-items: center; gap: 14px;
            padding: 12px 14px;
            border: 1px solid rgba(93, 242, 189, .22);
            border-radius: 12px;
            background: rgba(93, 242, 189, .05);
        }
        .wf .preview-index {
            display: grid; place-items: center;
            width: 30px; height: 30px; flex: none; border-radius: 50%;
            color: #06241c; background: var(--wf-mint);
            font-size: .82rem; font-weight: 700;
            box-shadow: 0 0 16px rgba(93, 242, 189, .55);
        }
        .wf .preview-title { color: #fff; font-weight: 600; }
        .wf .preview-role { color: #8fc9b5; font-size: .78rem; }
        .wf .wf-preview .step-connector {
            width: 2px; height: 18px; margin-left: 28px;
            background: linear-gradient(180deg, var(--wf-mint), rgba(93, 242, 189, .15));
        }
        .wf .wf-empty { padding: 28px 0; text-align: center; color: #8fc9b5; }

        /* ---------- Daftar Role Akses ---------- */
        .wf .wf-role {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 0; border-bottom: 1px solid var(--wf-line);
        }
        .wf .wf-role:last-child { border-bottom: 0; padding-bottom: 0; }
        .wf .wf-role i {
            display: grid; place-items: center;
            width: 32px; height: 32px; border-radius: 9px; font-size: .8rem;
            color: var(--wf-emerald-deep);
            background: rgba(5, 150, 105, .10);
            border: 1px solid rgba(5, 150, 105, .28);
        }

        @media (max-width: 767.98px) {
            .wf .step-item { flex-wrap: wrap; }
            .wf .step-content { flex-basis: calc(100% - 50px); }
            .wf .step-actions { width: 100%; justify-content: flex-end; }
            .wf .config-card > .card-body { padding: 16px; }
            .wf .page-heading { font-size: 1.5rem; }
            .wf-actions .btn { flex: 1 1 auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            .wf * { transition: none !important; }
        }
    </style>
@endsection

@section('content')
<div class="content-wrapper wf">
    <input type="hidden" id="workflow-config-id" value="{{ $workflowConfig->id ?? '' }}">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-md-7">
                    <h1 class="page-heading mb-1">{{ $title }}</h1>
                    <div class="helper-text">Atur tahapan dan Role Akses yang bertanggung jawab pada setiap proses layanan.</div>
                </div>
                <div class="col-md-5">
                    <ol class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">System</li>
                        <li class="breadcrumb-item active">{{ $title }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-7">
                    <div class="card config-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-sliders-h"></i>
                                Identitas Alur
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="section-label" for="workflow-title">Judul Alur</label>
                                <input
                                    type="text"
                                    id="workflow-title"
                                    class="form-control"
                                    value="{{ $workflowConfig->judul_alur ?? '' }}"
                                    placeholder="Contoh: Alur Telaah Nota Kesepahaman"
                                    maxlength="255"
                                >
                                <div class="helper-text mt-1">Nama untuk membedakan dan mengenali konfigurasi alur ini.</div>
                            </div>

                            <div class="form-group">
                                <label class="section-label" for="workflow-division">Divisi Pemroses</label>
                                <select id="workflow-division" class="form-control">
                                    <option value="">Pilih divisi</option>
                                    @foreach($divisions as $division)
                                        <option value="{{ $division->id }}" {{ isset($workflowConfig) && (int) $workflowConfig->division_id === (int) $division->id ? 'selected' : '' }}>{{ $division->nama_divisi }}</option>
                                    @endforeach
                                </select>
                                <div class="helper-text mt-1">Alur ini berlaku untuk divisi yang dipilih.</div>
                            </div>

                            <div class="form-group mb-0">
                                <label class="section-label" for="workflow-service">Jenis Layanan</label>
                                <select id="workflow-service" class="form-control">
                                    <option value="">Pilih jenis layanan</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ isset($workflowConfig) && (int) $workflowConfig->master_layanan_id === (int) $service->id ? 'selected' : '' }}>{{ $service->nama_layanan }}</option>
                                    @endforeach
                                </select>
                                <div class="helper-text mt-1">Pilih layanan yang akan memakai alur ini.</div>
                            </div>
                        </div>
                    </div>

                    <div class="card config-card mt-4">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title mb-1">
                                    <i class="fas fa-stream"></i>
                                    Tahapan Proses
                                </h3>
                                <div class="helper-text">Tambahkan tahapan, lalu tentukan Role Akses penanggung jawabnya.</div>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" onclick="addWorkflowStep()">
                                <i class="fas fa-plus mr-1"></i> Tambah Tahap
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="workflow-steps"></div>
                            <div class="helper-text mt-4">
                                <i class="fas fa-info-circle mr-1"></i>
                                Alur yang sudah disimpan bisa diubah kembali dari halaman Data Alur Pengajuan.
                            </div>
                        </div>
                    </div>

                    <div class="wf-actions">
                        <a href="{{ route('system.workflow-config.data') }}" class="btn btn-light">
                            <i class="fas fa-list mr-1"></i> Data Tersimpan
                        </a>
                        <button type="button" class="btn btn-light" onclick="resetWorkflowEditor()">
                            <i class="fas fa-undo mr-1"></i> Atur Ulang
                        </button>
                        <button type="button" class="btn btn-light" onclick="showWorkflowPreview()">
                            <i class="fas fa-eye mr-1"></i> Pratinjau
                        </button>
                        <button type="button" class="btn btn-success" onclick="saveWorkflowConfig()">
                            <i class="fas fa-save mr-1"></i> Simpan Alur
                        </button>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card config-card wf-preview">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-project-diagram"></i>
                                Pratinjau Alur
                            </h3>
                            <span class="wf-chip" id="preview-count">0 tahap</span>
                        </div>
                        <div class="card-body">
                            <div id="preview-context"></div>
                            <div id="workflow-preview"></div>
                        </div>
                    </div>

                    <div class="card config-card mt-4">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title mb-1">
                                    <i class="fas fa-users-cog"></i>
                                    Role Akses
                                </h3>
                                <div class="helper-text">Role Akses yang dapat dipilih sebagai penanggung jawab tahap.</div>
                            </div>
                        </div>
                        <div class="card-body">
                            @foreach($menuGroups as $group)
                                <div class="wf-role">
                                    <i class="fas fa-user-shield"></i>
                                    <span>{{ $group->nama }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    var workflowGroupOptions = @json($menuGroups->map(function ($group) {
        return [
            'id' => $group->id,
            'nama' => $group->nama
        ];
    })->values());

    var workflowInitialSteps = @json($workflowSteps);

    $(function()
    {
        renderWorkflowSteps(workflowInitialSteps);
        updateWorkflowPreview();

        $('#workflow-title').on('input', updateWorkflowPreview);
        $('#workflow-division, #workflow-service').on('change', updateWorkflowPreview);
        $('#workflow-steps').on('input change', '.workflow-step-name, .workflow-step-group, .workflow-step-allow-upload, .workflow-step-require-upload', function()
        {
            if ($(this).hasClass('workflow-step-allow-upload'))
            {
                var stepItem = $(this).closest('.step-item');
                var allowUpload = $(this).val() === '1';
                var requireSelect = stepItem.find('.workflow-step-require-upload');

                requireSelect.prop('disabled', !allowUpload);

                if (!allowUpload)
                {
                    requireSelect.val('0');
                }
            }

            updateWorkflowPreview();
        });
    });

    function escapeWorkflowHtml(value)
    {
        return $('<div>').text(value || '').html();
    }

    function getWorkflowGroupOptions(selectedId)
    {
        var html = '<option value="">Pilih Role Akses</option>';

        workflowGroupOptions.forEach(function(group)
        {
            var selected = String(group.id) === String(selectedId) ? ' selected' : '';

            html += '<option value="' + group.id + '"' + selected + '>' +
                escapeWorkflowHtml(group.nama) +
                '</option>';
        });

        return html;
    }

    function renderWorkflowSteps(steps)
    {
        $('#workflow-steps').empty();

        steps.forEach(function(step)
        {
            appendWorkflowStep(
                step.nama,
                step.menu_group_id,
                step.allow_document_upload,
                step.require_document_upload
            );
        });

        refreshWorkflowStepNumbers();
        updateWorkflowPreview();
    }

    function getWorkflowYesNoOptions(selectedValue)
    {
        var value = String(selectedValue || '0');

        return '<option value="1"' + (value === '1' ? ' selected' : '') + '>Ya</option>' +
            '<option value="0"' + (value === '0' ? ' selected' : '') + '>Tidak</option>';
    }

    function appendWorkflowStep(name, groupId, allowDocumentUpload, requireDocumentUpload)
    {
        var allowValue = String(allowDocumentUpload || '0');
        var requireValue = String(requireDocumentUpload || '0');

        if (allowValue !== '1')
        {
            requireValue = '0';
        }

        var stepHtml = `
            <div class="step-item">
                <div class="step-number">0</div>
                <div class="step-content">
                    <div class="form-group mb-3">
                        <label class="section-label">Nama Tahapan</label>
                        <input type="text" class="form-control workflow-step-name" value="${escapeWorkflowHtml(name || '')}" placeholder="Contoh: Pemeriksaan Dokumen">
                    </div>
                    <div class="form-group mb-3">
                        <label class="section-label">Role Akses Penanggung Jawab</label>
                        <select class="form-control workflow-step-group">
                            ${getWorkflowGroupOptions(groupId)}
                        </select>
                        <div class="helper-text mt-1">Role Akses yang bertanggung jawab menangani tahap ini.</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="section-label">Tersedia upload dokumen?</label>
                        <select class="form-control workflow-step-allow-upload">
                            ${getWorkflowYesNoOptions(allowValue)}
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="section-label">Wajib upload?</label>
                        <select class="form-control workflow-step-require-upload" ${allowValue === '1' ? '' : 'disabled'}>
                            ${getWorkflowYesNoOptions(requireValue)}
                        </select>
                        <div class="helper-text mt-1">Jika Ya, petugas harus mengunggah dokumen sebelum memproses tahap.</div>
                    </div>
                </div>
                <div class="step-actions">
                    <button type="button" title="Naikkan tahap" aria-label="Naikkan tahap" onclick="moveWorkflowStep(this, -1)">
                        <i class="fas fa-arrow-up"></i>
                    </button>
                    <button type="button" title="Turunkan tahap" aria-label="Turunkan tahap" onclick="moveWorkflowStep(this, 1)">
                        <i class="fas fa-arrow-down"></i>
                    </button>
                    <button type="button" title="Hapus tahap" aria-label="Hapus tahap" onclick="removeWorkflowStep(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;

        $('#workflow-steps').append(stepHtml);
        refreshWorkflowStepNumbers();
        updateWorkflowPreview();
    }

    function addWorkflowStep()
    {
        appendWorkflowStep('', '');
        $('#workflow-steps .step-item:last .workflow-step-name').trigger('focus');
    }

    function removeWorkflowStep(button)
    {
        if ($('#workflow-steps .step-item').length <= 1)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Alur minimal harus memiliki satu tahapan.'
            });

            return;
        }

        $(button).closest('.step-item').remove();
        refreshWorkflowStepNumbers();
        updateWorkflowPreview();
    }

    function moveWorkflowStep(button, direction)
    {
        var item = $(button).closest('.step-item');

        if (direction < 0)
        {
            var previous = item.prev('.step-item');

            if (previous.length)
            {
                item.insertBefore(previous);
            }
        }
        else
        {
            var next = item.next('.step-item');

            if (next.length)
            {
                item.insertAfter(next);
            }
        }

        refreshWorkflowStepNumbers();
        updateWorkflowPreview();
    }

    function refreshWorkflowStepNumbers()
    {
        $('#workflow-steps .step-item').each(function(index)
        {
            $(this).find('.step-number').text(index + 1);
            $(this).attr('data-step-order', index + 1);
        });
    }

    function getWorkflowStepData()
    {
        var steps = [];

        $('#workflow-steps .step-item').each(function()
        {
            steps.push({
                nama: $(this).find('.workflow-step-name').val(),
                menu_group_id: $(this).find('.workflow-step-group').val(),
                allow_document_upload: $(this).find('.workflow-step-allow-upload').val(),
                require_document_upload: $(this).find('.workflow-step-require-upload').val()
            });
        });

        return steps;
    }

    function workflowChip(icon, text, emptyText)
    {
        return '<span class="wf-chip' + (text ? '' : ' is-empty') + '">' +
            '<i class="fas ' + icon + '"></i> ' +
            escapeWorkflowHtml(text || emptyText) +
            '</span>';
    }

    function updateWorkflowPreview()
    {
        var steps = getWorkflowStepData();
        var html = '';

        steps.forEach(function(step, index)
        {
            var group = workflowGroupOptions.find(function(item)
            {
                return String(item.id) === String(step.menu_group_id);
            });

            var uploadLabel = step.allow_document_upload === '1'
                ? 'Upload tersedia'
                : 'Upload tidak tersedia';
            var requiredLabel = step.allow_document_upload === '1'
                ? (step.require_document_upload === '1' ? 'Wajib upload' : 'Upload opsional')
                : 'Tidak wajib upload';

            html += `
                <div class="preview-step">
                    <div class="preview-index">${index + 1}</div>
                    <div>
                        <div class="preview-title">${escapeWorkflowHtml(step.nama || 'Tahap belum diberi nama')}</div>
                        <div class="preview-role">${escapeWorkflowHtml(group ? group.nama : 'Role Akses belum dipilih')}</div>
                        <div class="preview-role">${uploadLabel} · ${requiredLabel}</div>
                    </div>
                </div>
            `;

            if (index < steps.length - 1)
            {
                html += '<div class="step-connector"></div>';
            }
        });

        if (!html)
        {
            html = '<div class="wf-empty">Belum ada tahapan.</div>';
        }

        $('#workflow-preview').html(html);
        $('#preview-count').text(steps.length + ' tahap');

        var title = $.trim($('#workflow-title').val());
        var division = $('#workflow-division').val() ? $('#workflow-division option:selected').text() : '';
        var service  = $('#workflow-service').val() ? $('#workflow-service option:selected').text() : '';

        $('#preview-context').html(
            workflowChip('fa-heading', title, 'Judul alur belum diisi') +
            workflowChip('fa-sitemap', division, 'Divisi belum dipilih') +
            workflowChip('fa-concierge-bell', service, 'Layanan belum dipilih')
        );
    }

    function validateWorkflowForm()
    {
        var title = $.trim($('#workflow-title').val());
        var divisionId = $('#workflow-division').val();
        var serviceId = $('#workflow-service').val();
        var steps = getWorkflowStepData();

        if (!title)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Judul alur wajib diisi.'
            });

            return null;
        }

        if (!divisionId || !serviceId)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Divisi dan jenis layanan wajib dipilih.'
            });

            return null;
        }

        var invalidStep = steps.some(function(step)
        {
            return !$.trim(step.nama) ||
                !step.menu_group_id ||
                !['0', '1'].includes(step.allow_document_upload) ||
                !['0', '1'].includes(step.require_document_upload) ||
                (step.require_document_upload === '1' && step.allow_document_upload !== '1');
        });

        if (!steps.length || invalidStep)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Lengkapi nama tahapan dan Role Akses penanggung jawab.'
            });

            return null;
        }

        return {
            judul_alur: title,
            division_id: divisionId,
            master_layanan_id: serviceId,
            steps: steps
        };
    }

    function showWorkflowPreview()
    {
        if (!validateWorkflowForm())
        {
            return;
        }

        updateWorkflowPreview();

        Toast.fire({
            icon: 'success',
            title: 'Pratinjau alur berhasil diperbarui.'
        });
    }

    function saveWorkflowConfig()
    {
        var form = validateWorkflowForm();

        if (!form)
        {
            return;
        }

        $.ajax({
            url: "{{ route('system.workflow-config.save') }}",
            type: 'POST',
            dataType: 'json',
            data: {
                _token: "{{ csrf_token() }}",
                id: $('#workflow-config-id').val(),
                judul_alur: form.judul_alur,
                division_id: form.division_id,
                master_layanan_id: form.master_layanan_id,
                steps: form.steps
            },
            success: function(response)
            {
                Toast.fire({
                    icon: 'success',
                    title: response.message
                });

                window.location.href = response.redirect;
            },
            error: function(xhr)
            {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Terjadi kesalahan saat menyimpan data.';

                Toast.fire({
                    icon: 'error',
                    title: message
                });
            }
        });
    }

    function resetWorkflowEditor()
    {
        $('#workflow-config-id').val('');
        $('#workflow-title').val('');
        $('#workflow-division').val('');
        $('#workflow-service').val('');
        renderWorkflowSteps(workflowInitialSteps);
    }
</script>
@endsection