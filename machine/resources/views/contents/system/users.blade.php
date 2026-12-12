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
                        <li class="breadcrumb-item"><a href="#">System</a></li>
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
                <div class="col-lg-9">
                    <div class="card card-teal card-outline">
                        <div class="overlay" id="loader-users" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                Data Users
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-users" class="text-sm table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 5%">Actions</th>
                                            <th class="text-center align-middle" style="width: 15%">Username</th>
                                            <th class="text-center align-middle" style="width: 35%">Nama</th>
                                            <th class="text-center align-middle" style="width: 18%">Email</th>
                                            <th class="text-center align-middle">Role</th>
                                            <th class="text-center align-middle">Divisi</th>
                                            <th class="text-center align-middle" style="width: 20%">Tanggal Register</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="card card-teal card-outline">
                        <div class="overlay" id="loader-form-users" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                Tambah User
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="add-username" class="col-sm-12 col-form-label">Username</label>
                                <div class="col-sm-12">
                                    <input type="text" id="add-username" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="add-nama" class="col-sm-12 col-form-label">Nama</label>
                                <div class="col-sm-12">
                                    <input type="text" id="add-nama" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="add-email" class="col-sm-12 col-form-label">Email</label>
                                <div class="col-sm-12">
                                    <input type="email" id="add-email" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="add-role-id" class="col-sm-12 col-form-label">Role</label>
                                <div class="col-sm-12">
                                    <select id="add-role-id" class="form-control" required>
                                        <option value="">-- Pilih Role --</option>
                                        @foreach($menuGroups as $menuGroup)
                                            <option value="{{ $menuGroup->id }}">{{ $menuGroup->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row" id="add-division-wrap">
                                <label for="add-id-divisi" class="col-sm-12 col-form-label">Divisi</label>
                                <div class="col-sm-12">
                                    <select id="add-id-divisi" class="form-control">
                                        <option value="">-- Pilih Divisi --</option>
                                        @foreach($divisions as $division)
                                            <option value="{{ $division->id }}">{{ $division->nama_divisi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="add-password" class="col-sm-12 col-form-label">Password</label>
                                <div class="col-sm-12">
                                    <div class="input-group">
                                        <input type="password" id="add-password" class="form-control" required>
                                        <div class="input-group-append">
                                            <button
                                                type="button"
                                                class="btn btn-outline-secondary"
                                                id="toggle-add-password"
                                                onclick="togglePasswordVisibility()"
                                                aria-label="Tampilkan password"
                                                title="Tampilkan password"
                                            >
                                                <i class="fas fa-eye" id="add-password-icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-12">
                                    <button onclick="resetForm()" class="btn btn-danger"> Reset </button>
                                    <button onclick="submitUser()" class="btn btn-success float-right"> Submit </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-edit-user-access">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Atur Role dan Divisi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-user-id">

                <div class="form-group">
                    <label for="edit-role-id">Role</label>
                    <select id="edit-role-id" class="form-control" required>
                        @foreach($menuGroups as $menuGroup)
                            <option value="{{ $menuGroup->id }}">{{ $menuGroup->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" id="edit-division-wrap">
                    <label for="edit-id-divisi">Divisi</label>
                    <select id="edit-id-divisi" class="form-control">
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}">{{ $division->nama_divisi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="saveUserAccess()">Simpan</button>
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
            loadDataUsers()

            $('#add-role-id').on('change', function() {
                toggleDivisionField(
                    '#add-role-id',
                    '#add-id-divisi',
                    '#add-division-wrap'
                )
            })

            $('#edit-role-id').on('change', function() {
                toggleDivisionField(
                    '#edit-role-id',
                    '#edit-id-divisi',
                    '#edit-division-wrap'
                )
            })

            toggleDivisionField(
                '#add-role-id',
                '#add-id-divisi',
                '#add-division-wrap'
            )
        })

        function loadDataUsers()
        {
            $('#loader-users').show()

            $.post('{{ route('users.data') }}', {_token: '{{csrf_token()}}'}, function(e){

                $("#data-users").DataTable().destroy();

                $("#data-users").DataTable({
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
                            { data: 'user', className:"align-middle"},
                            { data: 'nama', className:"align-middle"},
                            { data: 'email', className:"align-middle"},
                            { data: 'role_name', className:"align-middle"},
                            { data: 'nama_divisi', className:"align-middle"},
                            { data: 'tanggal_register', className:"text-center align-middle"},
                    ],
                    buttons: ["csv", "excel", "pdf", "print"],
                })
                .buttons()
                .container()
                .appendTo("#data-users_wrapper .col-md-6:eq(0)");

                $('#loader-users').hide()

            });
        }

        function getAjaxErrorMessage(xhr, fallbackMessage)
        {
            var response = xhr.responseJSON || {}
            var errors = response.errors || {}
            var fieldLabels = {
                username: 'Username',
                nama: 'Nama',
                email: 'Email',
                password: 'Password',
                role_id: 'Role',
                id_divisi: 'Divisi',
                user_id: 'User'
            }

            var messages = []

            Object.keys(errors).forEach(function(field) {
                var fieldLabel = fieldLabels[field] || field

                errors[field].forEach(function(message) {
                    message = message
                        .replace(/The password must be at least (\d+) characters?/i, 'minimal $1 karakter.')
                        .replace(/The (.+) field is required\./i, 'wajib diisi.')
                        .replace(/The email must be a valid email address\./i, 'Format email tidak valid.')
                        .replace(/The username has already been taken\./i, 'Username sudah digunakan.')
                        .replace(/The email has already been taken\./i, 'Email sudah digunakan.')

                    messages.push(fieldLabel + ': ' + message)
                })
            })

            if (messages.length > 0)
            {
                return messages.join(' | ')
            }

            return response.message || fallbackMessage
        }

        function togglePasswordVisibility()
        {
            var passwordInput = $('#add-password')
            var passwordIcon = $('#add-password-icon')
            var isPasswordHidden = passwordInput.attr('type') === 'password'

            passwordInput.attr(
                'type',
                isPasswordHidden ? 'text' : 'password'
            )

            passwordIcon.toggleClass('fa-eye', !isPasswordHidden)
            passwordIcon.toggleClass('fa-eye-slash', isPasswordHidden)

            $('#toggle-add-password')
                .attr(
                    'aria-label',
                    isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password'
                )
                .attr(
                    'title',
                    isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password'
                )
        }

        function toggleDivisionField(roleSelector, divisionSelector, wrapperSelector)
        {
            var isSuperadmin = parseInt($(roleSelector).val(), 10) === 1

            if (isSuperadmin)
            {
                $(divisionSelector).val('')
                $(divisionSelector).prop('required', false)
                $(wrapperSelector).hide()
            }
            else
            {
                $(divisionSelector).prop('required', true)
                $(wrapperSelector).show()
            }
        }

        function editUserAccess(userId, roleId, divisionId)
        {
            $('#edit-user-id').val(userId)
            $('#edit-role-id').val(roleId)
            $('#edit-id-divisi').val(divisionId || '')

            toggleDivisionField(
                '#edit-role-id',
                '#edit-id-divisi',
                '#edit-division-wrap'
            )

            $('#modal-edit-user-access').modal('show')
        }

        function saveUserAccess()
        {
            var user_id = $('#edit-user-id').val()
            var role_id = $('#edit-role-id').val()
            var id_divisi = $('#edit-id-divisi').val()

            if (parseInt(role_id, 10) !== 1 && !id_divisi)
            {
                Toast.fire({
                    icon: 'error',
                    title: 'Divisi wajib dipilih untuk user selain Superadmin.'
                })

                return
            }

            $.post('{{ route('users.update-access') }}', {
                user_id,
                role_id,
                id_divisi,
                _token: '{{csrf_token()}}'
            }, function(e) {
                if (e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: e.message
                    })

                    $('#modal-edit-user-access').modal('hide')
                    loadDataUsers()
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
                    title: getAjaxErrorMessage(
                        xhr,
                        'Gagal memperbarui role dan divisi.'
                    )
                })
            })
        }

        function suspendUser(username)
        {
            swal({
                title: "Suspend User Ini?",
                text: "User Tidak Bisa Login Setelah Disuspend. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2b982b",
                confirmButtonText: "Ya, Lanjutkan!",
                closeOnConfirm: true
            }, function () {

                var password = "SUSPEND"

                $.post('{{ route('users.change-password') }}', {username, password, _token: '{{csrf_token()}}'}, function(e){

                    $('#loader-change-password').hide()

                    if(e.status == "success")
                    {
                        Toast.fire({
                            icon: 'success',
                            title: 'User Berhasil Disuspend'
                        })

                        loadDataUsers()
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

        function removeUser(username)
        {
            swal({
                title: "Hapus User Ini?",
                text: "User Tidak Bisa Dipulihkan Setelah Dihapus. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2b982b",
                confirmButtonText: "Ya, Lanjutkan!",
                closeOnConfirm: true
            }, function () {

                $.post('{{ route('users.destroy') }}', {username, _token: '{{csrf_token()}}'}, function(e){

                    if(e.status == "success")
                    {
                        Toast.fire({
                            icon: 'success',
                            title: 'User Berhasil Dihapus'
                        })

                        loadDataUsers()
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

        function submitUser()
        {
            $('#loader-form-users').show()

            var nama        = $('#add-nama').val()
            var email       = $('#add-email').val()
            var username    = $('#add-username').val()
            var password    = $('#add-password').val()
            var role_id     = $('#add-role-id').val()
            var id_divisi   = $('#add-id-divisi').val()

            if (parseInt(role_id, 10) !== 1 && !id_divisi)
            {
                $('#loader-form-users').hide()

                Toast.fire({
                    icon: 'error',
                    title: 'Divisi wajib dipilih untuk user selain Superadmin.'
                })

                return
            }

            $.post('{{ route('users.submit') }}', {nama, email, username, password, role_id, id_divisi, _token: '{{csrf_token()}}'}, function(e){

                $('#loader-form-users').hide()

                if(e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: 'User Berhasil Ditambahkan'
                    })

                    loadDataUsers()
                    resetForm()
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
                    title: getAjaxErrorMessage(
                        xhr,
                        'Gagal menambahkan user.'
                    )
                })
            }).always(function() {
                $('#loader-form-users').hide()
            })
        }

        function resetForm()
        {
            $('#loader-form-users').show()

            $('#add-nama').val("")
            $('#add-email').val("")
            $('#add-username').val("")
            $('#add-password').val("")
            $('#add-role-id').val("")
            $('#add-id-divisi').val("")

            toggleDivisionField(
                '#add-role-id',
                '#add-id-divisi',
                '#add-division-wrap'
            )

            $('#loader-form-users').hide()
        }
    </script>
@endsection