@extends('layouts.main')

@section('header')
    <style>
        .workflow-config-page {
            color: #1e293b;
        }

        .workflow-config-page .page-heading {
            font-size: 1.55rem;
            font-weight: 700;
            color: #1e293b;
        }

        .workflow-config-page .config-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
            overflow: hidden;
        }

        .workflow-config-page .config-card > .card-header {
            background: #ffffff;
            border-bottom: 1px solid #edf2f7;
            padding: 16px 20px;
        }

        .workflow-config-page .config-card > .card-body {
            padding: 20px;
        }

        .workflow-config-page .form-control {
            border: 1px solid #dbe4ee;
            border-radius: 9px;
            height: 42px;
            color: #1e293b;
        }

        .workflow-config-page .form-control:focus {
            border-color: #00834a;
            box-shadow: 0 0 0 3px rgba(0, 131, 74, .10);
        }

        .workflow-config-page .step-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
        }

        .workflow-config-page .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 10px;
            color: #ffffff;
            background: #087443;
            font-weight: 700;
        }

        .workflow-config-page .step-content {
            flex: 1;
            min-width: 0;
        }

        .workflow-config-page .step-actions {
            display: flex;
            gap: 5px;
        }

        .workflow-config-page .step-actions button {
            width: 32px;
            height: 32px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            color: #64748b;
        }

        .workflow-config-page .step-actions button:hover {
            color: #087443;
            border-color: #087443;
        }

        .workflow-config-page .step-connector {
            width: 2px;
            height: 18px;
            margin-left: 32px;
            background: #cbd5e1;
        }

        .workflow-config-page .preview-step {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
        }

        .workflow-config-page .preview-index {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            color: #087443;
            background: #e8f5ee;
            font-size: .8rem;
            font-weight: 700;
        }

        .workflow-config-page .helper-text {
            color: #64748b;
            font-size: .78rem;
        }

        .workflow-config-page .section-label {
            color: #475569;
            font-size: .82rem;
            font-weight: 700;
        }

        .workflow-config-page .btn-primary {
            border: 0;
            border-radius: 9px;
            background: linear-gradient(135deg, #075f36, #079653);
        }

        .workflow-config-page .btn-light {
            border: 1px solid #dbe4ee;
            border-radius: 9px;
        }

        @media (max-width: 767.98px) {
            .workflow-config-page .step-item {
                flex-wrap: wrap;
            }

            .workflow-config-page .step-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .workflow-config-page .config-card > .card-body {
                padding: 14px;
            }
        }
    </style>
@endsection

@section('content')
<div class="content-wrapper workflow-config-page">
    <input type="hidden" id="workflow-config-id" value="{{ $workflowConfig->id ?? '' }}">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-md-7">
                    <h1 class="page-heading mb-1">{{ $title }}</h1>
                    <div class="helper-text">Atur tahapan dan kelompok pengguna yang bertanggung jawab pada setiap proses layanan.</div>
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
                            <h3 class="card-title mb-0">
                                <i class="fas fa-sliders-h text-success mr-2"></i>
                                Identitas Alur
                            </h3>
                        </div>
                        <div class="card-body">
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
                                <div class="helper-text mt-1">Jenis pengajuan mengacu pada data Master Layanan.</div>
                            </div>
                        </div>
                    </div>

                    <div class="card config-card mt-3">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="card-title mb-1">
                                    <i class="fas fa-stream text-success mr-2"></i>
                                    Tahapan Proses
                                </h3>
                                <div class="helper-text">Tambahkan tahapan dan tentukan kelompok penanggung jawab.</div>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addWorkflowStep()">
                                <i class="fas fa-plus mr-1"></i> Tambah Tahap
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="workflow-steps"></div>
                            <div class="helper-text mt-3">
                                <i class="fas fa-info-circle mr-1"></i>
                                Setiap konfigurasi disimpan ke database dan dapat diperbarui kembali melalui halaman Data Alur Pengajuan.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3 mb-4">
                        <a href="{{ route('system.workflow-config.data') }}" class="btn btn-light mr-2">
                            <i class="fas fa-list mr-1"></i> Data Tersimpan
                        </a>
                        <button type="button" class="btn btn-light mr-2" onclick="resetWorkflowEditor()">
                            Reset Tampilan
                        </button>
                        <button type="button" class="btn btn-light mr-2" onclick="showWorkflowPreview()">
                            <i class="fas fa-eye mr-1"></i> Pratinjau
                        </button>
                        <button type="button" class="btn btn-primary" onclick="saveWorkflowConfig()">
                            <i class="fas fa-save mr-1"></i> Simpan Alur
                        </button>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card config-card">
                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-project-diagram text-success mr-2"></i>
                                Pratinjau Alur
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="helper-text mb-3" id="preview-context">
                                Pilih divisi dan jenis layanan untuk melihat konteks alur.
                            </div>
                            <div id="workflow-preview"></div>
                        </div>
                    </div>

                    <div class="card config-card mt-3">
                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-users-cog text-success mr-2"></i>
                                Kelompok Penanggung Jawab
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="helper-text mb-2">Daftar kelompok yang tersedia di menu_group.</div>
                            @foreach($menuGroups as $group)
                                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                    <span>{{ $group->nama }}</span>
                                    <span class="badge badge-light">ID {{ $group->id }}</span>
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

        $('#workflow-division, #workflow-service').on('change', updateWorkflowPreview);
    });

    function escapeWorkflowHtml(value)
    {
        return $('<div>').text(value || '').html();
    }

    function getWorkflowGroupOptions(selectedId)
    {
        var html = '<option value="">Pilih kelompok penanggung jawab</option>';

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
            appendWorkflowStep(step.nama, step.menu_group_id);
        });

        refreshWorkflowStepNumbers();
        updateWorkflowPreview();
    }

    function appendWorkflowStep(name, groupId)
    {
        var stepHtml = `
            <div class="step-item mb-2">
                <div class="step-number">0</div>
                <div class="step-content">
                    <div class="form-group mb-2">
                        <label class="section-label">Nama Tahapan</label>
                        <input type="text" class="form-control workflow-step-name" value="${escapeWorkflowHtml(name || '')}" placeholder="Contoh: Pemeriksaan Dokumen">
                    </div>
                    <div class="form-group mb-0">
                        <label class="section-label">Kelompok Penanggung Jawab (menu_group)</label>
                        <select class="form-control workflow-step-group">
                            ${getWorkflowGroupOptions(groupId)}
                        </select>
                        <div class="helper-text mt-1">Kelompok pengguna yang bertanggung jawab menangani tahap ini.</div>
                    </div>
                </div>
                <div class="step-actions">
                    <button type="button" title="Naikkan tahap" onclick="moveWorkflowStep(this, -1)">
                        <i class="fas fa-arrow-up"></i>
                    </button>
                    <button type="button" title="Turunkan tahap" onclick="moveWorkflowStep(this, 1)">
                        <i class="fas fa-arrow-down"></i>
                    </button>
                    <button type="button" title="Hapus tahap" onclick="removeWorkflowStep(this)">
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
                menu_group_id: $(this).find('.workflow-step-group').val()
            });
        });

        return steps;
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

            html += `
                <div class="preview-step">
                    <div class="preview-index">${index + 1}</div>
                    <div>
                        <div class="font-weight-bold">${escapeWorkflowHtml(step.nama || 'Tahap belum diberi nama')}</div>
                        <div class="helper-text">${escapeWorkflowHtml(group ? group.nama : 'Penanggung jawab belum dipilih')}</div>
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
            html = '<div class="text-muted text-center py-4">Belum ada tahapan.</div>';
        }

        $('#workflow-preview').html(html);

        var division = $('#workflow-division option:selected').text();
        var service = $('#workflow-service option:selected').text();

        $('#preview-context').text(
            ($('#workflow-division').val() ? division : 'Divisi belum dipilih') +
            ' • ' +
            ($('#workflow-service').val() ? service : 'Jenis layanan belum dipilih')
        );
    }

    function showWorkflowPreview()
    {
        var divisionId = $('#workflow-division').val();
        var serviceId = $('#workflow-service').val();
        var steps = getWorkflowStepData();

        if (!divisionId || !serviceId)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Divisi dan jenis layanan wajib dipilih.'
            });

            return;
        }

        var invalidStep = steps.some(function(step)
        {
            return !$.trim(step.nama) || !step.menu_group_id;
        });

        if (!steps.length || invalidStep)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Lengkapi nama tahapan dan kelompok penanggung jawab.'
            });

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
        var divisionId = $('#workflow-division').val();
        var serviceId = $('#workflow-service').val();
        var steps = getWorkflowStepData();

        if (!divisionId || !serviceId)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Divisi dan jenis layanan wajib dipilih.'
            });

            return;
        }

        var invalidStep = steps.some(function(step)
        {
            return !$.trim(step.nama) || !step.menu_group_id;
        });

        if (!steps.length || invalidStep)
        {
            Toast.fire({
                icon: 'warning',
                title: 'Lengkapi nama tahapan dan kelompok penanggung jawab.'
            });

            return;
        }

        $.ajax({
            url: "{{ route('system.workflow-config.save') }}",
            type: 'POST',
            dataType: 'json',
            data: {
                _token: "{{ csrf_token() }}",
                id: $('#workflow-config-id').val(),
                division_id: divisionId,
                master_layanan_id: serviceId,
                steps: steps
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
        $('#workflow-division').val('');
        $('#workflow-service').val('');
        renderWorkflowSteps(workflowInitialSteps);
    }
</script>
@endsection