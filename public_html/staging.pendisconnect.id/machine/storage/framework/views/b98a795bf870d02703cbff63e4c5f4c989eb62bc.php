

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <style>
        /* =========================================================
           MASTER SOP STEP - CLEAN KEMENAG STYLE
        ========================================================= */
        .master-sop-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);
            overflow: hidden;
        }

        .master-sop-card .card-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 18px;
            min-height: 58px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        /* PREMIUM BUTTON TAMBAH */
        .btn-tambah-step {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 140px;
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

        .btn-tambah-step::before {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 70%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
            transform: skewX(-20deg);
            transition: left 0.5s ease;
        }

        .btn-tambah-step:hover::before { left: 140%; }
        .btn-tambah-step:hover {
            color: #ffffff !important;
            transform: translateY(-1px);
            filter: brightness(1.04);
            box-shadow: 0 6px 14px rgba(0, 106, 55, 0.24), inset 0 1px 0 rgba(255,255,255,0.12);
        }
        .btn-tambah-step:active { transform: translateY(0); box-shadow: 0 2px 5px rgba(0, 106, 55, 0.18); }
        .btn-tambah-step:focus { outline: none !important; box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.12); }
        
        .btn-tambah-step .btn-icon {
            width: 22px; height: 22px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 5px;
            background: rgba(255,255,255,0.14);
            font-size: 11px;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .btn-tambah-step:hover .btn-icon { transform: rotate(90deg); background: rgba(255,255,255,0.20); }

        .btn-kemenag {
            background: #006a37; border-color: #006a37; color: #ffffff;
            border-radius: 6px; font-weight: 500; transition: all 0.2s ease; height: 38px;
        }
        .btn-kemenag:hover, .btn-kemenag:focus {
            background: #00552d; border-color: #00552d; color: #ffffff;
            box-shadow: 0 3px 8px rgba(0, 106, 55, 0.20);
        }

        /* TABLE */
        #data-step { width: 100% !important; border-collapse: separate; border-spacing: 0; }
        #data-step thead th {
            background: #f8faf9; color: #475569; border-top: none; border-bottom: 1px solid #dfe7e3;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em;
            padding: 11px 10px; white-space: nowrap;
        }
        #data-step tbody td { border-color: #edf1ef; padding: 10px; color: #334155; vertical-align: middle; font-size: 13px; }
        #data-step tbody tr:hover { background: #f8fcfa; }

        .step-name { color: #1e293b; font-weight: 600; line-height: 1.4; }
        .step-sop { color: #64748b; font-size: 11.5px; }
        .step-role { display: inline-block; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; border-radius: 4px; padding: 2px 6px; font-size: 11px; font-weight: 600; }
        .step-type { display: inline-block; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; border-radius: 4px; padding: 2px 6px; font-size: 10.5px; font-weight: 600; letter-spacing: 0.02em; }
        
        .status-active { display: inline-block; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; }
        .status-inactive { display: inline-block; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; }

        /* ACTION BUTTONS */
        .btn-action { width: 30px; height: 30px; padding: 0; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; }
        .btn-action-edit { color: #006a37; background: #ecfdf5; border: 1px solid #d1fae5; }
        .btn-action-edit:hover { color: #ffffff; background: #006a37; }
        .btn-action-delete { color: #dc2626; background: #fef2f2; border: 1px solid #fecaca; }
        .btn-action-delete:hover { color: #ffffff; background: #dc2626; }

        /* MODAL & FORM */
        .modal-sop-content { border: none; border-radius: 10px; overflow: hidden; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15); }
        .modal-sop-header { background: linear-gradient(135deg, #064e3b 0%, #006a37 65%, #008746 100%); color: #ffffff; border: none; padding: 14px 20px; }
        .modal-sop-header .modal-title { font-size: 15px; font-weight: 600; }
        .modal-sop-header .close { color: #ffffff; opacity: 0.8; text-shadow: none; }
        .modal-sop-header .close:hover { color: #ffffff; opacity: 1; }
        
        .sop-form-label { color: #475569; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        .sop-form-label .required { color: #dc2626; }
        .sop-form-control { border: 1px solid #dfe5e2; border-radius: 6px; font-size: 13px; color: #334155; transition: all 0.2s ease; }
        .sop-form-control:focus { border-color: #006a37; box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.10); }
        textarea.sop-form-control { resize: vertical; }

        .form-section { background: #f8faf9; border: 1px solid #e5ebe8; border-radius: 7px; padding: 12px 14px; margin-bottom: 16px; }
        .form-section-title { color: #064e3b; font-size: 12px; font-weight: 700; margin-bottom: 12px; display: flex; align-items: center; gap: 7px; }
        .form-section-title i { color: #006a37; }
        .modal-sop-footer { background: #f8faf9; border-top: 1px solid #e5ebe8; padding: 12px 20px; }

        /* DATATABLES */
        .dataTables_wrapper .dataTables_filter input { border: 1px solid #dfe5e2; border-radius: 6px; padding: 5px 9px; outline: none; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #006a37; box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.08); }
        .dataTables_wrapper .dataTables_length select { border: 1px solid #dfe5e2; border-radius: 6px; outline: none; }
        .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { color: #64748b; font-size: 12px; }
        .dataTables_wrapper .pagination .page-link { color: #006a37; border-color: #e2e8f0; }
        .dataTables_wrapper .pagination .page-item.active .page-link { background: #006a37; border-color: #006a37; color: #ffffff; }

        #loader-data-step { border-radius: 10px; background: rgba(255, 255, 255, 0.75); z-index: 10; }
        #loader-data-step i { color: #006a37 !important; }

        .master-sop-breadcrumb a { color: #64748b; }
        .master-sop-breadcrumb .active { color: #006a37; }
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
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0 master-sop-breadcrumb">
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
                    <div class="card master-sop-card">
                        
                        <div class="overlay" id="loader-data-step" style="display: none;">
                            <i class="fas fa-2x fa-spinner fa-spin"></i>
                        </div>

                        <div class="card-header">
                            <button type="button" class="btn btn-tambah-step" onclick="openCreateModal()">
                                <span class="btn-icon"><i class="fas fa-plus"></i></span>
                                <span>Tambah Step</span>
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-step" class="table table-hover text-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 45px;">Urutan</th>
                                            <th>Informasi SOP</th>
                                            <th>Role Pelaksana</th>
                                            <th>Kegiatan</th>
                                            <th class="text-center">Waktu (Mnt)</th>
                                            <th class="text-center">Status</th>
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
     MODAL FORM MASTER STEP SOP
========================================================= -->
<div class="modal fade" id="modal-step" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content modal-sop-content">
            
            <div class="modal-header modal-sop-header">
                <h5 class="modal-title" id="modal-step-title">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Master Step SOP
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="resetForm()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <form id="form-step">
                    <input type="hidden" id="id" name="id">

                    <!-- INFORMASI UTAMA -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-info-circle"></i> Informasi Utama Tahapan
                        </div>
                        <div class="row">
                            <div class="col-md-9 form-group">
                                <label for="master_sop_id" class="sop-form-label">Induk SOP <span class="required">*</span></label>
                                <select class="form-control form-control-sm sop-form-control" id="master_sop_id" name="master_sop_id">
                                    <option value="" disabled selected>-- Pilih SOP Terkait --</option>
                                    <?php $__currentLoopData = $master_sop; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sop->id); ?>"><?php echo e($sop->nama_sop); ?> (<?php echo e($sop->nomor_sop); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="urutan" class="sop-form-label">No. Urutan</label>
                                <input type="number" min="1" class="form-control form-control-sm sop-form-control" id="urutan" name="urutan" placeholder="1">
                            </div>
                            
                            <div class="col-md-6 form-group">
                                <label for="role" class="sop-form-label">Role Pelaksana <span class="required">*</span></label>
                                <select class="form-control form-control-sm sop-form-control" id="role" name="role">
                                    <option value="" disabled selected>-- Pilih Role Pelaksana --</option>
                                    <?php $__currentLoopData = $menu_groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($mg->nama); ?>"><?php echo e($mg->nama); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="tipe_step" class="sop-form-label">Tipe Step</label>
                                <select class="form-control form-control-sm sop-form-control" id="tipe_step" name="tipe_step">
                                    <option value="NORMAL">NORMAL</option>
                                    <option value="GATE_VERIFIKASI">GATE_VERIFIKASI</option>
                                    <option value="GATE_PERSETUJUAN">GATE_PERSETUJUAN</option>
                                    <option value="FINAL_SAH">FINAL_SAH</option>
                                    <option value="SELESAI">SELESAI</option>
                                </select>
                            </div>

                            <div class="col-md-12 form-group mb-0">
                                <label for="kegiatan" class="sop-form-label">Deskripsi Kegiatan <span class="required">*</span></label>
                                <textarea class="form-control form-control-sm sop-form-control" id="kegiatan" name="kegiatan" rows="2" placeholder="Jelaskan aktivitas pada tahapan ini..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- KELENGKAPAN & OUTPUT -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-box-open"></i> Kelengkapan & Output
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="kelengkapan" class="sop-form-label">Kelengkapan Syarat</label>
                                <textarea class="form-control form-control-sm sop-form-control" id="kelengkapan" name="kelengkapan" rows="2" placeholder="Dokumen atau syarat yang diperlukan"></textarea>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="output" class="sop-form-label">Output Kegiatan</label>
                                <textarea class="form-control form-control-sm sop-form-control" id="output" name="output" rows="2" placeholder="Hasil dari tahapan ini"></textarea>
                            </div>
                            <div class="col-md-4 form-group mb-0">
                                <label for="waktu_menit" class="sop-form-label">Baku Waktu (Menit)</label>
                                <input type="number" min="0" class="form-control form-control-sm sop-form-control" id="waktu_menit" name="waktu_menit" placeholder="0">
                            </div>
                            <div class="col-md-4 form-group mb-0">
                                <label for="keterangan" class="sop-form-label">Keterangan Tambahan</label>
                                <input type="text" class="form-control form-control-sm sop-form-control" id="keterangan" name="keterangan" placeholder="...">
                            </div>
                            <div class="col-md-4 form-group mb-0">
                                <label for="status" class="sop-form-label">Status</label>
                                <select class="form-control form-control-sm sop-form-control" id="status" name="status">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer modal-sop-footer">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal" onclick="resetForm()">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button type="button" class="btn btn-kemenag btn-sm px-4" onclick="submitStepSop()">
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
        loadDataStepSop();
    });

    function openCreateModal() {
        resetForm();
        $('#modal-step-title').html('<i class="fas fa-plus-circle mr-2"></i> Tambah Master Step SOP');
        $('#modal-step').modal('show');
    }

    function loadDataStepSop() {
        $('#loader-data-step').show();

        $.post('<?php echo e(route('master-sop.step-data')); ?>', {
            _token: '<?php echo e(csrf_token()); ?>'
        }, function(e){
            $("#data-step").DataTable().destroy();

            $("#data-step").DataTable({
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
                        data: 'nama_sop', className: "align-middle",
                        render: function(data, type, row) {
                            return '<div class="step-name">' + (data ?? '-') + '</div><div class="step-sop">' + (row.nomor_sop ?? '-') + '</div>';
                        }
                    },
                    { 
                        data: 'role', className: "align-middle",
                        render: function(data) {
                            return '<span class="step-role">' + (data ?? '-') + '</span>';
                        }
                    },
                    { 
                        data: 'kegiatan', className: "align-middle",
                        render: function(data, type, row) {
                            let tipeHtml = row.tipe_step ? '<div class="mt-1"><span class="step-type">' + row.tipe_step + '</span></div>' : '';
                            return '<div>' + (data ?? '-') + '</div>' + tipeHtml;
                        }
                    },
                    { 
                        data: 'waktu_menit', className: "text-center align-middle",
                        render: function(data) {
                            return data ? data + ' <small class="text-muted">mnt</small>' : '-';
                        }
                    },
                    { data: 'status_style', className: "text-center align-middle" },
                    { data: 'btn', className: "text-center align-middle" }
                ],
                buttons: ["csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo("#data-step_wrapper .col-md-6:eq(0)");

            $('#loader-data-step').hide();
        });
    }

    function submitStepSop() {
        $('#loader-data-step').show();

        var data = {
            id: $('#id').val(),
            master_sop_id: $('#master_sop_id').val(),
            urutan: $('#urutan').val(),
            role: $('#role').val(),
            kegiatan: $('#kegiatan').val(),
            kelengkapan: $('#kelengkapan').val(),
            waktu_menit: $('#waktu_menit').val(),
            output: $('#output').val(),
            tipe_step: $('#tipe_step').val(),
            keterangan: $('#keterangan').val(),
            deskripsi: '', // Bisa ditambahkan input-nya jika diperlukan
            status: $('#status').val(),
            _token: '<?php echo e(csrf_token()); ?>'
        };

        if(!data.master_sop_id || !data.role || !data.kegiatan) {
            $('#loader-data-step').hide();
            Toast.fire({ icon: 'warning', title: 'SOP, Role, dan Kegiatan wajib diisi!' });
            return;
        }

        $.post('<?php echo e(route('master-sop.step-submit')); ?>', data, function(e){
            if(e.status == 'success') {
                Toast.fire({ icon: 'success', title: e.message });
                $('#modal-step').modal('hide');
                resetForm();
                loadDataStepSop();
            } else {
                Toast.fire({ icon: 'error', title: e.message });
                $('#loader-data-step').hide();
            }
        }).fail(function(xhr){
            $('#loader-data-step').hide();
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menyimpan data.';
            Toast.fire({ icon: 'error', title: msg });
        });
    }

    function editStepSop(data) {
        $('#id').val(data.id);
        $('#master_sop_id').val(data.master_sop_id);
        $('#urutan').val(data.urutan);
        $('#role').val(data.role);
        $('#kegiatan').val(data.kegiatan);
        $('#kelengkapan').val(data.kelengkapan);
        $('#waktu_menit').val(data.waktu_menit);
        $('#output').val(data.output);
        $('#tipe_step').val(data.tipe_step);
        $('#keterangan').val(data.keterangan);
        $('#status').val(data.status);

        $('#modal-step-title').html('<i class="fas fa-edit mr-2"></i> Edit Master Step SOP');
        $('#modal-step').modal('show');
    }

    function removeStepSop(id) {
        Swal.fire({
            title: 'Hapus data?',
            text: 'Data tahapan ini akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed) {
                $('#loader-data-step').show();
                $.post('<?php echo e(route('master-sop.step-destroy')); ?>', {
                    id: id,
                    _token: '<?php echo e(csrf_token()); ?>'
                }, function(e){
                    if(e.status == 'success') {
                        Toast.fire({ icon: 'success', title: e.message });
                        resetForm();
                        loadDataStepSop();
                    } else {
                        Toast.fire({ icon: 'error', title: e.message });
                        $('#loader-data-step').hide();
                    }
                }).fail(function(xhr){
                    $('#loader-data-step').hide();
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menghapus data.';
                    Toast.fire({ icon: 'error', title: msg });
                });
            }
        });
    }

    function resetForm() {
        $('#form-step')[0].reset();
        $('#id').val('');
        $('#master_sop_id').val('');
        $('#status').val('1');
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/master/sop_step.blade.php ENDPATH**/ ?>