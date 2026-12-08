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
                        <li class="breadcrumb-item"><a href="#">Master</a></li>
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
                <div class="col-lg-8">
                    <div class="card card-success card-outline">
                        <div class="overlay" id="loader-unit-kerja" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                Data Unit Kerja
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-unit-kerja" class="text-sm table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 5%">Actions</th>
                                            <th class="text-center align-middle" style="width: 35%">Unit Kerja</th>
                                            <th class="text-center align-middle" style="width: 60%">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card card-success card-outline">
                        <div class="overlay" id="loader-form-unit" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                Tambah Unit Kerja
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="nama_unit_kerja" class="col-sm-12 col-form-label">Unit Kerja</label>
                                <div class="col-sm-12">
                                    <input type="text" id="nama_unit_kerja" class="form-control">
                                    <input type="text" id="id" value="none" style="display:none">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="catatan" class="col-sm-12 col-form-label">Catatan</label>
                                <div class="col-sm-12">
                                    <textarea type="text" id="catatan" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-12">
                                    <button onclick="resetForm()" class="btn btn-danger"> Reset </button>
                                    <button onclick="submitUnitKerja()" class="btn btn-success float-right"> Submit </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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
            loadDataUnitKerja()
        })

        function loadDataUnitKerja()
        {
            $('#loader-unit-kerja').show()

            $.post('{{ route('unit-kerja.data') }}', {_token: '{{csrf_token()}}'}, function(e){

                $("#data-unit-kerja").DataTable().destroy();

                $("#data-unit-kerja").DataTable({
                    data: e,
                    paging: true,
                    lengthChange: false,
                    searching: true,
                    ordering: false,
                    info: true,
                    autoWidth: false,
                    responsive: false,
                    columns: [
                            { data: 'button', className:"text-center align-middle"},
                            { data: 'nama_unit_kerja', className:"align-middle"},
                            { data: 'catatan', className:"align-middle"},
                    ],
                    buttons: ["csv", "excel", "pdf", "print"],
                })
                .buttons()
                .container()
                .appendTo("#data-unit-kerja_wrapper .col-md-6:eq(0)");

                $('#loader-unit-kerja').hide()

            });
        }

        function removeUnit(id)
        {
            swal({
                title: "Hapus Unit Kerja Ini?",
                text: "Unit Kerja Tidak Bisa Dipulihkan Setelah Dihapus. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2b982b",
                confirmButtonText: "Ya, Lanjutkan!",
                closeOnConfirm: true
            }, function () {

                $.post('{{ route('unit-kerja.destroy') }}', {id, _token: '{{csrf_token()}}'}, function(e){

                    if(e.status == "success")
                    {
                        Toast.fire({
                            icon: 'success',
                            title: 'Unit Kerja Berhasil Dihapus'
                        })

                        loadDataUnitKerja()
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

        function submitUnitKerja()
        {
            $('#loader-form-unit').show()

            var id              = $('#id').val()
            var catatan         = $('#catatan').val()
            var nama_unit_kerja = $('#nama_unit_kerja').val()

            $.post('{{ route('unit-kerja.submit') }}', {id, catatan, nama_unit_kerja, _token: '{{csrf_token()}}'}, function(e){

                $('#loader-form-unit').hide()

                if(e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: e.message
                    })

                    resetForm()
                    loadDataUnitKerja()
                }
                else
                {
                    Toast.fire({
                        icon: 'error',
                        title: e.message
                    })
                }

            });    

            
        }

        function changeUnitKerja(id)
        {
            $('#loader-form-unit').show()

            $.post('{{ route('unit-kerja.detail') }}', {id, _token: '{{csrf_token()}}'}, function(e){

                $('#loader-form-unit').hide()

                $('#id').val(e.id)
                $('#catatan').val(e.catatan)
                $('#nama_unit_kerja').val(e.nama_unit_kerja)

            });    

            
        }

        function resetForm()
        {
            $('#loader-form-unit').show()

            $('#catatan').val("")
            $('#nama_unit_kerja').val("")

            $('#loader-form-unit').hide()
        }
    </script>
@endsection