@extends('layouts.main')

@section('header')
    <link rel="stylesheet" href="{{ env('APP_URL') }}/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="{{ env('APP_URL') }}/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />

    <style>
        .role-page-header
        {
            margin-bottom: 20px;
        }

        .role-page-header h1
        {
            color: #1e293b;
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .role-card
        {
            overflow: hidden;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            background: #ffffff !important;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.03) !important;
        }

        .role-card .card-header
        {
            padding: 18px 20px !important;
            border-bottom: 1px solid #edf2f7 !important;
            background: #ffffff !important;
        }

        .role-card .card-body
        {
            padding: 20px !important;
        }

        .role-card .card-title
        {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #1e293b !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
        }

        .role-title-icon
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

        .btn-add-role
        {
            padding: 8px 14px !important;
            border: none !important;
            border-radius: 9px !important;
            background: linear-gradient(135deg, #00522b 0%, #006a37 55%, #00964e 100%) !important;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.18) !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
        }

        #data-master-role
        {
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        #data-master-role thead th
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

        #data-master-role tbody td
        {
            padding: 13px 14px !important;
            border-top: 1px solid #f1f5f9 !important;
            color: #334155 !important;
            font-size: 0.86rem !important;
            vertical-align: middle !important;
        }

        #data-master-role tbody tr:hover
        {
            background: #f8fafc !important;
        }

        .role-name
        {
            color: #1e293b;
            font-weight: 600;
        }

        .role-system-badge
        {
            display: inline-block;
            margin-left: 7px;
            padding: 3px 8px;
            border-radius: 20px;
            background: #ecfdf5;
            color: #047857;
            font-size: 0.68rem;
            font-weight: 700;
        }

        .role-count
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

        .role-loader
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

        .role-loader-content
        {
            color: #006a37;
            text-align: center;
        }

        .role-loader-content i
        {
            font-size: 1.6rem;
        }

        .role-loader-content div
        {
            margin-top: 7px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .role-modal .modal-content
        {
            overflow: hidden;
            border: 1px solid #e2e8f0 !important;
            border-radius: 18px !important;
            background: #ffffff !important;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.16) !important;
        }

        .role-modal .modal-header
        {
            padding: 18px 20px !important;
            border-bottom: 1px solid #eef2f7 !important;
        }

        .role-modal .modal-body
        {
            padding: 22px 20px !important;
        }

        .role-modal .modal-footer
        {
            padding: 14px 20px !important;
            border-top: 1px solid #eef2f7 !important;
            background: #fafbfc !important;
        }

        .role-form-label
        {
            margin-bottom: 7px !important;
            color: #475569 !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
        }

        .role-form-control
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

        .role-form-control:focus
        {
            border-color: #006a37 !important;
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.10) !important;
        }

        .role-muted
        {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        .role-access-toolbar
        {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .role-access-list
        {
            max-height: 430px;
            overflow-y: auto;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fbfdff;
        }

        .role-menu-row
        {
            display: flex;
            align-items: center;
            min-height: 39px;
            padding-top: 5px;
            padding-bottom: 5px;
            border-bottom: 1px solid #f1f5f9;
        }

        .role-menu-row:last-child
        {
            border-bottom: none;
        }

        .role-menu-row label
        {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: #334155;
            cursor: pointer;
            font-size: 0.84rem;
            font-weight: 500;
        }

        .role-menu-row input
        {
            width: 16px;
            height: 16px;
            accent-color: #006a37;
            cursor: pointer;
        }

        .role-menu-row .role-menu-icon
        {
            width: 17px;
            color: #64748b;
            text-align: center;
        }

        .role-menu-type
        {
            margin-left: 5px;
            color: #94a3b8;
            font-size: 0.68rem;
            font-weight: 500;
        }

        .role-access-note
        {
            padding: 11px 13px;
            border-radius: 9px;
            background: #f0fdf4;
            color: #166534;
            font-size: 0.77rem;
        }

        @media (max-width: 767.98px)
        {
            .role-card .card-header
            {
                padding: 15px !important;
            }

            .role-card .card-body
            {
                padding: 12px !important;
            }

            .btn-add-role span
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
                    <div class="col-sm-6 role-page-header">
                        <h1 class="m-0">{{ $title }}</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="#">System</a>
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
                        <div class="card role-card">
                            <div
                                class="role-loader"
                                id="loader-master-role"
                                style="display: none;"
                            >
                                <div class="role-loader-content">
                                    <i class="fas fa-circle-notch fa-spin"></i>
                                    <div>Memuat data...</div>
                                </div>
                            </div>

                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-title mb-0">
                                        <span class="role-title-icon">
                                            <i class="fas fa-user-shield"></i>
                                        </span>
                                        Daftar Role
                                    </h3>

                                    <button
                                        type="button"
                                        class="btn btn-success btn-add-role"
                                        onclick="addRole()"
                                    >
                                        <i class="fas fa-plus mr-1"></i>
                                        <span>Tambah Role</span>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table
                                        id="data-master-role"
                                        class="table table-hover"
                                        width="100%"
                                    >
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 85px;">
                                                    Aksi
                                                </th>

                                                <th class="text-center" style="width: 75px;">
                                                    ID
                                                </th>

                                                <th>
                                                    Nama Role
                                                </th>

                                                <th class="text-center">
                                                    Pengguna
                                                </th>

                                                <th class="text-center">
                                                    Hak Akses Menu
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody></tbody>
                                    </table>
                                </div>

                                <div class="role-muted mt-3">
                                    Role menentukan kelompok pengguna dan menu yang dapat diakses.
                                    Hak akses menu diatur melalui relasi menu_group_akses.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        class="modal fade role-modal"
        id="modal-master-role"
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
                        <span class="role-title-icon mr-2">
                            <i class="fas fa-user-shield"></i>
                        </span>

                        <span id="modal-master-role-title">
                            Tambah Role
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
                    <input type="hidden" id="role-id">

                    <div class="form-group mb-0">
                        <label
                            for="role-nama"
                            class="role-form-label"
                        >
                            Nama Role
                        </label>

                        <input
                            type="text"
                            id="role-nama"
                            class="form-control role-form-control"
                            maxlength="255"
                            placeholder="Contoh: Operator Unit"
                            autocomplete="off"
                        >

                        <small class="role-muted">
                            Gunakan nama yang mudah dikenali dan tidak duplikat.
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
                        id="btn-save-role"
                        onclick="submitRole()"
                    >
                        <i class="fas fa-save mr-1"></i>
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div
        class="modal fade role-modal"
        id="modal-role-access"
        tabindex="-1"
        role="dialog"
        aria-hidden="true"
    >
        <div
            class="modal-dialog modal-dialog-centered modal-lg"
            role="document"
        >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <span class="role-title-icon mr-2">
                            <i class="fas fa-key"></i>
                        </span>

                        <span id="modal-role-access-title">
                            Atur Hak Akses Menu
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
                    <input type="hidden" id="access-role-id">

                    <div class="role-access-note mb-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pilih menu yang boleh dibuka oleh role ini.
                        Menu induk akan ikut dipilih otomatis ketika menu turunannya dipilih.
                    </div>

                    <div class="role-access-toolbar">
                        <input
                            type="text"
                            id="menu-search"
                            class="form-control role-form-control"
                            style="max-width: 280px;"
                            placeholder="Cari nama menu..."
                        >

                        <div>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-success"
                                onclick="selectAllRoleMenus()"
                            >
                                Pilih Semua
                            </button>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary"
                                onclick="clearAllRoleMenus()"
                            >
                                Kosongkan
                            </button>
                        </div>
                    </div>

                    <div
                        class="role-access-list"
                        id="role-menu-list"
                    >
                        <div class="text-center text-muted py-4">
                            Memuat daftar menu...
                        </div>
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
                        id="btn-save-role-access"
                        onclick="saveRoleAccess()"
                    >
                        <i class="fas fa-save mr-1"></i>
                        Simpan Hak Akses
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
@endsection

@section('js')
    <script>
        var roleMenuMap = {};
        var roleMenuNodes = [];

        $(function ()
        {
            loadDataRole();

            $('#modal-master-role').on('shown.bs.modal', function ()
            {
                $('#role-nama').trigger('focus');
            });

            $('#modal-master-role').on('hidden.bs.modal', function ()
            {
                resetRoleForm();
            });

            $('#role-nama').on('keypress', function (event)
            {
                if (event.which === 13)
                {
                    event.preventDefault();
                    submitRole();
                }
            });

            $('#menu-search').on('keyup', function ()
            {
                var keyword = $.trim($(this).val()).toLowerCase();

                $('.role-menu-row').each(function ()
                {
                    var text = $(this).text().toLowerCase();

                    $(this).toggle(text.indexOf(keyword) !== -1);
                });
            });
        });

        function loadDataRole()
        {
            $('#loader-master-role').show();

            $.post(
                '{{ route('master-role-akses.data') }}',
                {
                    _token: '{{ csrf_token() }}'
                },
                function (response)
                {
                    if ($.fn.DataTable.isDataTable('#data-master-role'))
                    {
                        $('#data-master-role').DataTable().destroy();
                    }

                    $('#data-master-role').DataTable({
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
                            searchPlaceholder: 'Cari role...',
                            info: 'Menampilkan _START_–_END_ dari _TOTAL_ role',
                            infoEmpty: 'Tidak ada role',
                            infoFiltered: '(disaring dari _MAX_ role)',
                            emptyTable: 'Belum ada data role.',
                            zeroRecords: 'Tidak ada role yang cocok dengan pencarian.',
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
                                data: 'nama',
                                className: 'align-middle role-name',
                                render: function (data, type, row)
                                {
                                    if (type !== 'display')
                                    {
                                        return data;
                                    }

                                    var name = $('<div>').text(data || '').html();

                                    if (parseInt(row.id, 10) === 1)
                                    {
                                        return name + '<span class="role-system-badge">ROLE SISTEM</span>';
                                    }

                                    return name;
                                }
                            },
                            {
                                data: 'user_count',
                                className: 'text-center align-middle',
                                render: function (data)
                                {
                                    return '<span class="role-count">' + data + '</span>';
                                }
                            },
                            {
                                data: 'menu_count',
                                className: 'text-center align-middle',
                                render: function (data, type, row)
                                {
                                    if (parseInt(row.id, 10) === 1)
                                    {
                                        return '<span class="role-count">Semua Menu</span>';
                                    }

                                    return '<span class="role-count">' + data + '</span>';
                                }
                            }
                        ]
                    });

                    $('#loader-master-role').hide();
                }
            )
            .fail(function (xhr)
            {
                $('#loader-master-role').hide();

                Toast.fire({
                    icon: 'error',
                    title: getRoleErrorMessage(xhr, 'Gagal memuat data role.')
                });
            });
        }

        function addRole()
        {
            resetRoleForm();

            $('#modal-master-role-title').text('Tambah Role');
            $('#modal-master-role').modal({
                backdrop: 'static',
                keyboard: false
            });
        }

        function editRole(id)
        {
            if (parseInt(id, 10) === 1)
            {
                Toast.fire({
                    icon: 'warning',
                    title: 'Role Superadmin tidak dapat diubah.'
                });

                return;
            }

            $.post(
                '{{ route('master-role-akses.detail') }}',
                {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                function (response)
                {
                    $('#role-id').val(response.id);
                    $('#role-nama').val(response.nama);
                    $('#modal-master-role-title').text('Ubah Nama Role');

                    $('#modal-master-role').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                }
            )
            .fail(function (xhr)
            {
                Toast.fire({
                    icon: 'error',
                    title: getRoleErrorMessage(xhr, 'Gagal mengambil detail role.')
                });
            });
        }

        function submitRole()
        {
            var id = $('#role-id').val();
            var nama = $.trim($('#role-nama').val());

            if (!nama)
            {
                Toast.fire({
                    icon: 'warning',
                    title: 'Nama role wajib diisi.'
                });

                $('#role-nama').trigger('focus');

                return;
            }

            $('#btn-save-role').prop('disabled', true);

            $.post(
                '{{ route('master-role-akses.submit') }}',
                {
                    id: id,
                    nama: nama,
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

                        $('#modal-master-role').modal('hide');
                        loadDataRole();
                    }
                    else
                    {
                        Toast.fire({
                            icon: 'error',
                            title: response.message || 'Gagal menyimpan role.'
                        });
                    }
                }
            )
            .fail(function (xhr)
            {
                Toast.fire({
                    icon: 'error',
                    title: getRoleErrorMessage(xhr, 'Gagal menyimpan role.')
                });
            })
            .always(function ()
            {
                $('#btn-save-role').prop('disabled', false);
            });
        }

        function manageRoleAccess(id)
        {
            if (parseInt(id, 10) === 1)
            {
                Toast.fire({
                    icon: 'info',
                    title: 'Superadmin otomatis memiliki akses ke seluruh menu.'
                });

                return;
            }

            $('#loader-master-role').show();

            $.post(
                '{{ route('master-role-akses.detail') }}',
                {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                function (role)
                {
                    $.post(
                        '{{ route('master-role-akses.menus') }}',
                        {
                            _token: '{{ csrf_token() }}'
                        },
                        function (menus)
                        {
                            $('#loader-master-role').hide();

                            $('#access-role-id').val(role.id);
                            $('#modal-role-access-title').text('Hak Akses: ' + role.nama);
                            $('#menu-search').val('');

                            renderRoleMenuTree(menus, role.menu_ids || []);

                            $('#modal-role-access').modal({
                                backdrop: 'static',
                                keyboard: false
                            });
                        }
                    )
                    .fail(function (xhr)
                    {
                        $('#loader-master-role').hide();

                        Toast.fire({
                            icon: 'error',
                            title: getRoleErrorMessage(xhr, 'Gagal memuat daftar menu.')
                        });
                    });
                }
            )
            .fail(function (xhr)
            {
                $('#loader-master-role').hide();

                Toast.fire({
                    icon: 'error',
                    title: getRoleErrorMessage(xhr, 'Gagal mengambil detail role.')
                });
            });
        }

        function renderRoleMenuTree(menus, selectedIds)
        {
            roleMenuMap = {};
            roleMenuNodes = [];

            var selectedMap = {};

            selectedIds.forEach(function (id)
            {
                selectedMap[parseInt(id, 10)] = true;
            });

            menus.forEach(function (menu)
            {
                var node = {
                    id: parseInt(menu.id, 10),
                    id_header: parseInt(menu.id_header, 10) || null,
                    nama_menu: menu.nama_menu,
                    type_menu: menu.type_menu,
                    icon: menu.icon,
                    children: []
                };

                roleMenuMap[node.id] = node;
            });

            menus.forEach(function (menu)
            {
                var node = roleMenuMap[parseInt(menu.id, 10)];
                var parentId = node.id_header;

                if (parentId && roleMenuMap[parentId])
                {
                    roleMenuMap[parentId].children.push(node);
                }
                else
                {
                    roleMenuNodes.push(node);
                }
            });

            $('#role-menu-list').empty();

            if (roleMenuNodes.length === 0)
            {
                $('#role-menu-list').html(
                    '<div class="text-center text-muted py-4">Belum ada menu yang dapat diatur.</div>'
                );

                return;
            }

            roleMenuNodes.forEach(function (node)
            {
                appendRoleMenuNode(node, 0, selectedMap);
            });
        }

        function appendRoleMenuNode(node, depth, selectedMap)
        {
            var row = $('<div>')
                .addClass('role-menu-row')
                .attr('data-menu-id', node.id)
                .css('padding-left', (depth * 22) + 'px');

            var checkbox = $('<input>')
                .attr({
                    type: 'checkbox',
                    id: 'role-menu-' + node.id,
                    value: node.id
                })
                .addClass('role-menu-checkbox')
                .prop('checked', !!selectedMap[node.id]);

            var iconClass = node.icon || 'fas fa-circle';

            var icon = $('<i>')
                .addClass('role-menu-icon ' + iconClass);

            var label = $('<label>')
                .attr('for', 'role-menu-' + node.id);

            label.append(checkbox);
            label.append(icon);
            label.append($('<span>').text(node.nama_menu || ('Menu ' + node.id)));

            if (node.type_menu)
            {
                label.append(
                    $('<span>')
                        .addClass('role-menu-type')
                        .text(node.type_menu)
                );
            }

            row.append(label);
            $('#role-menu-list').append(row);

            checkbox.on('change', function ()
            {
                if ($(this).is(':checked'))
                {
                    checkRoleMenuParents(node);
                }
                else
                {
                    uncheckRoleMenuChildren(node);
                }
            });

            node.children.forEach(function (child)
            {
                appendRoleMenuNode(child, depth + 1, selectedMap);
            });
        }

        function checkRoleMenuParents(node)
        {
            var parentId = node.id_header;

            while (parentId && roleMenuMap[parentId])
            {
                $('#role-menu-' + parentId).prop('checked', true);
                parentId = roleMenuMap[parentId].id_header;
            }
        }

        function uncheckRoleMenuChildren(node)
        {
            node.children.forEach(function (child)
            {
                $('#role-menu-' + child.id).prop('checked', false);
                uncheckRoleMenuChildren(child);
            });
        }

        function selectAllRoleMenus()
        {
            $('.role-menu-checkbox').prop('checked', true);
        }

        function clearAllRoleMenus()
        {
            $('.role-menu-checkbox').prop('checked', false);
        }

        function saveRoleAccess()
        {
            var roleId = $('#access-role-id').val();
            var menuIds = $('.role-menu-checkbox:checked').map(function ()
            {
                return $(this).val();
            }).get();

            $('#btn-save-role-access').prop('disabled', true);

            $.post(
                '{{ route('master-role-akses.access') }}',
                {
                    role_id: roleId,
                    menu_ids: menuIds,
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

                        $('#modal-role-access').modal('hide');
                        loadDataRole();
                    }
                    else
                    {
                        Toast.fire({
                            icon: 'error',
                            title: response.message || 'Gagal menyimpan hak akses.'
                        });
                    }
                }
            )
            .fail(function (xhr)
            {
                Toast.fire({
                    icon: 'error',
                    title: getRoleErrorMessage(xhr, 'Gagal menyimpan hak akses.')
                });
            })
            .always(function ()
            {
                $('#btn-save-role-access').prop('disabled', false);
            });
        }

        function removeRole(id)
        {
            if (parseInt(id, 10) === 1)
            {
                Toast.fire({
                    icon: 'warning',
                    title: 'Role Superadmin tidak dapat dihapus.'
                });

                return;
            }

            swal({
                title: 'Hapus Role Ini?',
                text: 'Role hanya dapat dihapus jika belum digunakan oleh akun pengguna.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#006a37',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                closeOnConfirm: true
            }, function ()
            {
                $('#loader-master-role').show();

                $.post(
                    '{{ route('master-role-akses.destroy') }}',
                    {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    function (response)
                    {
                        $('#loader-master-role').hide();

                        if (response.status === 'success')
                        {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });

                            loadDataRole();
                        }
                        else
                        {
                            Toast.fire({
                                icon: 'error',
                                title: response.message || 'Gagal menghapus role.'
                            });
                        }
                    }
                )
                .fail(function (xhr)
                {
                    $('#loader-master-role').hide();

                    Toast.fire({
                        icon: 'error',
                        title: getRoleErrorMessage(xhr, 'Gagal menghapus role.')
                    });
                });
            });
        }

        function resetRoleForm()
        {
            $('#role-id').val('');
            $('#role-nama').val('');
            $('#modal-master-role-title').text('Tambah Role');
            $('#btn-save-role').prop('disabled', false);
        }

        function getRoleErrorMessage(xhr, fallbackMessage)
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
