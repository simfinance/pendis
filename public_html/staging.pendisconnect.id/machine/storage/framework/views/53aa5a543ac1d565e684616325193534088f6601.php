

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

    <style>
        /* =========================================================
           MASTER TEMPLATE DOKUMEN - CLEAN KEMENAG STYLE
        ========================================================= */
        .master-tpl-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);
            overflow: hidden;
        }

        .master-tpl-card .card-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 18px;
            min-height: 58px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        /* PREMIUM BUTTON TAMBAH */
        .btn-tambah-tpl {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 165px;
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

        .btn-tambah-tpl::before {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 70%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
            transform: skewX(-20deg);
            transition: left 0.5s ease;
        }

        .btn-tambah-tpl:hover::before { left: 140%; }
        .btn-tambah-tpl:hover {
            color: #ffffff !important;
            transform: translateY(-1px);
            filter: brightness(1.04);
            box-shadow: 0 6px 14px rgba(0, 106, 55, 0.24), inset 0 1px 0 rgba(255,255,255,0.12);
        }
        .btn-tambah-tpl:active { transform: translateY(0); box-shadow: 0 2px 5px rgba(0, 106, 55, 0.18); }
        .btn-tambah-tpl:focus { outline: none !important; box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.12); }
        
        .btn-tambah-tpl .btn-icon {
            width: 22px; height: 22px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 5px;
            background: rgba(255,255,255,0.14);
            font-size: 11px;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .btn-tambah-tpl:hover .btn-icon { transform: rotate(90deg); background: rgba(255,255,255,0.20); }

        .btn-kemenag {
            background: #006a37; border-color: #006a37; color: #ffffff;
            border-radius: 6px; font-weight: 500; transition: all 0.2s ease; height: 38px;
        }
        .btn-kemenag:hover, .btn-kemenag:focus {
            background: #00552d; border-color: #00552d; color: #ffffff;
            box-shadow: 0 3px 8px rgba(0, 106, 55, 0.20);
        }

        /* TABLE */
        #data-tpl-dokumen { width: 100% !important; border-collapse: separate; border-spacing: 0; }
        #data-tpl-dokumen thead th {
            background: #f8faf9; color: #475569; border-top: none; border-bottom: 1px solid #dfe7e3;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em;
            padding: 11px 10px; white-space: nowrap;
        }
        #data-tpl-dokumen tbody td { border-color: #edf1ef; padding: 10px; color: #334155; vertical-align: middle; font-size: 13px; }
        #data-tpl-dokumen tbody tr:hover { background: #f8fcfa; }

        .tpl-name { color: #1e293b; font-weight: 600; line-height: 1.4; }
        .tpl-sop { color: #64748b; font-size: 11.5px; }
        .tpl-badge { display: inline-block; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; border-radius: 4px; padding: 2px 6px; font-size: 11px; font-weight: 600; }
        
        .status-active { display: inline-block; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; }
        .status-inactive { display: inline-block; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 600; }

        /* ACTION BUTTONS */
        .btn-action { width: 30px; height: 30px; padding: 0; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; }
        .btn-action-download { color: #0284c7; background: #f0f9ff; border: 1px solid #bae6fd; }
        .btn-action-download:hover { color: #ffffff; background: #0284c7; }
        .btn-action-edit { color: #006a37; background: #ecfdf5; border: 1px solid #d1fae5; }
        .btn-action-edit:hover { color: #ffffff; background: #006a37; }
        .btn-action-delete { color: #dc2626; background: #fef2f2; border: 1px solid #fecaca; }
        .btn-action-delete:hover { color: #ffffff; background: #dc2626; }

        /* MODAL & FORM */
        .modal-tpl-content { border: none; border-radius: 10px; overflow: hidden; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15); }
        .modal-tpl-header { background: linear-gradient(135deg, #064e3b 0%, #006a37 65%, #008746 100%); color: #ffffff; border: none; padding: 14px 20px; }
        .modal-tpl-header .modal-title { font-size: 15px; font-weight: 600; }
        .modal-tpl-header .close { color: #ffffff; opacity: 0.8; text-shadow: none; }
        .modal-tpl-header .close:hover { color: #ffffff; opacity: 1; }
        
        .tpl-form-label { color: #475569; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
        .tpl-form-label .required { color: #dc2626; }
        .tpl-form-control { border: 1px solid #dfe5e2; border-radius: 6px; font-size: 13px; color: #334155; transition: all 0.2s ease; }
        .tpl-form-control:focus { border-color: #006a37; box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.10); }
        textarea.tpl-form-control { resize: vertical; }

        .form-section { background: #f8faf9; border: 1px solid #e5ebe8; border-radius: 7px; padding: 12px 14px; margin-bottom: 16px; }
        .form-section-title { color: #064e3b; font-size: 12px; font-weight: 700; margin-bottom: 12px; display: flex; align-items: center; gap: 7px; }
        .form-section-title i { color: #006a37; }
        .modal-tpl-footer { background: #f8faf9; border-top: 1px solid #e5ebe8; padding: 12px 20px; }

        /* DATATABLES */
        .dataTables_wrapper .dataTables_filter input { border: 1px solid #dfe5e2; border-radius: 6px; padding: 5px 9px; outline: none; }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #006a37; box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.08); }
        .dataTables_wrapper .dataTables_length select { border: 1px solid #dfe5e2; border-radius: 6px; outline: none; }
        .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { color: #64748b; font-size: 12px; }
        .dataTables_wrapper .pagination .page-link { color: #006a37; border-color: #e2e8f0; }
        .dataTables_wrapper .pagination .page-item.active .page-link { background: #006a37; border-color: #006a37; color: #ffffff; }

        #loader-data-tpl { border-radius: 10px; background: rgba(255, 255, 255, 0.75); z-index: 10; }
        #loader-data-tpl i { color: #006a37 !important; }

        .master-tpl-breadcrumb a { color: #64748b; }
        .master-tpl-breadcrumb .active { color: #006a37; }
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
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0 master-tpl-breadcrumb">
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
                    <div class="card master-tpl-card">
                        
                        <div class="overlay" id="loader-data-tpl" style="display: none;">
                            <i class="fas fa-2x fa-spinner fa-spin"></i>
                        </div>

                        <div class="card-header">
                            <button type="button" class="btn btn-tambah-tpl" onclick="openCreateModal()">
                                <span class="btn-icon"><i class="fas fa-plus"></i></span>
                                <span>Tambah Template</span>
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="data-tpl-dokumen" class="table table-hover text-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 45px;">Urutan</th>
                                            <th>Informasi SOP</th>
                                            <th>Nama Template</th>
                                            <th>Jenis Output</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center" style="width: 130px;">Aksi</th>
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
     MODAL FORM MASTER TEMPLATE DOKUMEN
========================================================= -->
<div class="modal fade" id="modal-tpl" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content modal-tpl-content">
            
            <div class="modal-header modal-tpl-header">
                <h5 class="modal-title" id="modal-tpl-title">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Template Dokumen
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="resetForm()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">
                <form id="form-tpl" enctype="multipart/form-data">
                    <input type="hidden" id="id" name="id">

                    <!-- INFORMASI UTAMA -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-file-alt"></i> Informasi Utama Template
                        </div>
                        <div class="row">
                            <div class="col-md-9 form-group">
                                <label for="master_sop_id" class="tpl-form-label">Induk SOP <span class="required">*</span></label>
                                <select class="form-control form-control-sm tpl-form-control" id="master_sop_id" name="master_sop_id">
                                    <option value="" disabled selected>-- Pilih SOP Terkait --</option>
                                    <?php $__currentLoopData = $master_sop; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sop->id); ?>"><?php echo e($sop->nama_sop); ?> (<?php echo e($sop->nomor_sop); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="urutan" class="tpl-form-label">No. Urutan</label>
                                <input type="number" min="1" class="form-control form-control-sm tpl-form-control" id="urutan" name="urutan" placeholder="1">
                            </div>
                            
                            <div class="col-md-4 form-group">
                                <label for="kode" class="tpl-form-label">Kode Template</label>
                                <input type="text" class="form-control form-control-sm tpl-form-control" id="kode" name="kode" placeholder="Misal: TPL-01">
                            </div>

                            <div class="col-md-8 form-group">
                                <label for="nama_template" class="tpl-form-label">Nama Template <span class="required">*</span></label>
                                <input type="text" class="form-control form-control-sm tpl-form-control" id="nama_template" name="nama_template" placeholder="Contoh: Template Surat Keputusan">
                            </div>

                            <div class="col-md-12 form-group mb-0">
                                <label for="jenis_output" class="tpl-form-label">Jenis Output</label>
                                <input type="text" class="form-control form-control-sm tpl-form-control" id="jenis_output" name="jenis_output" placeholder="Contoh: Dokumen Digital, Surat Cetak">
                            </div>
                        </div>
                    </div>

                    <!-- PENGATURAN FILE & KETERANGAN -->
                    <div class="form-section mb-0">
                        <div class="form-section-title">
                            <i class="fas fa-cloud-upload-alt"></i> Upload File & Keterangan
                        </div>
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label for="file_template" class="tpl-form-label">Upload File Template</label>
                                <input type="file" class="form-control-file" id="file_template" name="file_template" style="font-size: 13px;">
                                <small id="current_file_info" class="form-text text-info mt-1" style="display:none; font-weight: 500;"></small>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="format_file" class="tpl-form-label">Format File Template</label>
                                <input type="text" class="form-control form-control-sm tpl-form-control" id="format_file" name="format_file" placeholder="Misal: docx, xlsx, pdf">
                            </div>
                            
                            <div class="col-md-12 form-group">
                                <label for="keterangan" class="tpl-form-label">Keterangan Singkat</label>
                                <input type="text" class="form-control form-control-sm tpl-form-control" id="keterangan" name="keterangan" placeholder="Keterangan singkat (Opsional)">
                            </div>
                            
                            <div class="col-md-12 form-group">
                                <label for="deskripsi" class="tpl-form-label">Deskripsi Lengkap</label>
                                <textarea class="form-control form-control-sm tpl-form-control" id="deskripsi" name="deskripsi" rows="2" placeholder="Penjelasan lengkap mengenai penggunaan template ini..."></textarea>
                            </div>

                            <div class="col-md-12 form-group mb-0">
                                <label for="status" class="tpl-form-label">Status Keaktifan</label>
                                <select class="form-control form-control-sm tpl-form-control" id="status" name="status">
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer modal-tpl-footer">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal" onclick="resetForm()">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button type="button" class="btn btn-kemenag btn-sm px-4" onclick="submitTemplateDokumen()">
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
        loadDataTemplateDokumen();
    });

    function openCreateModal() {
        resetForm();
        $('#modal-tpl-title').html('<i class="fas fa-plus-circle mr-2"></i> Tambah Template Dokumen');
        $('#modal-tpl').modal('show');
    }

    function loadDataTemplateDokumen() {
        $('#loader-data-tpl').show();

        $.post('<?php echo e(route('master-template-dokumen.data')); ?>', {
            _token: '<?php echo e(csrf_token()); ?>'
        }, function(e){
            $("#data-tpl-dokumen").DataTable().destroy();

            $("#data-tpl-dokumen").DataTable({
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
                            return '<div class="tpl-name">' + (data ?? '-') + '</div><div class="tpl-sop">' + (row.nomor_sop ?? '-') + '</div>';
                        }
                    },
                    { 
                        data: 'nama_template', className: "align-middle",
                        render: function(data, type, row) {
                            let formatHtml = row.format_file ? '<div class="mt-1"><span class="tpl-badge">' + row.format_file + '</span></div>' : '';
                            return '<div>' + (data ?? '-') + '</div>' + formatHtml;
                        }
                    },
                    { 
                        data: 'jenis_output', className: "align-middle",
                        render: function(data) {
                            return data ? data : '<span class="text-muted">-</span>';
                        }
                    },
                    { data: 'status_style', className: "text-center align-middle" },
                    { 
                        data: null, className: "text-center align-middle",
                        render: function(data, type, row) {
                            // Men-generate string JSON yang aman untuk diletakkan di onClick
                            let jsonValue = JSON.stringify(row).replace(/'/g, "&apos;").replace(/"/g, "&quot;");
                            
                            // Tombol Download
                            let downloadBtn = '';
                            if (row.path_file) {
                                // Akan memanggil route download di controller
                                let url = '<?php echo e(route("master-template-dokumen.download", ":id")); ?>'.replace(':id', row.id);
                                downloadBtn = '<a href="' + url + '" class="btn btn-action btn-action-download mr-1" title="Download File"><i class="fas fa-download"></i></a>';
                            }

                            // Tombol Edit
                            let editBtn = '<button type="button" class="btn btn-action btn-action-edit mr-1" onclick="editTemplateDokumen(' + jsonValue + ')" title="Edit"><i class="fas fa-edit"></i></button>';
                            
                            // Tombol Hapus
                            let deleteBtn = '<button type="button" class="btn btn-action btn-action-delete" onclick="removeTemplateDokumen(\'' + row.id + '\')" title="Hapus"><i class="fas fa-trash-alt"></i></button>';

                            return '<div class="d-flex justify-content-center">' + downloadBtn + editBtn + deleteBtn + '</div>';
                        }
                    }
                ],
                buttons: ["csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo("#data-tpl-dokumen_wrapper .col-md-6:eq(0)");

            $('#loader-data-tpl').hide();
        });
    }

    function submitTemplateDokumen() {
        // Menggunakan FormData karena terdapat input file
        var formData = new FormData($('#form-tpl')[0]);
        formData.append('_token', '<?php echo e(csrf_token()); ?>');

        if(!$('#master_sop_id').val() || !$('#nama_template').val()) {
            Toast.fire({ icon: 'warning', title: 'SOP Terkait dan Nama Template wajib diisi!' });
            return;
        }
        
        $('#loader-data-tpl').show();

        $.ajax({
            url: '<?php echo e(route('master-template-dokumen.submit')); ?>',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(e) {
                if(e.status == 'success') {
                    Toast.fire({ icon: 'success', title: e.message });
                    $('#modal-tpl').modal('hide');
                    resetForm();
                    loadDataTemplateDokumen();
                } else {
                    Toast.fire({ icon: 'error', title: e.message });
                    $('#loader-data-tpl').hide();
                }
            },
            error: function(xhr) {
                $('#loader-data-tpl').hide();
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menyimpan data.';
                Toast.fire({ icon: 'error', title: msg });
            }
        });
    }

    function editTemplateDokumen(data) {
        $('#id').val(data.id);
        $('#master_sop_id').val(data.master_sop_id);
        $('#kode').val(data.kode);
        $('#nama_template').val(data.nama_template);
        $('#jenis_output').val(data.jenis_output);
        $('#format_file').val(data.format_file);
        $('#keterangan').val(data.keterangan);
        $('#urutan').val(data.urutan);
        $('#deskripsi').val(data.deskripsi);
        $('#status').val(data.status);

        // Reset input file dan tampilkan informasi file lama (jika ada)
        $('#file_template').val('');
        if (data.path_file) {
            let fileName = data.nama_file ? data.nama_file : 'Dokumen terlampir';
            $('#current_file_info').html('<i class="fas fa-file-alt mr-1"></i> File saat ini: <strong>' + fileName + '</strong>').show();
        } else {
            $('#current_file_info').hide();
        }

        $('#modal-tpl-title').html('<i class="fas fa-edit mr-2"></i> Edit Template Dokumen');
        $('#modal-tpl').modal('show');
    }

    function removeTemplateDokumen(id) {
        Swal.fire({
            title: 'Hapus data?',
            text: 'Data template dokumen ini akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed) {
                $('#loader-data-tpl').show();
                $.post('<?php echo e(route('master-template-dokumen.destroy')); ?>', {
                    id: id,
                    _token: '<?php echo e(csrf_token()); ?>'
                }, function(e){
                    if(e.status == 'success') {
                        Toast.fire({ icon: 'success', title: e.message });
                        resetForm();
                        loadDataTemplateDokumen();
                    } else {
                        Toast.fire({ icon: 'error', title: e.message });
                        $('#loader-data-tpl').hide();
                    }
                }).fail(function(xhr){
                    $('#loader-data-tpl').hide();
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan saat menghapus data.';
                    Toast.fire({ icon: 'error', title: msg });
                });
            }
        });
    }

    function resetForm() {
        $('#form-tpl')[0].reset();
        $('#id').val('');
        $('#master_sop_id').val('');
        $('#status').val('1');
        $('#current_file_info').hide().html('');
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/master/template_dokumen.blade.php ENDPATH**/ ?>