@extends('layouts.main')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h1 class="m-0">{{ $title }}</h1>
                </div>

                <div class="col-sm-4 text-right">
                    <a href="{{ route('workflow.steps') }}" class="btn btn-secondary btn-sm">
                        Kembali ke Tugas Workflow
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">Tahap: {{ $submission->nama_tahapan }}</h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Kode Pengajuan</strong>
                            <p>{{ $submission->code }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Jenis Pengajuan</strong>
                            <p>{{ $submission->nama_pengajuan ?: '-' }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Divisi Pemohon</strong>
                            <p>{{ $submission->nama_divisi ?: '-' }}</p>
                        </div>

                        <div class="col-md-8">
                            <strong>Judul</strong>
                            <p>{{ $submission->judul }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Nama Pemohon</strong>
                            <p>{{ $submission->nama_pemohon }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Email Pemohon</strong>
                            <p>{{ $submission->email_pemohon }}</p>
                        </div>

                        <div class="col-md-12">
                            <strong>Deskripsi</strong>
                            <div class="border rounded p-3 mb-3">
                                {!! nl2br(e($submission->ruang_lingkup ?: '-')) !!}
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            @if($submission->dokumen_awal)
                                <a href="{{ route('workflow.document', $submission->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    Lihat Dokumen Pengajuan
                                </a>

                                <a href="{{ route('workflow.document-download', $submission->id) }}" class="btn btn-outline-success btn-sm">
                                    Unduh Dokumen Pengajuan
                                </a>
                            @else
                                <span class="text-muted">Tidak ada dokumen lampiran.</span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <form id="workflow-step-form">
                        @csrf

                        <div class="form-group">
                            <label for="catatan">Catatan Tahapan</label>
                            <textarea name="catatan" id="catatan" class="form-control" rows="4" placeholder="Tambahkan catatan proses (opsional)"></textarea>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success" onclick="submitWorkflowStep('approve')">
                                Setujui dan Teruskan
                            </button>

                            <button type="button" class="btn btn-danger" onclick="submitWorkflowStep('reject')">
                                Tolak Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @include('contents.workflow.history')
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    function submitWorkflowStep(decision)
    {
        var confirmation = decision === 'approve'
            ? 'Setujui tahapan ini dan teruskan pengajuan?'
            : 'Tolak pengajuan ini?';

        if (!confirm(confirmation))
        {
            return;
        }

        $.ajax({
            url: '{{ route('workflow.steps.submit', $submission->id) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                decision: decision,
                catatan: $('#catatan').val()
            },
            success: function (response)
            {
                alert(response.message);
                window.location.href = '{{ route('workflow.steps') }}';
            },
            error: function (xhr)
            {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Gagal memproses tahapan workflow.';

                alert(message);
            }
        });
    }
</script>
@endsection
