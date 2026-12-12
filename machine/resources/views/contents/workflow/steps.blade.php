@extends('layouts.main')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $title }}</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">Daftar tugas sesuai role dan divisi akun</h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="workflow-steps-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Judul Pengajuan</th>
                                    <th>Pemohon</th>
                                    <th>Divisi</th>
                                    <th>Tahapan</th>
                                    <th>Diperbarui</th>
                                    <th>Aksi</th>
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
@endsection

@section('js')
<script>
    $(function ()
    {
        loadWorkflowSteps();
    });

    function loadWorkflowSteps()
    {
        $.post('{{ route('workflow.steps.data') }}', {
            _token: '{{ csrf_token() }}'
        }, function (rows)
        {
            var table = $('#workflow-steps-table');

            if ($.fn.DataTable.isDataTable(table))
            {
                table.DataTable().destroy();
            }

            table.find('tbody').empty();

            $.each(rows, function (index, row)
            {
                table.find('tbody').append(
                    '<tr>' +
                        '<td>' + $('<div>').text(row.code).html() + '</td>' +
                        '<td>' + $('<div>').text(row.judul).html() + '</td>' +
                        '<td>' + $('<div>').text(row.nama_pemohon).html() + '</td>' +
                        '<td>' + $('<div>').text(row.nama_divisi || '-').html() + '</td>' +
                        '<td>' + $('<div>').text(row.nama_tahapan).html() + '</td>' +
                        '<td>' + $('<div>').text(row.updated_label).html() + '</td>' +
                        '<td>' + row.button + '</td>' +
                    '</tr>'
                );
            });

            table.DataTable({
                paging: true,
                searching: true,
                ordering: false,
                autoWidth: false,
                responsive: true
            });
        });
    }
</script>
@endsection
