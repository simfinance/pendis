@extends('layouts.main')

@section('header')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{env('APP_URL')}}/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{env('APP_URL')}}/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{env('APP_URL')}}/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />
@endsection

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{$title}}</h1>
                </div>
                
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Workflow</a></li>
                        <li class="breadcrumb-item active">{{$title }}</li>
                    </ol>
                </div>    
            </div>            
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-success card-outline">
                        <div class="overlay" id="loader-data-pengajuan" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-3">
                                    <select
                                        onchange="loadDataPengajuan()"
                                        name="filter_status"
                                        id="filter_status"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Status Pengajuan --
                                        </option>

                                        @foreach($status as $stat)
                                            <option value="{{$stat->id}}">
                                                {{$stat->nama_status}}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select
                                        onchange="loadDataPengajuan()"
                                        name="filter_jenis_dokumen"
                                        id="filter_jenis_dokumen"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Jenis Pengajuan --
                                        </option>

                                        @foreach($jenis_dokumen as $dokumen)
                                            <option value="{{$dokumen->id}}">
                                                {{$dokumen->nama_dokumen}}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select
                                        onchange="loadDataPengajuan()"
                                        name="filter_unit"
                                        id="filter_unit"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Unit Pemohon --
                                        </option>

                                        @foreach($unit as $div)
                                            <option value="{{$div->id}}">
                                                {{$div->nama_unit_kerja}}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-success float-right" onclick="openModalFormPengajuan()"> <i class="fas fa-plus-circle"></i> &nbsp; Buat Pengajuan</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-pengajuan" class="text-xs table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 15%">Kode</th>
                                            <th class="text-center align-middle" style="width: 30%">Judul Pengajuan</th>
                                            <th class="text-center align-middle" style="width: 5%">Jenis</th>
                                            <th class="text-center align-middle" style="width: 20%">Pemohon</th>
                                            <th class="text-center align-middle" style="width: 10%">Status</th>
                                            <th class="text-center align-middle" style="width: 15%">Diperbarui</th>
                                            <th class="text-center align-middle" style="width: 5%">#</th>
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

@if((int) Auth::user()->role_id === 1)
<div class="modal fade" id="modal-assign-division">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tetapkan Divisi Tujuan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="assign-submission-id">

                <div class="form-group">
                    <label for="assign-id-divisi">Divisi Tujuan</label>
                    <select id="assign-id-divisi" class="form-control" required>
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}">{{ $division->nama_divisi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="saveAssignedDivision()">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endif

@include('contents.workflow.form-pengajuan')
@endsection

@section('footer')
    <!-- DataTables  & Plugins -->
    <script src="{{env('APP_URL')}}/backend/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/jszip/jszip.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="{{env('APP_URL')}}/backend/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
@endsection

@section('js')
    <script>
        $(function() {
            loadDataPengajuan()
        })

        function openAssignDivision(submissionId)
        {
            $('#assign-submission-id').val(submissionId)
            $('#assign-id-divisi').val('')
            $('#modal-assign-division').modal('show')
        }

        function saveAssignedDivision()
        {
            var submission_id = $('#assign-submission-id').val()
            var id_divisi_tujuan = $('#assign-id-divisi').val()

            $.post('{{ route('workflow.assign-division') }}', {
                submission_id,
                id_divisi_tujuan,
                _token: '{{csrf_token()}}'
            }, function(e) {
                if (e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: e.message
                    })

                    $('#modal-assign-division').modal('hide')
                    loadDataPengajuan()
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
                    title: xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Gagal menetapkan divisi tujuan.'
                })
            })
        }

        function loadDataPengajuan()
        {
            $('#loader-data-pengajuan').show()

            var status          = $('#filter_status').val()
            var jenis_dokumen   = $('#filter_jenis_dokumen').val()
            var unit_pemohon    = $('#filter_unit').val()

            $.post('{{ route('workflow.data-pengajuan') }}', {status, jenis_dokumen, unit_pemohon, _token: '{{csrf_token()}}'}, function(e){

                $("#data-pengajuan").DataTable().destroy();

                $("#data-pengajuan").DataTable({
                    data: e,
                    paging: false,
                    lengthChange: false,
                    searching: true,
                    ordering: false,
                    info: false,
                    autoWidth: false,
                    responsive: false,
                    columns: [
                            { data: 'code', className:"text-center align-middle"},
                            { data: 'judul', className:"align-middle"},
                            { data: 'nama_dokumen', className:"align-middle text-center"},
                            { data: 'nama_unit_kerja', className:"align-middle"},
                            { data: 'status_style', className:"align-middle text-center"},
                            { data: 'last_updated', className:"align-middle text-center"},
                            { data: 'btn', className:"align-middle text-center"},
                    ],
                    buttons: ["csv", "excel", "pdf", "print"],
                })
                .buttons()
                .container()
                .appendTo("#data-pengajuan_wrapper .col-md-6:eq(0)");

                $('#loader-data-pengajuan').hide()

            });
        }
    </script>
@endsection