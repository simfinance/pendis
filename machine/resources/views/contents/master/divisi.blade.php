@extends('layouts.main')

@section('header')
    <link rel="stylesheet" href="{{ env('APP_URL') }}/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{ env('APP_URL') }}/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{ env('APP_URL') }}/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <style>
        .division-page-header
        {
            margin-bottom: 20px;
        }

        .division-page-header h1
        {
            color: #1e293b;
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .division-card
        {
            overflow: hidden;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03) !important;
        }

        .division-card .card-header
        {
            padding: 18px 20px !important;
            border-bottom: 1px solid #edf2f7 !important;
            background: #ffffff !important;
        }

        .division-card .card-body
        {
            padding: 20px !important;
        }

        .division-card .card-title
        {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #1e293b !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
        }

        .division-title-icon
        {
            display: inline-flex;
            width: 34px;
            height: 34px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            color: #ffffff;
            background: linear-gradient(135deg, #00522b 0%, #006a37 55%, #00964e 100%);
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.20);
        }

        .btn-add-division
        {
            padding: 8px 14px !important;
            border: none !important;
            border-radius: 9px !important;
            background: linear-gradient(135deg, #00522b 0%, #006a37 55%, #00964e 100%) !important;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.18) !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
        }

        #data-master-divisi
        {
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        #data-master-divisi thead th
        {
            padding: 13px 14px !important;
            border-top: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background: #f8fafc !important;
            color: #64748b !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.05em !important;
            text-transform: uppercase !important;
        }

        #data-master-divisi tbody td
        {
            padding: 13px 14px !important;
            border-top: 1px solid #f1f5f9 !important;
            color: #334155 !important;
            font-size: 0.86rem !important;
            vertical-align: middle !important;
        }

        #data-master-divisi tbody tr:hover
        {
            background: #f8fafc !important;
        }

        .division-name
        {
            color: #1e293b;
            font-weight: 600;
        }

        .division-loader
        {
            position: absolute;
            z-index: 20;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(2px);
        }

        .division-loader-content
        {
            color: #006a37;
            text-align: center;
        }

        .division-loader-content i
        {
            font-size: 1.6rem;
        }

        .division-loader-content div
        {
            margin-top: 7px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        #modal-master-divisi .modal-dialog
        {
            max-width: 500px;
        }

        #modal-master-divisi .modal-content
        {
            overflow: hidden;
            border: 1px solid #e2e8f0 !important;
            border-radius: 18px !important;
            background: #ffffff !important;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.16) !important;
        }

        #modal-master-divisi .modal-header
        {
            padding: 18px 20px !important;
            border-bottom: 1px solid #eef2f7 !important;
        }

        #modal-master-divisi .modal-body
        {
            padding: 22px 20px !important;
        }

        #modal-master-divisi .modal-footer
        {
            padding: 14px 20px !important;
            border-top: 1px solid #eef2f7 !important;
            background: #fafbfc !important;
        }

        .division-form-label
        {
            margin-bottom: 7px !important;
            color: #475569 !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
        }

        .division-form-control
        {
            width: 100%;
            padding: 9px 12px !important;
            border: 1px solid #dfe6ee !important;
            border-radius: 9px !important;
            outline: none !important;
            background: #f8fafc !important;
            color: #1e293b !important;
            font-size: 0.87rem !important;
        }

        .division-form-control:focus
        {
            border-color: #006a37 !important;
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.10) !important;
        }

        .division-muted
        {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        @media (max-width: 767.98px)
        {
            .division-card .card-header
            {
                padding: 15px !important;
            }

            .division-card .card-body
            {
                padding: 12px !important;
            }

            .btn-add-division span
            {
                display: none;
            }
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6 division-page-header">
                        <h1 class="m-0">{{ $title }}</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="#">Master</a>
                            </li>

                            <li class="breadcrumb-item active">
                                {{ $title }}
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card division-card">
                            <div
                                class="division-loader"
                                id="loader-master-divisi"
                                style="display: none;"
                            >
                                <div class="division-loader-content">
                                    <i class="fas fa-circle-notch fa-spin"></i>
                                    <div>Memuat data...</div>
                                </div>
                            </div>

                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-title mb-0">
                                        <span class="division-title-icon">
                                            <i class="fas fa-sitemap"></i>
                                        </span>
                                        Data Divisi
                                    </h3>

                                    <button
                                        type="button"
                                        class="btn btn-success btn-add-division"
                                        onclick="addDivisi()"
                                    >
                                        <i class="fas fa-plus mr-1"></i>
                                        <span>Tambah Divisi</span>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table
                                        id="data-master-divisi"
                                        class="table table-hover"
                                        width="100%"
                                    >
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 90px;">
                                                    Aksi
                                                </th>

                                                <th class="text-center" style="width: 100px;">
                                                    ID
                                                </th>

                                                <th>
                                                    Nama Divisi
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody></tbody>
                                    </table>
                                </div>

                                <div class="division-muted mt-3">
                                    Data divisi digunakan pada pengaturan pengguna dan konfigurasi alur pengajuan.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        class="modal fade"
        id="modal-master-divisi"
        tabindex="-1"
        role="dialog"
        aria-hidden="true"
    >
        <div
            class="modal-dialog modal-dialog-centered"
            role="document"
        >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <span class="division-title-icon mr-2">
                            <i class="fas fa-sitemap"></i>
                        </span>

                        <span id="modal-master-divisi-title">
                            Tambah Divisi
                        </span>
                    </h5>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="id">

                    <div class="form-group mb-0">
                        <label
                            for="nama_divisi"
                            class="division-form-label"
                        >
                            Nama Divisi
                        </label>

                        <input
                            type="text"
                            id="nama_divisi"
                            class="form-control division-form-control"
                            maxlength="100"
                            placeholder="Masukkan nama divisi"
                            autocomplete="off"
                        >

                        <small class="division-muted">
                            Nama divisi harus unik.
                        </small>
                    </div>
                </div>

                <div class="modal-footer justify-content-end">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="button"
                        class="btn btn-success"
                        id="btn-save-divisi"
                        onclick="submitDivisi()"
                    >
                        <i class="fas fa-save mr-1"></i>
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/jszip/jszip.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="{{ env('APP_URL') }}/backend/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
@endsection

@section('js')
    <script>
        $(function ()
        {
            loadDataDivisi();

            $('#modal-master-divisi').on('shown.bs.modal', function ()
            {
                $('#nama_divisi').trigger('focus');
            });

            $('#modal-master-divisi').on('hidden.bs.modal', function ()
            {
                resetFormDivisi();
            });

            $('#nama_divisi').on('keypress', function (event)
            {
                if (event.which === 13)
                {
                    event.preventDefault();
                    submitDivisi();
                }
            });
        });

        function loadDataDivisi()
        {
            $('#loader-master-divisi').show();

            $.post(
                '{{ route('master-divisi.data') }}',
                {
                    _token: '{{ csrf_token() }}'
                },
                function (response)
                {
                    if ($.fn.DataTable.isDataTable('#data-master-divisi'))
                    {
                        $('#data-master-divisi').DataTable().destroy();
                    }

                    $('#data-master-divisi').DataTable({
                        data: response,
                        paging: true,
                        lengthChange: false,
                        searching: true,
                        ordering: true,
                        order: [[1, 'asc']],
                        info: true,
                        autoWidth: false,
                        responsive: true,
                        language: {
                            search: '',
                            searchPlaceholder: 'Cari divisi...',
                            info: 'Menampilkan _START_–_END_ dari _TOTAL_ divisi',
                            infoEmpty: 'Tidak ada divisi',
                            infoFiltered: '(disaring dari _MAX_ divisi)',
                            emptyTable: 'Belum ada data divisi.',
                            zeroRecords: 'Tidak ada divisi yang cocok dengan pencarian.',
                            paginate: {
                                previous: '‹',
                                next: '›'
                            }
                        },
                        columns: [
                            {
                                data: 'button',
                                className: 'text-center align-middle',
                                orderable: false
                            },
                            {
                                data: 'id',
                                className: 'text-center align-middle'
                            },
                            {
                                data: 'nama_divisi',
                                className: 'align-middle division-name'
                            }
                        ],
                        buttons: [
                            {
                                extend: 'excel',
                                text: '<i class="fas fa-file-excel mr-1"></i> Excel'
                            },
                            {
                                extend: 'pdf',
                                text: '<i class="fas fa-file-pdf mr-1"></i> PDF'
                            },
                            {
                                extend: 'print',
                                text: '<i class="fas fa-print mr-1"></i> Print'
                            }
                        ]
                    })
                    .buttons()
                    .container()
                    .appendTo('#data-master-divisi_wrapper .col-md-6:eq(0)');

                    $('#loader-master-divisi').hide();
                }
            )
            .fail(function (xhr)
            {
                $('#loader-master-divisi').hide();

                Toast.fire({
                    icon: 'error',
                    title: getDivisiErrorMessage(xhr, 'Gagal memuat data divisi.')
                });
            });
        }

        function addDivisi()
        {
            resetFormDivisi();

            $('#modal-master-divisi-title').text('Tambah Divisi');
            $('#modal-master-divisi').modal({
                backdrop: 'static',
                keyboard: false
            });
        }

        function editDivisi(id)
        {
            $('#loader-master-divisi').show();

            $.post(
                '{{ route('master-divisi.detail') }}',
                {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                function (response)
                {
                    $('#loader-master-divisi').hide();

                    $('#id').val(response.id);
                    $('#nama_divisi').val(response.nama_divisi);
                    $('#modal-master-divisi-title').text('Ubah Divisi');

                    $('#modal-master-divisi').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                }
            )
            .fail(function (xhr)
            {
                $('#loader-master-divisi').hide();

                Toast.fire({
                    icon: 'error',
                    title: getDivisiErrorMessage(xhr, 'Gagal mengambil detail divisi.')
                });
            });
        }

        function submitDivisi()
        {
            var id = $('#id').val();
            var nama_divisi = $.trim($('#nama_divisi').val());

            if (!nama_divisi)
            {
                Toast.fire({
                    icon: 'warning',
                    title: 'Nama divisi wajib diisi.'
                });

                $('#nama_divisi').trigger('focus');

                return;
            }

            $('#btn-save-divisi').prop('disabled', true);

            $.post(
                '{{ route('master-divisi.submit') }}',
                {
                    id: id,
                    nama_divisi: nama_divisi,
                    _token: '{{ csrf_token() }}'
                },
                function (response)
                {
                    if (response.status === 'success')
                    {
                        Toast.fire({
                            icon: 'success',
                            title: response.message
                        });

                        $('#modal-master-divisi').modal('hide');
                        loadDataDivisi();
                    }
                    else
                    {
                        Toast.fire({
                            icon: 'error',
                            title: response.message || 'Gagal menyimpan data divisi.'
                        });
                    }
                }
            )
            .fail(function (xhr)
            {
                Toast.fire({
                    icon: 'error',
                    title: getDivisiErrorMessage(xhr, 'Gagal menyimpan data divisi.')
                });
            })
            .always(function ()
            {
                $('#btn-save-divisi').prop('disabled', false);
            });
        }

        function removeDivisi(id)
        {
            swal({
                title: 'Hapus Divisi Ini?',
                text: 'Divisi hanya dapat dihapus jika belum digunakan oleh pengguna, konfigurasi alur, atau pengajuan.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#006a37',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                closeOnConfirm: true
            }, function ()
            {
                $('#loader-master-divisi').show();

                $.post(
                    '{{ route('master-divisi.destroy') }}',
                    {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    function (response)
                    {
                        $('#loader-master-divisi').hide();

                        if (response.status === 'success')
                        {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });

                            loadDataDivisi();
                        }
                        else
                        {
                            Toast.fire({
                                icon: 'error',
                                title: response.message || 'Gagal menghapus divisi.'
                            });
                        }
                    }
                )
                .fail(function (xhr)
                {
                    $('#loader-master-divisi').hide();

                    Toast.fire({
                        icon: 'error',
                        title: getDivisiErrorMessage(xhr, 'Gagal menghapus divisi.')
                    });
                });
            });
        }

        function resetFormDivisi()
        {
            $('#id').val('');
            $('#nama_divisi').val('');
            $('#modal-master-divisi-title').text('Tambah Divisi');
            $('#btn-save-divisi').prop('disabled', false);
        }

        function getDivisiErrorMessage(xhr, fallbackMessage)
        {
            var response = xhr.responseJSON || {};
            var errors = response.errors || {};
            var messages = [];

            Object.keys(errors).forEach(function (field)
            {
                errors[field].forEach(function (message)
                {
                    messages.push(message);
                });
            });

            if (messages.length > 0)
            {
                return messages.join(' ');
            }

            return response.message || fallbackMessage;
        }
    </script>
@endsection
