

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?php echo e($title); ?></h1>
                </div>
                
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">System</a></li>
                        <li class="breadcrumb-item active"><?php echo e($title); ?></li>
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
                        <div class="overlay" id="loader-menu" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                Master Menu
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-menu" class="text-sm table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="width: 5%">Actions</th>
                                            <th class="text-center align-middle" style="width: 15%">Modul</th>
                                            <th class="text-center align-middle" style="width: 35%">Menu</th>
                                            <th class="text-center align-middle" style="width: 25%">Nama Route</th>
                                            <th class="text-center align-middle" style="width: 20%">Controller</th>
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
                        <div class="overlay" id="loader-form-menu" style="display: none">
                            <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
                        </div>
                        <div class="card-header">
                            <h3 class="card-title">
                                Tambah Menu
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="nama_menu" class="col-sm-12 col-form-label">Nama Menu</label>
                                <div class="col-sm-12">
                                    <input type="text" id="nama_menu" class="form-control">
                                    <input type="text" id="id_menu" style="display: none">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="modul" class="col-sm-12 col-form-label">Modul</label>
                                <div class="col-sm-12">
                                    <input type="text" id="modul" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="no_urut" class="col-sm-12 col-form-label">Nomor Urut</label>
                                <div class="col-sm-12">
                                    <input type="number" id="no_urut" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tipe" class="col-sm-12 col-form-label">Tipe</label>
                                <div class="col-sm-12">
                                    <select type="text" id="tipe" class="form-control" onchange="checkType()">
                                        <option value="" disabled selected></option>
                                        <option value="header">Header</option>
                                        <option value="child">Child</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row" id="menu-parent-wrap" style="display:none">
                                <label for="menu_header" class="col-sm-12 col-form-label">Menu Header</label>
                                <div class="col-sm-12">
                                    <select type="text" id="menu_header" class="form-control">
                                        <option value="" disabled selected></option>
                                        <?php $menus = getMenuParent(); ?>
                                        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($menu->id); ?>"><?php echo e($menu->nama_menu); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="icon" class="col-sm-12 col-form-label">Icon</label>
                                <div class="col-sm-12">
                                    <input type="text" id="icon" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="nama_route" class="col-sm-12 col-form-label">Nama Route</label>
                                <div class="col-sm-12">
                                    <input type="text" id="nama_route" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="class_css" class="col-sm-12 col-form-label">Class CSS</label>
                                <div class="col-sm-12">
                                    <input type="text" id="class_css" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="controller" class="col-sm-12 col-form-label">Controller</label>
                                <div class="col-sm-12">
                                    <input type="text" id="controller" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="url" class="col-sm-12 col-form-label">URL</label>
                                <div class="col-sm-12">
                                    <input type="text" id="url" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-12">
                                    <button onclick="clearForm()" class="btn btn-danger"> Reset </button>
                                    <button onclick="submit()" class="btn btn-success float-right"> Submit </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>
    <!-- DataTables  & Plugins -->
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/jszip/jszip.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script>
        $(function() {
            loadDataMenu()
            $('#id_menu').val("none");
        })

        function loadDataMenu()
        {
            $('#loader-menu').show()

            $.post('<?php echo e(route('menu.data')); ?>', {_token: '<?php echo e(csrf_token()); ?>'}, function(e){

                $("#data-menu").DataTable().destroy();

                $("#data-menu").DataTable({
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
                            { data: 'modul', className:"align-middle"},
                            { data: 'nama_menu', className:"align-middle"},
                            { data: 'route_name', className:"align-middle"},
                            { data: 'controller', className:"text-center align-middle"},
                    ],
                    buttons: ["csv", "excel", "pdf", "print"],
                })
                .buttons()
                .container()
                .appendTo("#data-menu_wrapper .col-md-6:eq(0)");

                $('#loader-menu').hide()

            });
        }

        function updateForm(id)
        {
            fillData(id)
        }

        function fillData(id)
        {
            $.post('<?php echo e(route('menu.detail')); ?>', {id, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

                $('#id_menu').val(e.id);
                $('#nama_menu').val(e.nama_menu)
                $('#modul').val(e.modul)
                $('#no_urut').val(e.no_urut)
                $('#tipe').val(e.type_menu)
                $('#icon').val(e.icon)
                $('#nama_route').val(e.route_name)
                $('#class_css').val(e.class)
                $('#controller').val(e.controller)
                $('#url').val(e.url)
                $('#menu_header').val(e.id_header)

                checkType()


            });
        }

        function remove(id)
        {
            swal({
                title: "Hapus Menu Ini?",
                text: "Menu Tidak Bisa Dipulihkan Setelah Dihapus. Lanjutkan?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2b982b",
                confirmButtonText: "Ya, Lanjutkan!",
                closeOnConfirm: true
            }, function () {

                $.post('<?php echo e(route('menu.destroy')); ?>', {id, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

                    if(e.status == "success")
                    {
                        Toast.fire({
                            icon: 'success',
                            title: 'Menu Berhasil Dihapus'
                        })

                        loadDataMenu()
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

        function submit()
        {
            $('#loader-form-menu').show()

            var id          = $('#id_menu').val();
            var nama_menu   = $('#nama_menu').val()
            var modul       = $('#modul').val()
            var no_urut     = $('#no_urut').val()
            var tipe        = $('#tipe').val()
            var icon        = $('#icon').val()
            var nama_route  = $('#nama_route').val()
            var class_css   = $('#class_css').val()
            var controller  = $('#controller').val()
            var url         = $('#url').val()
            var menu_header = $('#menu_header').val()

            $.post('<?php echo e(route('menu.submit')); ?>', {id, nama_menu, modul, no_urut, tipe, icon, nama_route, class_css, controller, url, menu_header, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

                $('#loader-form-menu').hide()

                if(e.status == "success")
                {
                    Toast.fire({
                        icon: 'success',
                        title: 'Menu Berhasil Ditambahkan'
                    })

                    loadDataMenu()
                    clearForm()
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

        function clearForm()
        {
            $('#id_menu').val("none")
            $('#nama_menu').val("")
            $('#modul').val("")
            $('#no_urut').val("")
            $('#tipe').val("")
            $('#icon').val("")
            $('#nama_route').val("")
            $('#class_css').val("")
            $('#controller').val("")
            $('#url').val("")
            $('#menu_header').val("")
        }

        function checkType()
        {
            $('#menu-parent-wrap').hide()
            var tipe  = $('#tipe').val()

            if(tipe == "child")
            {
                $('#menu-parent-wrap').show()
            }
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/contents/system/menu.blade.php ENDPATH**/ ?>