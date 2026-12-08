

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <style>
        /* =========================================================
           MASTER WORKFLOW STATUS - CLEAN KEMENAG STYLE
        ========================================================= */
        .master-status-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);
            overflow: hidden;
        }

        .master-status-card .card-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 18px;
            min-height: 58px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        /* PREMIUM BUTTON TAMBAH */
        .btn-tambah-status {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 150px;
            height: 38px;
            padding: 0 17px;
            border: 1px solid #00552d !important;
            border-radius: 7px !important;
            background: linear-gradient(135deg, #064e3b 0%, #006a37 55%, #008746 100%) !important;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.01em;
            box-shadow: 0 3px 8px rgba(0, 106, 55, 0.18), inset 0 1px 0 rgba(255,255,255,0.10);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            overflow: hidden;
        }

        .btn-tambah-status::before {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 70%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
            transform: skewX(-20deg);
            transition: left 0.5s ease;
        }

        .btn-tambah-status:hover::before { left: 140%; }
        .btn-tambah-status:hover {
            color: #ffffff !important;
            transform: translateY(-1px);
            filter: brightness(1.04);
            box-shadow: 0 6px 14px rgba(0, 106, 55, 0.24), inset 0 1px 0 rgba(255,255,255,0.12);
        }
        .btn-tambah-status:active { transform: translateY(0); box-shadow: 0 2px 5px rgba(0, 106, 55, 0.18); }
        .btn-tambah-status:focus { outline: none !important; box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.12); }
        
        .btn-tambah-status .btn-icon {
            width: 22px; height: 22px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 5px;
            background: rgba(255,255,255,0.14);
            font-size: 11px;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .btn-tambah-status:hover .btn-icon { transform: rotate(90deg); background: rgba(255,255,255,0.20); }

        .btn-kemenag {
            background: #006a37; border-color: #006a37; color: #ffffff;
            border-radius: 6px; font-weight: 500; transition: all 0.2s ease; height: 38px;
        }
        .btn-kemenag:hover, .btn-kemenag:focus {
            background: #00552d; border-color: #00552d; color: #ffffff;
            box-shadow: 0 3px 8px rgba(0, 106, 55, 0.20);
        }

        /* TABLE */
        #data-workflow-status { width: 100% !important; border-collapse: separate; border-spacing: 0; }
        #data-workflow-status thead th {
            background: #f8faf9; color: #475569; border-top: none; border-bottom: 1px solid #dfe7e3;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em;
            padding: 11px 10px; white-space: nowrap;
        }
        #data-workflow-status tbody td { border-color: #edf1ef; padding: 10px; color: #334155; vertical-align: middle; font-size: 13px; }
        #data-workflow-status tbody tr:hover { background: #f8fcfa; }

        .status-code {
            display: inline-block;
            background: #ecfdf5;
            color: #006a37;
            border: 1px solid #d1fae5;
            border-radius: 5px;
            padding: 3px 7px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-name { color: #1e293b; font-weight: 600; line-height: 1.4; }
        
        .status-active { display: inline-block; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; }
        .status-inactive { display: inline-block; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; }

        /* ACTION BUTTONS */
        .btn-action { width: 30px; height: 30px; padding: 0; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; }
        .btn-action-edit { color: #006a37; background: #ecfdf5; border: 1px solid #d1fae5; }
        .btn-action-edit:hover { color: #ffffff; background: #006a37; }
        .btn-action-delete { color: #dc2626; background: #fef2f2; border: 1px solid #fecaca; }
        .btn-action-delete:hover { color: #ffffff; background: #dc2626; }

        /* MODAL & FORM */
        .modal-status-content { border: none; border-radius: 10px; overflow: hidden; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15); }
        .modal-status-header { background: linear-gradient(135deg, #064e3b 0%, #006a37 65%, #008746 100%); color: #ffffff; border: none; padding: 14px 20px; }
        .modal-status-header .modal-title { font-size: 15px; font-weight: 600; }
        .modal-status-header .close { color: #ffffff; opacity: 0.8; text-shadow: none; }
        .modal-status-header .close:hover { color: #ffffff; opacity: 1; }
        
        .status-form-label { color: #475569; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        .status-form-label .required { color: #dc2626; }
        .status-form-control { border: 1px solid #dfe5e2; border-radius: 6px; font-size: 13px; color: #334155; transition: all 0.2s ease; }
        .status-form-control:focus { border-color: #006a37; box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.10); }
        textarea.status-form-control { resize: vertical; }

        .form-section { background: #f8faf9; border: 1px solid #e5ebe8; border-radius: 7px; padding: 12px 14px; margin-bottom: 16px; }
        .form-section-title { color: #064e3b; font-size: 12px; font-weight: 700; margin-bottom: 12px; display: flex; align-items: center; gap: 7px; }
        .form-section-title i { color: #006a37; }
        .modal-status-footer { background: #f8faf9; border-top: 1px solid #e5ebe8; padding: 12px 20px; }

        /* DATATABLES */
        .dataTables_wrapper .dataTables_filter input { border: 1px solid #dfe5e2; border-radius: 6px; padding: 5px 9px; outline: none; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #006a37; box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.08); }
        .dataTables_wrapper .dataTables_length select { border: 1px solid #dfe5e2; border-radius: 6px; outline: none; }
        .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { color: #64748b; font-size: 12px; }
        .dataTables_wrapper .pagination .page-link { color: #006a37; border-color: #e2e8f0; }
        .dataTables_wrapper .pagination .page-item.active .page-link { background: #006a37; border-color: #006a37; color: #ffffff; }

        #loader-data-status { border-radius: 10px; background: rgba(255, 255, 255, 0.75); z-index: 10; }
        #loader-data-status i { color: #006a37 !important; }

        .master-status-breadcrumb a { color: #64748b; }
        .master-status-breadcrumb .active { color: #006a37; }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark"><?php echo e($title); ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0 master-status-breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active"><?php echo e($title); ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card master-status-card">
                        
                        <div class="overlay" id="loader-data-status" style="display: none;">
                            <i class="fas fa-2x fa-spinner fa-spin"></i>
                        </div>

                        <div class="card-header">
                            <button type="button" class="btn btn-tambah-status" onclick="openCreateModal()">
                                <span class="btn-icon"><i class="fas fa-plus"></i></span>
                                <span>Tambah Status</span>
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-workflow-status" class="table table-hover text-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 50px;">Urutan</th>
                                            <th class="text-center" style="width: 120px;">Kode</th>
                                            <th>Nama Status</th>
                                            <th>Deskripsi</th>
                                            <th class="text-center" style="width: 110px;">Status</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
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

<!-- =========================================================
     MODAL FORM MASTER WORKFLOW STATUS
========================================================= -->
<div class="modal fade" id="modal-status" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content modal-status-content">
            
            <div class="modal-header modal-status-header">
                <h5 class="modal-title" id="modal-status-title">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Workflow Status
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="resetForm()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <form id="form-status">
                    <input type="hidden" id="id" name="id">

                    <div class="form-section mb-0">
                        <div class="form-section-title">
                            <i class="fas fa-info-circle"></i> Informasi Status Workflow
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="kode" class="status-form-label">Kode Status <span class="required">*</span></label>
                                <input type="text" class="form-control form-control-sm status-form-control" id="kode" name="kode" placeholder="Misal: DRAFT">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="urutan" class="status-form-label">No. Urutan</label>
                                <input type="number" min="0" class="form-control form-control-sm status-form-control" id="urutan" name="urutan" placeholder="0">
                            </div>
                            
                            <div class="col-md-12 form-group">
                                <label for="nama" class="status-form-label">Nama Status <span class="required">*</span></label>
                                <input type="text" class="form-control form-control-sm status-form-control" id="nama" name="nama" placeholder="Misal: Sedang Direviu">
                            </div>

                            <div class="col-md-12 form-group">
                                <label for="deskripsi" class="status-form-label">Deskripsi</label>
                                <textarea class="form-control form-control-sm status-form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Penjelasan mengenai status workflow ini..."></textarea>
                            </div>

                            <div class="col-md-12 form-group mb-0">
                                <label for="status" class="status-form-label">Status Keaktifan</label>
                                <select class="form-control form-control-sm status-form-control" id="status" name="status">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer modal-status-footer">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal" onclick="resetForm()">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button type="button" class="btn btn-kemenag btn-sm px-4" onclick="submitWorkflowStatus()">
                    <i class="fas fa-save mr-1"></i> Simpan Data
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>
    <!-- DataTables & Plugins -->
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
    if (typeof Toast === 'undefined') {
        var Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
    }

    $(function() {
        loadDataWorkflowStatus();
    });

    function openCreateModal() {
        resetForm();
        $('#modal-status-title').html('<i class="fas fa-plus-circle mr-2"></i> Tambah Workflow Status');
        $('#modal-status').modal('show');
    }

    function loadDataWorkflowStatus() {
        $('#loader-data-status').show();

        $.post('<?php echo e(route('master-workflow-status.data')); ?>', {
            _token: '<?php echo e(csrf_token()); ?>'
        }, function(e){
            $("#data-workflow-status").DataTable().destroy();

            $("#data-workflow-status").DataTable({
                data: e,
                paging: true, lengthChange: true, searching: true, ordering: true, info: true, autoWidth: false, responsive: true,
                columns: [
                    { 
                        data: 'urutan', className: "text-center align-middle",
                        render: function(data) {
                            return '<span class="font-weight-bold">' + (data ?? '-') + '</span>';
                        }
                    },
                    { 
                        data: 'kode', className: "text-center align-middle",
                        render: function(data) {
                            if(!data) return '<span class="text-muted">-</span>';
                            return '<span class="status-code">' + data + '</span>';
                        }
                    },
                    { 
                        data: 'nama', className: "align-middle",
                        render: function(data) {
                            return '<div class="status-name">' + (data ?? '-') + '</div>';
                        }
                    },
                    { 
                        data: 'deskripsi', className: "align-middle",
                        render: function(data) {
                            return data ? data : '<span class="text-muted font-italic">Tidak ada deskripsi</span>';
                        }
                    },
                    { data: 'status_style', className: "text-center align-middle" },
                    { data: 'btn', className: "text-center align-middle" }
                ],
                buttons: ["csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo("#data-workflow-status_wrapper .col-md-6:eq(0)");

            $('#loader-data-status').hide();
        });
    }

    function submitWorkflowStatus() {
        $('#loader-data-status').show();

        var data = {
            id: $('#id').val(),
            kode: $('#kode').val(),
            nama: $('#nama').val(),
            urutan: $('#urutan').val(),
            deskripsi: $('#deskripsi').val(),
            status: $('#status').val(),
            _token: '<?php echo e(csrf_token()); ?>'
        };

        if(!data.kode || !data.nama) {
            $('#loader-data-status').hide();
            Toast.fire({ icon: 'warning', title: 'Kode dan Nama Status wajib diisi!' });
            return;
        }

        $.post('<?php echo e(route('master-workflow-status.submit')); ?>', data, function(e){
            if(e.status == 'success') {
                Toast.fire({ icon: 'success', title: e.message });
                $('#modal-status').modal('hide');
                resetForm();
                loadDataWorkflowStatus();
            } else {
                Toast.fire({ icon: 'error', title: e.message });
                $('#loader-data-status').hide();
            }
        }).fail(function(xhr){
            $('#loader-data-status').hide();
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menyimpan data.';
            Toast.fire({ icon: 'error', title: msg });
        });
    }

    function editWorkflowStatus(data) {
        $('#id').val(data.id);
        $('#kode').val(data.kode);
        $('#nama').val(data.nama);
        $('#urutan').val(data.urutan);
        $('#deskripsi').val(data.deskripsi);
        $('#status').val(data.status);

        $('#modal-status-title').html('<i class="fas fa-edit mr-2"></i> Edit Workflow Status');
        $('#modal-status').modal('show');
    }

    function removeWorkflowStatus(id) {
        Swal.fire({
            title: 'Hapus data?',
            text: 'Data status workflow ini akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed) {
                $('#loader-data-status').show();
                $.post('<?php echo e(route('master-workflow-status.destroy')); ?>', {
                    id: id,
                    _token: '<?php echo e(csrf_token()); ?>'
                }, function(e){
                    if(e.status == 'success') {
                        Toast.fire({ icon: 'success', title: e.message });
                        resetForm();
                        loadDataWorkflowStatus();
                    } else {
                        Toast.fire({ icon: 'error', title: e.message });
                        $('#loader-data-status').hide();
                    }
                }).fail(function(xhr){
                    $('#loader-data-status').hide();
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menghapus data.';
                    Toast.fire({ icon: 'error', title: msg });
                });
            }
        });
    }

    function resetForm() {
        $('#form-status')[0].reset();
        $('#id').val('');
        $('#status').val('1');
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/master/workflow_status.blade.php ENDPATH**/ ?>