@extends('layouts.main')

@section('header')
<style>
    .sop-step-card
    {
        border-left: 4px solid #dee2e6;
    }

    .sop-step-card.is-active
    {
        border-left-color: #28a745;
        background-color: #f4fbf6;
    }

    .sop-step-card.is-complete
    {
        border-left-color: #17a2b8;
    }

    .sop-meta-label
    {
        display: block;
        color: #6c757d;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .sop-meta-value
    {
        font-weight: 600;
    }

    .sop-decision-option
    {
        margin-right: 8px;
        margin-bottom: 8px;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h1 class="m-0">{{ $title }}</h1>
                    <small class="text-muted">
                        Pengajuan {{ $submission->code }} — {{ $submission->judul }}
                    </small>
                </div>

                <div class="col-sm-4">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('workflow.pengajuan') }}">Pengajuan</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('workflow.detail-pengajuan', ['id' => $submission->id]) }}">Detail Pengajuan</a>
                        </li>
                        <li class="breadcrumb-item active">Proses SOP OKH</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-project-diagram mr-2"></i>
                                Pemilihan SOP
                            </h3>
                        </div>

                        <div class="card-body">
                            <div id="sop-alert" class="alert d-none" role="alert"></div>

                            <div id="sop-start-panel">
                                <div class="form-group">
                                    <label for="sop-code">Pilih SOP sesuai dokumen dan jenis layanan</label>
                                    <select id="sop-code" class="form-control">
                                        <option value="">Memuat daftar SOP...</option>
                                    </select>
                                    <small class="form-text text-muted">
                                        Pilih hanya SOP yang sesuai dengan pengajuan ini. Pemilihan belum diotomatisasi karena pemetaan Jenis Pengajuan ke SOP belum ditetapkan.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="sop-start-notes">Catatan awal (opsional)</label>
                                    <textarea id="sop-start-notes" class="form-control" rows="2" maxlength="5000"></textarea>
                                </div>

                                <button type="button" id="sop-start-button" class="btn btn-success">
                                    <i class="fas fa-play mr-1"></i>
                                    Mulai SOP
                                </button>
                            </div>

                            <div id="sop-current-panel" class="d-none">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h4 id="sop-title" class="mb-1"></h4>
                                        <div id="sop-document-number" class="text-muted"></div>
                                        <div id="sop-unit" class="text-muted"></div>
                                    </div>

                                    <div class="col-md-4 text-md-right mt-2 mt-md-0">
                                        <span id="sop-progress-badge" class="badge badge-info p-2"></span>
                                    </div>
                                </div>

                                <hr>

                                <div id="sop-completed-panel" class="alert alert-success d-none">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Seluruh tahapan SOP telah selesai.
                                </div>

                                <div id="sop-active-step"></div>

                                <div id="sop-action-panel" class="mt-3">
                                    <div id="sop-decision-panel" class="form-group d-none">
                                        <label>Keputusan tahap</label>
                                        <div id="sop-decision-options"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="sop-step-notes">Catatan pelaksanaan (opsional)</label>
                                        <textarea id="sop-step-notes" class="form-control" rows="3" maxlength="5000"></textarea>
                                    </div>

                                    <button type="button" id="sop-submit-step" class="btn btn-primary">
                                        <i class="fas fa-check mr-1"></i>
                                        Simpan Tahap
                                    </button>
                                </div>

                                <hr>

                                <h5>Urutan Tahapan SOP</h5>
                                <div id="sop-step-list" class="mt-3"></div>

                                <hr>

                                <h5>Riwayat Pelaksanaan</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th style="width: 8%">Tahap</th>
                                                <th style="width: 18%">Aksi</th>
                                                <th style="width: 18%">Keputusan</th>
                                                <th>Catatan</th>
                                                <th style="width: 20%">Waktu</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sop-history-list">
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Belum ada riwayat.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <a href="{{ route('workflow.detail-pengajuan', ['id' => $submission->id]) }}" class="btn btn-default">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Kembali ke Detail Pengajuan
                            </a>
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
    var sopSubmissionId = {{ (int) $submission->id }};
    var sopList = [];
    var sopState = null;
    var sopSelectedDecision = null;

    $(document).ready(function()
    {
        loadSopOptions();
        loadSopState();
    });

    function showSopAlert(type, message)
    {
        $('#sop-alert')
            .removeClass('d-none alert-success alert-danger alert-warning alert-info')
            .addClass('alert-' + type)
            .text(message);
    }

    function hideSopAlert()
    {
        $('#sop-alert')
            .addClass('d-none')
            .text('');
    }

    function loadSopOptions()
    {
        $.get('{{ route('workflow.sop.index') }}', function(response)
        {
            sopList = response.data || [];

            var options = '<option value="">-- Pilih SOP --</option>';

            $.each(sopList, function(index, sop)
            {
                options += '<option value="' + escapeSopHtml(sop.code) + '">' +
                    escapeSopHtml(sop.unit + ' — ' + sop.title) +
                    '</option>';
            });

            $('#sop-code').html(options);
        }).fail(function()
        {
            showSopAlert('danger', 'Daftar SOP gagal dimuat. Periksa koneksi dan hak akses.');
        });
    }

    function loadSopState()
    {
        $.get('{{ route('workflow.sop.detail', ['id' => $submission->id]) }}', function(response)
        {
            sopState = response.data;

            if (sopState.sop_code)
            {
                renderSopState();
            }
            else
            {
                $('#sop-start-panel').removeClass('d-none');
                $('#sop-current-panel').addClass('d-none');
            }
        }).fail(function()
        {
            showSopAlert('danger', 'Status SOP gagal dimuat. Pastikan migration sudah diterapkan pada database uji.');
        });
    }

    function startSop()
    {
        hideSopAlert();

        var sopCode = $('#sop-code').val();

        if (!sopCode)
        {
            showSopAlert('warning', 'Pilih salah satu SOP terlebih dahulu.');
            return;
        }

        $('#sop-start-button').prop('disabled', true);

        $.ajax({
            url: '{{ route('workflow.sop.start', ['id' => $submission->id]) }}',
            method: 'POST',
            data: {
                sop_code: sopCode,
                notes: $('#sop-start-notes').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(response)
            {
                showSopAlert('success', response.message);
                $('#sop-start-notes').val('');
                loadSopState();
            },
            error: function(xhr)
            {
                showSopAlert('danger', getSopErrorMessage(xhr));
            },
            complete: function()
            {
                $('#sop-start-button').prop('disabled', false);
            }
        });
    }

    function submitSopStep()
    {
        hideSopAlert();

        if (sopState && sopState.current_step && sopState.current_step.decision)
        {
            if (!sopSelectedDecision)
            {
                showSopAlert('warning', 'Pilih keputusan sesuai pilihan pada dokumen SOP.');
                return;
            }
        }

        $('#sop-submit-step').prop('disabled', true);

        $.ajax({
            url: '{{ route('workflow.sop.step', ['id' => $submission->id]) }}',
            method: 'POST',
            data: {
                decision: sopSelectedDecision,
                notes: $('#sop-step-notes').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(response)
            {
                showSopAlert('success', response.message);
                $('#sop-step-notes').val('');
                sopSelectedDecision = null;
                loadSopState();
            },
            error: function(xhr)
            {
                showSopAlert('danger', getSopErrorMessage(xhr));
            },
            complete: function()
            {
                $('#sop-submit-step').prop('disabled', false);
            }
        });
    }

    function renderSopState()
    {
        var sop = sopState.sop;

        $('#sop-start-panel').addClass('d-none');
        $('#sop-current-panel').removeClass('d-none');

        $('#sop-title').text(sop.title);
        $('#sop-document-number').text('Nomor: ' + sop.number + ' | Tanggal: ' + sop.created_at);
        $('#sop-unit').text(sop.unit);
        $('#sop-progress-badge').text(
            sopState.is_completed
                ? 'Selesai'
                : 'Tahap ' + sopState.current_step.number + ' dari ' + sop.steps.length
        );

        renderSopSteps(sop);
        renderSopHistory(sopState.histories || []);

        if (sopState.is_completed)
        {
            $('#sop-completed-panel').removeClass('d-none');
            $('#sop-active-step').empty();
            $('#sop-action-panel').addClass('d-none');
            return;
        }

        $('#sop-completed-panel').addClass('d-none');
        $('#sop-action-panel').removeClass('d-none');

        renderSopActiveStep(sopState.current_step);
    }

    function renderSopActiveStep(step)
    {
        if (!step)
        {
            $('#sop-active-step').html(
                '<div class="alert alert-warning">Tahap aktif tidak ditemukan pada definisi SOP.</div>'
            );
            $('#sop-action-panel').addClass('d-none');
            return;
        }

        var html = '<div class="card card-success sop-step-card is-active">' +
            '<div class="card-body">' +
            '<div class="d-flex justify-content-between flex-wrap">' +
            '<h5>Tahap ' + step.number + ' — ' + escapeSopHtml(step.activity) + '</h5>' +
            '<span class="badge badge-success">Tahap Aktif</span>' +
            '</div>' +
            '<div class="row mt-3">' +
            '<div class="col-md-3"><span class="sop-meta-label">Aktor</span><span class="sop-meta-value">' + escapeSopHtml(step.actor) + '</span></div>' +
            '<div class="col-md-3"><span class="sop-meta-label">Durasi</span><span class="sop-meta-value">' + escapeSopHtml(step.duration) + '</span></div>' +
            '<div class="col-md-3"><span class="sop-meta-label">Kelengkapan</span><span class="sop-meta-value">' + escapeSopHtml(step.completeness) + '</span></div>' +
            '<div class="col-md-3"><span class="sop-meta-label">Output</span><span class="sop-meta-value">' + escapeSopHtml(step.output) + '</span></div>' +
            '</div>' +
            '</div>' +
            '</div>';

        $('#sop-active-step').html(html);

        var decisionHtml = '';
        sopSelectedDecision = null;

        if (step.decision)
        {
            $.each(step.decision, function(key, branch)
            {
                decisionHtml += '<button type="button" class="btn btn-outline-primary sop-decision-option" ' +
                    'data-decision="' + escapeSopHtml(key) + '">' +
                    escapeSopHtml(branch.label) +
                    '</button>';
            });

            $('#sop-decision-options').html(decisionHtml);
            $('#sop-decision-panel').removeClass('d-none');
        }
        else
        {
            $('#sop-decision-options').empty();
            $('#sop-decision-panel').addClass('d-none');
        }
    }

    function renderSopSteps(sop)
    {
        var html = '';

        $.each(sop.steps, function(index, step)
        {
            var isActive = sopState.current_step &&
                parseInt(sopState.current_step.number, 10) === parseInt(step.number, 10);

            var isCompleted = !sopState.is_completed &&
                sopState.histories.some(function(history)
                {
                    return parseInt(history.step_number, 10) === parseInt(step.number, 10);
                });

            var cardClass = isActive
                ? 'is-active'
                : (isCompleted ? 'is-complete' : '');

            var badge = isActive
                ? '<span class="badge badge-success">Aktif</span>'
                : (isCompleted ? '<span class="badge badge-info">Pernah diproses</span>' : '<span class="badge badge-light">Menunggu</span>');

            html += '<div class="card sop-step-card ' + cardClass + '">' +
                '<div class="card-body py-3">' +
                '<div class="d-flex justify-content-between flex-wrap">' +
                '<strong>' + step.number + '. ' + escapeSopHtml(step.activity) + '</strong>' +
                badge +
                '</div>' +
                '<div class="small text-muted mt-2">' +
                'Aktor: ' + escapeSopHtml(step.actor) +
                ' | Durasi: ' + escapeSopHtml(step.duration) +
                '</div>' +
                '</div>' +
                '</div>';
        });

        $('#sop-step-list').html(html);
    }

    function renderSopHistory(histories)
    {
        var html = '';

        if (!histories.length)
        {
            html = '<tr><td colspan="5" class="text-center text-muted">Belum ada riwayat.</td></tr>';
        }
        else
        {
            $.each(histories, function(index, history)
            {
                html += '<tr>' +
                    '<td class="text-center">' + history.step_number + '</td>' +
                    '<td>' + escapeSopHtml(history.action || '-') + '</td>' +
                    '<td>' + escapeSopHtml(history.decision || '-') + '</td>' +
                    '<td>' + escapeSopHtml(history.notes || '-') + '</td>' +
                    '<td>' + escapeSopHtml(history.created_at || '-') + '</td>' +
                    '</tr>';
            });
        }

        $('#sop-history-list').html(html);
    }

    function getSopErrorMessage(xhr)
    {
        if (xhr.responseJSON)
        {
            if (xhr.responseJSON.message)
            {
                return xhr.responseJSON.message;
            }

            if (xhr.responseJSON.errors)
            {
                var firstError = Object.values(xhr.responseJSON.errors)[0];

                if (firstError && firstError.length)
                {
                    return firstError[0];
                }
            }
        }

        return 'Permintaan gagal diproses. Periksa kembali data dan koneksi aplikasi.';
    }

    function escapeSopHtml(value)
    {
        return $('<div>').text(value === null || value === undefined ? '' : value).html();
    }

    $(document).on('click', '#sop-start-button', startSop);

    $(document).on('click', '#sop-submit-step', submitSopStep);

    $(document).on('click', '.sop-decision-option', function()
    {
        sopSelectedDecision = $(this).data('decision');

        $('.sop-decision-option')
            .removeClass('btn-primary')
            .addClass('btn-outline-primary');

        $(this)
            .removeClass('btn-outline-primary')
            .addClass('btn-primary');
    });
</script>
@endsection
