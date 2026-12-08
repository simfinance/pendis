

<?php $__env->startSection('content'); ?>

<div class="content-wrapper">

    
    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Verifikasi OKH</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route('dashboard')); ?>">
                                Dashboard
                            </a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route('workflow.verifikasi-okh')); ?>">
                                Verifikasi OKH
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Proses Verifikasi
                        </li>

                    </ol>
                </div>

            </div>

        </div>
    </section>


    
    <section class="content">

        <div class="container-fluid">

            
            <div class="card card-success card-outline">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="fas fa-file-signature mr-2"></i>
                        <?php echo e($submission->judul); ?>

                    </h3>

                    <div class="card-tools">
                        <span class="px-3 py-2 font-weight-bolder" style="color:<?php echo e(getNamaStatus($submission->status, "color")); ?>; background-color: <?php echo e(getNamaStatus($submission->status, "color")); ?>20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;"><?php echo e(getNamaStatus($submission->status, "nama_status")); ?></span>
                    </div>

                </div>


                <div class="card-body">

                    <div class="row">

                        
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Kode Pengajuan
                                </label>

                                <div class="font-weight-bold">
                                    <?php echo e($submission->code); ?>

                                </div>

                            </div>

                        </div>


                        
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Jenis Dokumen
                                </label>

                                <div class="font-weight-bold">
                                    <?php echo e($submission->nama_dokumen ?? $submission->jenis_dokumen); ?>

                                </div>

                            </div>

                        </div>


                        
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Tipe Pengajuan
                                </label>

                                <div class="font-weight-bold">
                                    <?php echo e($submission->nama_pengajuan ?? $submission->tipe_pengajuan); ?>

                                </div>

                            </div>

                        </div>


                        
                        <div class="col-md-3">

                            <div class="form-group mb-0">

                                <label class="text-muted">
                                    Unit Pemohon
                                </label>

                                <div class="font-weight-bold">
                                    <?php echo e($submission->nama_unit_kerja ?? $submission->unit_pemohon); ?>

                                </div>

                            </div>

                        </div>

                    </div>


                    <hr>


                    <div class="row">

                        
                        <div class="col-md-6">

                            <label class="text-muted">
                                Nama Pemohon/Pengusul
                            </label>

                            <p class="font-weight-bold">
                                <?php echo e($submission->nama_mitra ?: '-'); ?>

                            </p>

                        </div>

                        
                        <div class="col-md-6">

                            <label class="text-muted">
                                Email Pemohon/Pengusul
                            </label>

                            <p class="font-weight-bold">
                                <?php echo e($submission->email_mitra ?: '-'); ?>

                            </p>

                        </div>


                        
                        <div class="col-md-6">

                            <label class="text-muted">
                                Tanggal Pengajuan
                            </label>

                            <p class="font-weight-bold">
                                <?php echo e(date('d/m/Y H:i', strtotime($submission->created_at))); ?>

                            </p>

                        </div>


                        
                        <div class="col-md-6">

                            <label class="text-muted">
                                Terakhir Diperbarui
                            </label>

                            <p class="font-weight-bold">
                                <?php echo e(date('d/m/Y H:i', strtotime($submission->updated_at))); ?>

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div class="row">

                
                
                

                <div class="col-md-8">


                    
                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-info-circle mr-2"></i>
                                Informasi Pengajuan
                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="form-group">

                                <label>
                                    Judul Pengajuan
                                </label>

                                <div class="form-control bg-light">
                                    <?php echo e($submission->judul); ?>

                                </div>

                            </div>


                            <div class="form-group">

                                <label>
                                    Deskripsi
                                </label>

                                <div class="border rounded p-3 bg-light"
                                     style="min-height: 120px">

                                    <?php echo nl2br(e($submission->ruang_lingkup ?: '-')); ?>


                                </div>

                            </div>

                        </div>

                    </div>


                    
                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-file-alt mr-2"></i>
                                Dokumen Pengajuan
                            </h3>

                        </div>


                        <div class="card-body">

                            <?php if($submission->dokumen_awal): ?>

                                <div class="d-flex align-items-center
                                            justify-content-between
                                            border rounded p-3">

                                    <div>

                                        <i class="fas fa-file-pdf
                                                  text-danger fa-2x mr-3">
                                        </i>

                                        <span class="font-weight-bold">
                                            <?php echo e(basename($submission->dokumen_awal)); ?>

                                        </span>

                                    </div>


                                    <div>

                                        <a href="<?php echo e(route('workflow.document', $submission->id)); ?>"
                                           target="_blank"
                                           class="btn btn-primary">

                                            <i class="fas fa-eye mr-1"></i>
                                            Lihat Dokumen

                                        </a>


                                        <a href="<?php echo e(route('workflow.document-download', $submission->id)); ?>"
                                           class="btn btn-success">

                                            <i class="fas fa-download mr-1"></i>
                                            Download

                                        </a>

                                    </div>

                                </div>

                            <?php else: ?>

                                <div class="alert alert-warning mb-0">

                                    <i class="fas fa-exclamation-triangle mr-2"></i>

                                    Dokumen belum tersedia.

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                    
                    <div class="card card-outline card-success">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-clipboard-check mr-2"></i>
                                Form Verifikasi OKH
                            </h3>

                        </div>


                        <div class="card-body">
                            <?php if($submission->status == 1): ?>
                                <form id="formVerifikasiOKH"
                                    enctype="multipart/form-data">
                                    <input type="text" id="id_submission" name="id_submission" value="<?php echo e($submission->id); ?>" style="display:none;">
                                    
                                    <div class="form-group">

                                        <label>
                                            Hasil Verifikasi
                                        </label>

                                        <select name="hasil_verifikasi"
                                                id="hasil_verifikasi"
                                                class="form-control"
                                                required>

                                            <option value="">
                                                -- Pilih Hasil Verifikasi --
                                            </option>

                                            <option value="disetujui">
                                                Lengkap dan Dapat Dilanjutkan
                                            </option>

                                            <option value="ditolak">
                                                Perlu Perbaikan
                                            </option>

                                        </select>

                                    </div>


                                    
                                    <div class="form-group">

                                        <label>
                                            Catatan Verifikasi
                                        </label>

                                        <textarea name="catatan"
                                                id="catatan"
                                                class="form-control"
                                                rows="6"
                                                placeholder="Tuliskan hasil atau catatan verifikasi..."></textarea>

                                    </div>


                                    
                                    <div class="form-group">

                                        <label>
                                            Lampiran / Dokumen Verifikasi
                                        </label>

                                        <div class="custom-file">

                                            <input type="file"
                                                name="dokumen_verifikasi"
                                                id="dokumen_verifikasi"
                                                class="custom-file-input"
                                                accept=".pdf,.doc,.docx">

                                            <label class="custom-file-label"
                                                for="dokumen_verifikasi">

                                                Pilih dokumen

                                            </label>

                                        </div>

                                        <small class="text-muted">
                                            Opsional. Format PDF, DOC, atau DOCX.
                                        </small>
                                    </div>
                                </form>
                            <?php elseif($submission->status < 2): ?>
                                <p class="text-center text-danger">
                                    <em> Data belum diajukan, form akan muncul saat data sudah diajukan </em>
                                </p>
                            <?php else: ?>
                            <p class="text-center text-danger">
                                <em> Data telah diproses Verifikasi OKH </em>
                            </p>
                            <?php endif; ?>
                        </div>

                        <?php if($submission->status == 1): ?>
                        <div class="card-footer">

                            <div class="row">

                                <div class="col-md-6">

                                    <a href="<?php echo e(route('workflow.verifikasi-okh')); ?>"
                                    class="btn btn-secondary">

                                        <i class="fas fa-arrow-left mr-1"></i>
                                        Kembali

                                    </a>

                                </div>


                                <div class="col-md-6 text-right">

                                    <button type="button"
                                            class="btn btn-success"
                                            onclick="simpanVerifikasi('LANJUTKAN')">

                                        <i class="fas fa-save mr-1"></i>
                                        Kirim Hasil Verifikasi

                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>


                
                
                

                <div class="col-md-4">
                    <?php echo $__env->make('contents.workflow.history', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>

            </div>

        </div>

    </section>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<script>

    // =========================================
    // UPDATE LABEL FILE
    // =========================================

    $('#dokumen_verifikasi').on('change', function()
    {
        let fileName = $(this).val().split('\\').pop();

        $(this)
            .next('.custom-file-label')
            .html(fileName || 'Pilih dokumen');
    });


    // =========================================
    // SIMPAN VERIFIKASI OKH
    // =========================================

    window.simpanVerifikasi = function(action)
    {
        let form = $('#formVerifikasiOKH')[0];


        // Validasi form
        if (!form.checkValidity())
        {
            form.reportValidity();
            return;
        }


        // =====================================
        // FORM DATA
        // =====================================

        let formData = new FormData(form);

        formData.append('action', action);


        // =====================================
        // OVERLAY LOADING
        // =====================================

        $('#formVerifikasiOKH')
            .closest('.card')
            .append(`
                <div class="overlay d-flex justify-content-center align-items-center"
                     id="overlay-verifikasi">

                    <i class="fas fa-2x fa-spinner fa-spin"></i>

                </div>
            `);


        // =====================================
        // AJAX
        // =====================================

        $.ajax({

            url: "<?php echo e(route('workflow.verifikasi-okh.submit', $submission->id)); ?>",

            type: "POST",

            data: formData,

            processData: false,

            contentType: false,

            headers: {

                'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>"

            },


            // =================================
            // SUCCESS
            // =================================

            success: function(response)
            {
                $('#overlay-verifikasi').remove();


                if (response.status === 'success')
                {
                    Toast.fire({

                        icon: 'success',

                        title: response.message

                    });


                    setTimeout(function()
                    {
                        window.location.reload();

                    }, 700);
                }
                else
                {
                    Toast.fire({

                        icon: 'error',

                        title: response.message ||
                               'Verifikasi gagal diproses.'

                    });
                }
            },


            // =================================
            // ERROR
            // =================================

            error: function(xhr)
            {
                $('#overlay-verifikasi').remove();


                let message =
                    'Terjadi kesalahan saat memproses verifikasi.';


                if (xhr.responseJSON)
                {
                    if (xhr.responseJSON.message)
                    {
                        message = xhr.responseJSON.message;
                    }


                    if (xhr.responseJSON.errors)
                    {
                        message = '';


                        $.each(
                            xhr.responseJSON.errors,
                            function(key, value)
                            {
                                message += value[0] + '<br>';
                            }
                        );
                    }
                }


                Toast.fire({

                    icon: 'error',

                    title: message

                });
            }

        });

    };

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/machine/resources/views/contents/workflow/proses-verifikasi-okh.blade.php ENDPATH**/ ?>