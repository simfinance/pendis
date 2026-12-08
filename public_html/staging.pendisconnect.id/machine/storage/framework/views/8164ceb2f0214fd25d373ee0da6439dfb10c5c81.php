

<?php $__env->startSection('header'); ?>
    <!-- Select2 -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

    <style>
        /* =========================================================
           SUBMISSION WIZARD - CLEAN KEMENAG STYLE
        ========================================================= */
        .submission-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            background: #ffffff;
        }

        .submission-header {
            background: linear-gradient(135deg, #064e3b 0%, #006a37 65%, #008746 100%);
            color: #ffffff;
            padding: 20px 25px;
            border-bottom: none;
        }

        .submission-header h3 {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .submission-body { padding: 30px 40px; }

        /* WIZARD STEPS */
        .wizard-container { margin-bottom: 40px; position: relative; }
        .wizard-steps { display: flex; justify-content: space-between; position: relative; }
        .wizard-steps::before {
            content: ""; position: absolute; top: 20px; left: 50px; right: 50px;
            height: 3px; background: #e2e8f0; z-index: 1;
        }
        .wizard-progress {
            position: absolute; top: 20px; left: 50px; width: 0%; height: 3px;
            background: #006a37; z-index: 2; transition: width 0.4s ease;
        }
        .wizard-step { position: relative; z-index: 3; text-align: center; width: 33.33%; }
        .wizard-step-icon {
            width: 44px; height: 44px; border-radius: 50%; background: #f8fafc;
            border: 3px solid #e2e8f0; color: #64748b; line-height: 38px;
            margin: 0 auto 10px; font-size: 16px; font-weight: 700; transition: all 0.3s ease;
        }
        
        .wizard-step.active .wizard-step-icon {
            background: #006a37; border-color: #006a37; color: #ffffff;
            box-shadow: 0 0 0 5px rgba(0, 106, 55, 0.15);
        }
        .wizard-step.completed .wizard-step-icon {
            background: #ecfdf5; border-color: #006a37; color: #006a37;
        }

        .wizard-step-label { font-size: 13px; font-weight: 600; color: #64748b; transition: color 0.3s; }
        .wizard-step.active .wizard-step-label { color: #006a37; }

        /* FORM SECTIONS */
        .wizard-content { display: none; animation: fadeIn 0.4s ease-in-out; }
        .wizard-content.active { display: block; }
        @keyframes  fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-section-title {
            color: #064e3b; font-size: 15px; font-weight: 700; margin-bottom: 20px;
            padding-bottom: 10px; border-bottom: 1px dashed #cbd5e1; display: flex;
            align-items: center; gap: 8px;
        }
        .form-section-title i { color: #006a37; }

        /* FORM CONTROLS */
        .sub-form-label { color: #334155; font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block; }
        .sub-form-label .required { color: #dc2626; }
        .sub-form-control {
            border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;
            padding: 10px 15px; transition: all 0.2s ease; height: auto;
        }
        .sub-form-control:focus { border-color: #006a37; box-shadow: 0 0 0 3px rgba(0, 106, 55, 0.10); outline: none; }

        /* UPLOAD BOX */
        .upload-box {
            border: 2px dashed #cbd5e1; border-radius: 10px; padding: 20px; text-align: center;
            background: #f8fafc; transition: all 0.2s ease; position: relative;
        }
        .upload-box:hover { border-color: #006a37; background: #f0fdf4; }
        .upload-box i { font-size: 30px; color: #94a3b8; margin-bottom: 10px; }
        .upload-box input[type="file"] { display: block; margin: 10px auto 0; font-size: 12px; width: 100%; }

        /* FOOTER BUTTONS */
        .submission-footer {
            padding: 20px 40px; background: #f8fafc; border-top: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
        }

        .btn-kemenag-outline {
            color: #006a37; background: transparent; border: 1px solid #006a37;
            border-radius: 6px; font-weight: 600; padding: 8px 20px; transition: all 0.2s;
        }
        .btn-kemenag-outline:hover { background: #f0fdf4; color: #064e3b; }

        .btn-kemenag-primary {
            background: #006a37; border: 1px solid #006a37; color: #ffffff;
            border-radius: 6px; font-weight: 600; padding: 8px 24px;
            box-shadow: 0 4px 10px rgba(0, 106, 55, 0.2); transition: all 0.2s;
        }
        .btn-kemenag-primary:hover {
            background: #00552d; box-shadow: 0 6px 14px rgba(0, 106, 55, 0.3); transform: translateY(-1px);
        }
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
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="#" style="color: #64748b;">Workflow</a></li>
                        <li class="breadcrumb-item active" style="color: #006a37;">Buat Pengajuan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            
            <div class="card submission-card">
                <div class="submission-header">
                    <h3><i class="fas fa-paper-plane"></i> Form Pengajuan Layanan</h3>
                </div>

                <div class="submission-body">
                    
                    <!-- WIZARD INDICATOR -->
                    <div class="wizard-container">
                        <div class="wizard-steps">
                            <div class="wizard-progress" id="wizard-progress"></div>
                            
                            <div class="wizard-step active" id="step-indicator-1">
                                <div class="wizard-step-icon">1</div>
                                <div class="wizard-step-label">Informasi Utama</div>
                            </div>
                            
                            <div class="wizard-step" id="step-indicator-2">
                                <div class="wizard-step-icon">2</div>
                                <div class="wizard-step-label">Detail Spesifik</div>
                            </div>
                            
                            <div class="wizard-step" id="step-indicator-3">
                                <div class="wizard-step-icon">3</div>
                                <div class="wizard-step-label">Upload Dokumen</div>
                            </div>
                        </div>
                    </div>

                    <!-- FORM START -->
                    <form id="form-submission" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        
                        <!-- STEP 1: INFORMASI LAYANAN -->
                        <div class="wizard-content active" id="step-content-1">
                            <div class="form-section-title">
                                <i class="fas fa-info-circle"></i> Data Utama Pengajuan
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="sub-form-label">Master Layanan <span class="required">*</span></label>
                                    <select class="form-control sub-form-control select2" name="master_layanan_id" id="master_layanan_id">
                                        <option value="" selected disabled>-- Pilih Layanan --</option>
                                        <?php $__currentLoopData = $layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($lay->id); ?>"><?php echo e($lay->nama_layanan); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 form-group">
                                    <label class="sub-form-label">Standar Operasional Prosedur (SOP) <span class="required">*</span></label>
                                    <select class="form-control sub-form-control select2" name="master_sop_id" id="master_sop_id" onchange="loadDokumenSyarat()">
                                        <option value="" selected disabled>-- Pilih SOP Terkait --</option>
                                        <?php $__currentLoopData = $masterSop; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($sop->id); ?>"> <?php echo e($sop->nama_sop); ?> [<?php echo e($sop->nomor_sop); ?>]</option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col-md-12 form-group">
                                    <label class="sub-form-label">Unit Kerja Pengusul <span class="required">*</span></label>
                                    <select class="form-control sub-form-control select2" name="master_unit_kerja_id" id="master_unit_kerja_id">
                                        <option value="" selected disabled>-- Pilih Unit Kerja --</option>
                                        <?php $__currentLoopData = $unitKerja; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <!-- Menyesuaikan field menjadi $unit->nama -->
                                            <option value="<?php echo e($unit->id); ?>"><?php echo e($unit->nama); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col-md-12 form-group mb-0">
                                    <label class="sub-form-label">Deskripsi / Catatan Pengajuan</label>
                                    <textarea class="form-control sub-form-control" name="deskripsi" rows="3" placeholder="Tambahkan catatan singkat (Opsional)..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: DETAIL SPESIFIK -->
                        <div class="wizard-content" id="step-content-2">
                            <div class="form-section-title">
                                <i class="fas fa-list-alt"></i> Detail Spesifik Layanan
                            </div>
                            
                            <div class="alert alert-light mb-4" style="border: 1px solid #cbd5e1; background: #f8fafc; color: #475569; font-size: 13px;">
                                <i class="fas fa-exclamation-circle text-info mr-2"></i> Lengkapi data di bawah ini sesuai dengan SOP yang Anda pilih. Kosongkan parameter yang tidak relevan dengan layanan Anda.
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="sub-form-label">Nama Pegawai (Khusus Mutasi/SDM)</label>
                                    <input type="text" class="form-control sub-form-control" name="nama_pegawai" placeholder="Nama lengkap pegawai">
                                </div>
                                
                                <div class="col-md-6 form-group">
                                    <label class="sub-form-label">Jabatan Fungsional</label>
                                    <input type="text" class="form-control sub-form-control" name="jabatan_fungsional" placeholder="Misal: Penerjemah Ahli Muda">
                                </div>

                                <div class="col-md-12 form-group">
                                    <label class="sub-form-label">Unit Struktur Usulan (PTKIN Org)</label>
                                    <input type="text" class="form-control sub-form-control" name="unit_struktur_usulan" placeholder="Struktur usulan baru">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="sub-form-label">Nama Mitra Kerja Sama (Khusus MoU)</label>
                                    <input type="text" class="form-control sub-form-control" name="nama_mitra_kerja_sama" placeholder="Nama instansi mitra">
                                </div>
                                
                                <div class="col-md-6 form-group mb-0">
                                    <label class="sub-form-label">Nama Mitra Sasaran</label>
                                    <input type="text" class="form-control sub-form-control" name="nama_mitra_sasaran" placeholder="Target/Sasaran kerja sama">
                                </div>
                            </div>
                        </div>

                        <!-- STEP 3: UPLOAD DOKUMEN -->
                        <div class="wizard-content" id="step-content-3">
                            <div class="form-section-title">
                                <i class="fas fa-file-upload"></i> Unggah Dokumen Persyaratan
                            </div>
                            
                            <p class="text-muted" style="font-size: 13px; margin-bottom: 20px;">
                                Daftar dokumen di bawah ini disesuaikan dengan SOP yang Anda pilih pada langkah pertama.
                            </p>

                            <!-- Area dinamis yang di-generate via AJAX -->
                            <div class="row" id="dokumen-area">
                                <div class="col-12 text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-file-alt fa-3x mb-3 opacity-50"></i>
                                        <p>Silakan pilih SOP pada Langkah 1 terlebih dahulu untuk memuat daftar dokumen persyaratan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </form>
                </div>

                <!-- FOOTER / NAVIGATION -->
                <div class="submission-footer">
                    <button type="button" class="btn btn-kemenag-outline" id="btn-prev" style="display: none;" onclick="changeStep(-1)">
                        <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                    </button>
                    
                    <div id="btn-spacer"></div>

                    <button type="button" class="btn btn-kemenag-primary" id="btn-next" onclick="changeStep(1)">
                        Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                    </button>
                    
                    <button type="button" class="btn btn-kemenag-primary" id="btn-submit" style="display: none;" onclick="submitPengajuan()">
                        <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>
    <!-- Select2 JS -->
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/select2/js/select2.full.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
    var currentStep = 1;
    var totalSteps = 3;

    $(function() {
        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
        updateWizardUI();
    });

    /**
     * AJAX Load SOP berdasarkan Layanan
     */
    function loadSop() {
        var layananId = $('#master_layanan_id').val();
        $('#master_sop_id').html('<option value="" selected disabled>Sedang Memuat...</option>');
        
        $.get('<?php echo e(route("submission.get-sop")); ?>', { layanan_id: layananId }, function(data) {
            var options = '<option value="" selected disabled>-- Pilih SOP Terkait --</option>';
            data.forEach(function(item) {
                options += '<option value="' + item.id + '">' + item.nama_sop + '</option>';
            });
            $('#master_sop_id').html(options);
            
            // Reset dokumen area
            $('#dokumen-area').html('<div class="col-12 text-center text-muted py-4"><i class="fas fa-file-alt fa-2x mb-2 opacity-50"></i><p>Pilih SOP untuk memuat daftar persyaratan.</p></div>');
        });
    }

    /**
     * AJAX Load Dokumen berdasarkan SOP
     */
    function loadDokumenSyarat() {
        var sopId = $('#master_sop_id').val();
        $('#dokumen-area').html('<div class="col-12 text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-success"></i><p class="mt-2 text-muted">Memuat dokumen persyaratan...</p></div>');
        
        $.get('<?php echo e(url("submission/get-dokumen")); ?>', { sop_id: sopId }, function(data) {
            var html = '';
            if(data.length === 0) {
                html = '<div class="col-12 text-center text-muted py-3">Tidak ada dokumen prasyarat wajib untuk SOP ini.</div>';
            } else {
                data.forEach(function(doc) {
                    var reqLabel   = doc.wajib == 1 ? '<span class="required">* Wajib</span>' : '<span class="text-muted" style="font-weight:normal">(Opsional)</span>';
                    var reqAttr    = doc.wajib == 1 ? 'required' : '';
                    var formatText = doc.format_file ? doc.format_file.toUpperCase() : 'Bebas';
                    var sizeText   = doc.maks_size_mb ? doc.maks_size_mb + 'MB' : 'Max 5MB';
                    var ketText    = doc.keterangan ? '<small class="d-block mt-2 text-secondary">' + doc.keterangan + '</small>' : '';
                    
                    // Menggunakan string concatenation biasa untuk menghindari error kompilasi Blade
                    html += '<div class="col-md-6 form-group">' +
                                '<label class="sub-form-label text-dark">' + doc.nama_dokumen + ' ' + reqLabel + '</label>' +
                                '<div class="upload-box">' +
                                    '<i class="fas fa-cloud-upload-alt"></i>' +
                                    '<div style="font-size: 11px; color: #64748b; font-weight: 600;">Format: ' + formatText + ' | Maks: ' + sizeText + '</div>' +
                                    '<input type="file" name="dokumen_' + doc.id + '" id="dokumen_' + doc.id + '" class="form-control-file" ' + reqAttr + '>' +
                                    ketText +
                                '</div>' +
                            '</div>';
                });
            }
            $('#dokumen-area').html(html);
        });
    }

    /**
     * Navigasi Step
     */
    function changeStep(stepChange) {
        // Validasi Step 1 sebelum ke Step 2
        if (stepChange === 1 && currentStep === 1) {
            if (!$('#master_layanan_id').val() || !$('#master_sop_id').val() || !$('#master_unit_kerja_id').val()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap',
                    text: 'Silakan pastikan Layanan, SOP, dan Unit Kerja telah terisi.',
                    confirmButtonColor: '#006a37'
                });
                return;
            }
        }

        $('#step-content-' + currentStep).removeClass('active');
        currentStep += stepChange;
        $('#step-content-' + currentStep).addClass('active');
        
        updateWizardUI();
    }

    /**
     * Update State UI Wizard
     */
    function updateWizardUI() {
        var progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
        $('#wizard-progress').css('width', progress + '%');

        for (var i = 1; i <= totalSteps; i++) {
            var indicator = $('#step-indicator-' + i);
            indicator.removeClass('active completed');
            
            if (i < currentStep) {
                indicator.addClass('completed');
                indicator.find('.wizard-step-icon').html('<i class="fas fa-check"></i>');
            } else if (i === currentStep) {
                indicator.addClass('active');
                indicator.find('.wizard-step-icon').html(i);
            } else {
                indicator.find('.wizard-step-icon').html(i);
            }
        }

        if (currentStep === 1) {
            $('#btn-prev').hide();
            $('#btn-spacer').show();
            $('#btn-next').show();
            $('#btn-submit').hide();
        } else if (currentStep === totalSteps) {
            $('#btn-prev').show();
            $('#btn-spacer').hide();
            $('#btn-next').hide();
            $('#btn-submit').show();
        } else {
            $('#btn-prev').show();
            $('#btn-spacer').hide();
            $('#btn-next').show();
            $('#btn-submit').hide();
        }
    }

    /**
     * Eksekusi AJAX Simpan Data Pengajuan
     */
    function submitPengajuan() {
        Swal.fire({
            title: 'Kirim Pengajuan?',
            text: 'Pastikan seluruh form dan dokumen wajib telah terisi/terunggah dengan benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#006a37',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                
                Swal.fire({
                    title: 'Menyimpan Data...',
                    text: 'Mohon tunggu, sistem sedang memproses dokumen Anda.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                var formData = new FormData($('#form-submission')[0]);

                $.ajax({
                    url: '<?php echo e(url("submission/store")); ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if(res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: res.title,
                                text: res.message,
                                confirmButtonColor: '#006a37'
                            }).then(() => {
                                window.location.href = "<?php echo e(route('submission.data-pengajuan')); ?>";
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: res.title,
                                text: res.message,
                                confirmButtonColor: '#dc2626'
                            });
                        }
                    },
                    error: function(xhr) {
                        var errorMsg = 'Terjadi kesalahan sistem saat menghubungi server.';
                        if(xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Pengajuan Gagal',
                            text: errorMsg,
                            confirmButtonColor: '#dc2626'
                        });
                    }
                });
            }
        });
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/submissions/create.blade.php ENDPATH**/ ?>