@extends('layouts.main')

@section('header')
    <link rel="stylesheet" href="{{ env('APP_URL') }}/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{ env('APP_URL') }}/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />

    <style>
        .submission-type-page-header
        {
            margin-bottom: 20px;
        }

        .submission-type-page-header h1
        {
            color: #1e293b;
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .submission-type-card
        {
            overflow: hidden;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03) !important;
        }

        .submission-type-card .card-header
        {
            padding: 18px 20px !important;
            border-bottom: 1px solid #edf2f7 !important;
            background: #ffffff !important;
        }

        .submission-type-card .card-body
        {
            padding: 20px !important;
        }

        .submission-type-title-icon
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

        .btn-add-submission-type
        {
            padding: 8px 14px !important;
            border: none !important;
            border-radius: 9px !important;
            background: linear-gradient(135deg, #00522b 0%, #006a37 55%, #00964e 100%) !important;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.18) !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
        }

        #data-master-tipe-pengajuan
        {
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        #data-master-tipe-pengajuan thead th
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

        #data-master-tipe-pengajuan tbody td
        {
            padding: 13px 14px !important;
            border-top: 1px solid #f1f5f9 !important;
            color: #334155 !important;
            font-size: 0.86rem !important;
            vertical-align: middle !important;
        }

        #data-master-tipe-pengajuan tbody tr:hover
        {
            background: #f8fafc !important;
        }

        .submission-type-name
        {
            color: #1e293b;
            font-weight: 600;
        }

        .submission-type-count
        {
            display: inline-flex;
            min-width: 32px;
            justify-content: center;
            padding: 4px 9px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 700;
        }

        .submission-type-loader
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

        .submission-type-loader-content
        {
            color: #006a37;
            text-align: center;
        }

        .submission-type-loader-content i
        {
            font-size: 1.6rem;
        }

        .submission-type-loader-content div
        {
            margin-top: 7px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        #modal-master-tipe-pengajuan .modal-dialog
        {
            max-width: 560px;
        }

        #modal-master-tipe-pengajuan .modal-content
        {
            overflow: hidden;
            border: 1px solid #e2e8f0 !important;
            border-radius: 18px !important;
            background: #ffffff !important;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.16) !important;
        }

        #modal-master-tipe-pengajuan .modal-header
        {
            padding: 18px 20px !important;
            border-bottom: 1px solid #eef2f7 !important;
        }

        #modal-master-tipe-pengajuan .modal-body
        {
            padding: 22px 20px !important;
        }

        #modal-master-tipe-pengajuan .modal-footer
        {
            padding: 14px 20px !important;
            border-top: 1px solid #eef2f7 !important;
            background: #fafbfc !important;
        }

        .submission-type-form-label
        {
            margin-bottom: 7px !important;
            color: #475569 !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
        }

        .submission-type-form-control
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

        .submission-type-form-control:focus
        {
            border-color: #006a37 !important;
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.10) !important;
        }

        .submission-type-muted
        {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        @media (max-width: 767.98px)
        {
            .submission-type-card .card-header
            {
                padding: 15px !important;
            }

            .submission-type-card .card-body
            {
                padding: 12px !important;
            }

            .btn-add-submission-type span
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
                    <div class="col-sm-6 submission-type-page-header">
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
                        <div class="card submission-type-card">
                            <div
                                class="submission-type-loader"
                                id="loader-master-tipe-pengajuan"
                                style="display: none;"
                            >
                                <div class="submission-type-loader-content">
                                    <i class="fas fa-circle-notch fa-spin"></i>
                                    <div>Memuat data...</div>
                                </div>
                            </div>

                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-title mb-0">
                                        <span class="submission-type-title-icon">
                                            <i class="fas fa-file-signature"></i>
                                        </span>
                                        Data Tipe Pengajuan
                                    </h3>

                                    <button
                                        type="button"
                                        class="btn btn-success btn-add-submission-type"
                                        onclick="addTipePengajuan()"
                                    >
                                        <i class="fas fa-plus mr-1"></i>
                                        <span>Tambah Tipe Pengajuan</span>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table
                                        id="data-master-tipe-pengajuan"
                                        class="table table-hover"
                                        width="100%"
                                    >
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 80px;">Aksi</th>
                                                <th class="text-center" style="width: 70px;">ID</th>
                                                <th>Nama Tipe Pengajuan</th>
                                                <th>Catatan</th>
                                                <th class="text-center" style="width: 120px;">Jumlah Pengajuan</th>
                                            </tr>
                                        </thead>

                                        <tbody></tbody>
                                    </table>
                                </div>

                                <div class="submission-type-muted mt-3">
                                    Data yang dihapus disembunyikan dari formulir baru, sedangkan riwayat pengajuan tetap tersimpan.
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
        id="modal-master-tipe-pengajuan"
        tabindex="-1"
        role="dialog"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <span class="submission-type-title-icon mr-2">
                            <i class="fas fa-file-signature"></i>
                        </span>

                        <span id="modal-master-tipe-pengajuan-title">Tambah Tipe Pengajuan</span>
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
                    <input type="hidden" id="tipe-pengajuan-id">

                    <div class="form-group">
                        <label for="nama_pengajuan" class="submission-type-form-label">
                            Nama Tipe Pengajuan
                        </label>

                        <input
                            type="text"
                            id="nama_pengajuan"
                            class="form-control submission-type-form-control"
                            maxlength="255"
                            placeholder="Masukkan nama tipe pengajuan"
                            autocomplete="off"
                        >

                        <small class="submission-type-muted">
                            Nama tipe pengajuan harus unik.
                        </small>
                    </div>

                    <div class="form-group mb-0">
                        <label for="catatan" class="submission-type-form-label">
                            Catatan
                        </label>

                        <textarea
                            id="catatan"
                            class="form-control submission-type-form-control"
                            rows="4"
                            placeholder="Tambahkan catatan jika diperlukan"
                        ></textarea>

                        <small class="submission-type-muted">
                            Catatan bersifat opsional.
                        </small>
                    </div>
                </div>

                <div class="modal-footer justify-content-end">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Batal
                    </button>

                    <button
                        type="button"
                        class="btn btn-success"
                        id="btn-save-tipe-pengajuan"
                        onclick="submitTipePengajuan()"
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

    <script>
        $(document).ready(function ()
        {
            loadDataTipePengajuan();
        });

        function loadDataTipePengajuan()
        {
            $('#loader-master-tipe-pengajuan').show();

            $.post(
                '{{ route('master-tipe-pengajuan.data') }}',
                {
                    _token: '{{ csrf_token() }}'
                },
                function (data)
                {
                    if ($.fn.DataTable.isDataTable('#data-master-tipe-pengajuan'))
                    {
                        $('#data-master-tipe-pengajuan').DataTable().destroy();
                    }

                    $('#data-master-tipe-pengajuan').DataTable({
                        data: data,
                        responsive: true,
                        autoWidth: false,
                        ordering: true,
                        pageLength: 10,
                        lengthChange: true,
                        language: {
                            url: '{{ env('APP_URL') }}/backend/plugins/datatables/Indonesian.json'
                        },
                        columns: [
                            {
                                data: 'button',
                                orderable: false,
                                searchable: false,
                                className: 'text-center align-middle'
                            },
                            {
                                data: 'id',
                                className: 'text-center align-middle'
                            },
                            {
                                data: 'nama_pengajuan',
                                className: 'align-middle submission-type-name'
                            },
                            {
                                data: 'catatan',
                                className: 'align-middle',
                                render: function (data)
                                {
                                    return data
                                        ? $('<div>').text(data).html()
                                        : '<span class="text-muted">-</span>';
                                }
                            },
                            {
                                data: 'submission_count',
                                className: 'text-center align-middle',
                                render: function (data)
                                {
                                    return '<span class="submission-type-count">' + data + '</span>';
                                }
                            }
                        ]
                    });

                    $('#loader-master-tipe-pengajuan').hide();
                }
            )
            .fail(function (xhr)
            {
                $('#loader-master-tipe-pengajuan').hide();

                Toast.fire({
                    icon: 'error',
                    title: getTipePengajuanErrorMessage(xhr, 'Gagal memuat data tipe pengajuan.')
                });
            });
        }

        function addTipePengajuan()
        {
            resetFormTipePengajuan();

            $('#modal-master-tipe-pengajuan').modal({
                backdrop: 'static',
                keyboard: false
            });
        }

        function editTipePengajuan(id)
        {
            $('#loader-master-tipe-pengajuan').show();

            $.post(
                '{{ route('master-tipe-pengajuan.detail') }}',
                {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                function (response)
                {
                    $('#loader-master-tipe-pengajuan').hide();

                    $('#tipe-pengajuan-id').val(response.id);
                    $('#nama_pengajuan').val(response.nama_pengajuan);
                    $('#catatan').val(response.catatan || '');
                    $('#modal-master-tipe-pengajuan-title').text('Ubah Tipe Pengajuan');

                    $('#modal-master-tipe-pengajuan').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                }
            )
            .fail(function (xhr)
            {
                $('#loader-master-tipe-pengajuan').hide();

                Toast.fire({
                    icon: 'error',
                    title: getTipePengajuanErrorMessage(xhr, 'Gagal mengambil detail tipe pengajuan.')
                });
            });
        }

        function submitTipePengajuan()
        {
            var id = $('#tipe-pengajuan-id').val();
            var nama_pengajuan = $.trim($('#nama_pengajuan').val());
            var catatan = $.trim($('#catatan').val());

            if (!nama_pengajuan)
            {
                Toast.fire({
                    icon: 'warning',
                    title: 'Nama tipe pengajuan wajib diisi.'
                });

                $('#nama_pengajuan').trigger('focus');

                return;
            }

            $('#btn-save-tipe-pengajuan').prop('disabled', true);

            $.post(
                '{{ route('master-tipe-pengajuan.submit') }}',
                {
                    id: id,
                    nama_pengajuan: nama_pengajuan,
                    catatan: catatan,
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

                        $('#modal-master-tipe-pengajuan').modal('hide');
                        loadDataTipePengajuan();
                    }
                    else
                    {
                        Toast.fire({
                            icon: 'error',
                            title: response.message || 'Gagal menyimpan tipe pengajuan.'
                        });
                    }
                }
            )
            .fail(function (xhr)
            {
                Toast.fire({
                    icon: 'error',
                    title: getTipePengajuanErrorMessage(xhr, 'Gagal menyimpan tipe pengajuan.')
                });
            })
            .always(function ()
            {
                $('#btn-save-tipe-pengajuan').prop('disabled', false);
            });
        }

        function removeTipePengajuan(id)
        {
            swal({
                title: 'Hapus Tipe Pengajuan Ini?',
                text: 'Data akan disembunyikan dari pilihan pengajuan. Riwayat pengajuan yang sudah menggunakan tipe ini tetap tersimpan.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#006a37',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                closeOnConfirm: true
            }, function ()
            {
                $('#loader-master-tipe-pengajuan').show();

                $.post(
                    '{{ route('master-tipe-pengajuan.destroy') }}',
                    {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    function (response)
                    {
                        $('#loader-master-tipe-pengajuan').hide();

                        if (response.status === 'success')
                        {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });

                            loadDataTipePengajuan();
                        }
                        else
                        {
                            Toast.fire({
                                icon: 'error',
                                title: response.message || 'Gagal menghapus tipe pengajuan.'
                            });
                        }
                    }
                )
                .fail(function (xhr)
                {
                    $('#loader-master-tipe-pengajuan').hide();

                    Toast.fire({
                        icon: 'error',
                        title: getTipePengajuanErrorMessage(xhr, 'Gagal menghapus tipe pengajuan.')
                    });
                });
            });
        }

        function resetFormTipePengajuan()
        {
            $('#tipe-pengajuan-id').val('');
            $('#nama_pengajuan').val('');
            $('#catatan').val('');
            $('#modal-master-tipe-pengajuan-title').text('Tambah Tipe Pengajuan');
            $('#btn-save-tipe-pengajuan').prop('disabled', false);
        }

        function getTipePengajuanErrorMessage(xhr, fallbackMessage)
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