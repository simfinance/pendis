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
                                        name="filter_divisi"
                                        id="filter_divisi"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Divisi Pemohon --
                                        </option>

                                        @foreach($divisi as $div)
                                            <option value="{{$div->id}}">
                                                {{$div->nama_divisi}}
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

        function loadDataPengajuan()
        {
            $('#loader-data-pengajuan').show()

            var status          = $('#filter_status').val()
            var jenis_dokumen   = $('#filter_jenis_dokumen').val()
            var divisi_pemohon_id    = $('#filter_divisi').val()

            $.post('{{ route('workflow.data-pengajuan') }}', {status, jenis_dokumen, divisi_pemohon_id, _token: '{{csrf_token()}}'}, function(e){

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
                            { data: 'nama_divisi_pemohon', className:"align-middle"},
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