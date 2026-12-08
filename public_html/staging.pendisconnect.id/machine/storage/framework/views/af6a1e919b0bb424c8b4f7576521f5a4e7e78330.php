

<?php $__env->startSection('header'); ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <style>
        /* =========================================================
           KOTAK KERJA - CLEAN KEMENAG STYLE
        ========================================================= */
        .kotak-kerja-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 10px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.045);
            overflow: hidden;
            background: #ffffff;
        }

        .kotak-kerja-header {
            background: linear-gradient(135deg, #064e3b 0%, #006a37 65%, #008746 100%);
            color: #ffffff;
            padding: 15px 20px;
            font-size: 16px;
            font-weight: 600;
            border-bottom: none;
            display: flex;
            align-items: center;
        }

        /* TABLE STYLING */
        #data-kotak-kerja {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        #data-kotak-kerja thead th {
            background: #f8faf9;
            color: #475569;
            border-top: none;
            border-bottom: 1px solid #dfe7e3;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 12px 10px;
            white-space: nowrap;
        }

        #data-kotak-kerja tbody td {
            border-color: #edf1ef;
            padding: 12px 10px;
            color: #334155;
            vertical-align: middle;
            font-size: 13px;
        }

        #data-kotak-kerja tbody tr:hover {
            background: #f8fcfa;
        }

        /* BADGES */
        .badge-kemenag {
            display: inline-block;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 20px;
        }

        .badge-primary-kemenag { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-warning-kemenag { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-danger-kemenag { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .badge-info-kemenag { background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-secondary-kemenag { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

        /* ACTION BUTTONS */
        .btn-action-sm {
            height: 30px;
            padding: 0 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .btn-action-lihat { color: #0284c7; background: #e0f2fe; border-color: #bae6fd; }
        .btn-action-lihat:hover { color: #ffffff; background: #0284c7; }

        .btn-action-selesai { color: #047857; background: #d1fae5; border-color: #a7f3d0; }
        .btn-action-selesai:hover { color: #ffffff; background: #047857; }

        .btn-action-return { color: #b45309; background: #fef3c7; border-color: #fde68a; }
        .btn-action-return:hover { color: #ffffff; background: #d97706; }

        /* DATATABLES PAGINATION & SEARCH */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dfe5e2;
            border-radius: 6px;
            padding: 5px 9px;
            outline: none;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #006a37;
            box-shadow: 0 0 0 2px rgba(0, 106, 55, 0.08);
        }

        .dataTables_wrapper .pagination .page-item.active .page-link {
            background: #006a37;
            border-color: #006a37;
            color: #ffffff;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark">Kotak Kerja</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>" style="color: #64748b;">Home</a></li>
                        <li class="breadcrumb-item active" style="color: #006a37;">Kotak Kerja</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card kotak-kerja-card" id="kotak-kerja-card">
                
                <div class="kotak-kerja-header">
                    <i class="fas fa-inbox mr-2"></i> Daftar Pekerjaan Aktif
                </div>

                <div class="card-body p-0">
                    <div id="loader-kotak-kerja" class="text-center py-5" style="display:none;">
                        <i class="fas fa-spinner fa-spin fa-2x" style="color: #006a37;"></i>
                        <div class="mt-2 text-muted font-weight-bold">Memuat kotak kerja...</div>
                    </div>

                    <div class="table-responsive p-4">
                        <table id="data-kotak-kerja" class="table table-hover text-sm" width="100%">
                            <thead>
                                <tr>
                                    <th class="text-center" width="50">No</th>
                                    <th>Nomor Tracking</th>
                                    <th>Kegiatan</th>
                                    <th>Role</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">SLA</th>
                                    <th>Due Date</th>
                                    <th class="text-center" width="240">Aksi</th>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>
    <!-- DataTables JS -->
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo e(env('APP_URL')); ?>/backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
    var tableKotakKerja = null;

    /**
     * ============================================================
     * HELPER
     * ============================================================
     */
    function escapeHtml(value) {
        if (value === null || value === undefined) {
            return '';
        }
        return $('<div>').text(value).html();
    }

    function formatDateTime(value) {
        if (!value) {
            return '<span class="text-muted">-</span>';
        }
        return escapeHtml(value);
    }

    function statusExecution(status) {
        if (!status) {
            return '<span class="text-muted">-</span>';
        }
        return '<span class="badge-kemenag badge-info-kemenag">' + escapeHtml(status) + '</span>';
    }

    function statusSla(status) {
        if (!status) {
            return '<span class="text-muted">-</span>';
        }

        let badgeClass = 'badge-secondary-kemenag';

        switch (status) {
            case 'RUNNING':
                badgeClass = 'badge-info-kemenag';
                break;
            case 'OVERDUE':
                badgeClass = 'badge-danger-kemenag';
                break;
            case 'COMPLETED_ON_TIME':
                badgeClass = 'badge-primary-kemenag';
                break;
            case 'COMPLETED_OVERDUE':
                badgeClass = 'badge-warning-kemenag';
                break;
            case 'PENDING':
                badgeClass = 'badge-secondary-kemenag';
                break;
        }

        return '<span class="badge-kemenag ' + badgeClass + '">' + escapeHtml(status) + '</span>';
    }

    /**
     * ============================================================
     * ACTION BUTTON
     * ============================================================
     */
    function renderActions(row) {
        let actions = row.actions || {};
        let html = '<div class="d-flex justify-content-center" style="gap: 6px;">';

        if (actions.open === true) {
            html += '<button type="button" class="btn-action-sm btn-action-lihat btn-open-workbox" data-id="' + escapeHtml(row.submission.id) + '">' +
                        '<i class="fas fa-eye"></i> Lihat' +
                    '</button>';
        }

        if (actions.complete === true) {
            html += '<button type="button" class="btn-action-sm btn-action-selesai btn-complete-workbox" data-assignment-id="' + escapeHtml(row.assignment.id) + '">' +
                        '<i class="fas fa-check"></i> Selesaikan' +
                    '</button>';
        }

        if (actions.return === true) {
            html += '<button type="button" class="btn-action-sm btn-action-return btn-return-workbox" data-assignment-id="' + escapeHtml(row.assignment.id) + '">' +
                        '<i class="fas fa-undo"></i> Kembalikan' +
                    '</button>';
        }

        html += '</div>';

        if (html === '<div class="d-flex justify-content-center" style="gap: 6px;"></div>') {
            return '<span class="text-muted">Tidak ada aksi</span>';
        }

        return html;
    }

    /**
     * ============================================================
     * LOAD DATA
     * ============================================================
     */
    function loadKotakKerja() {
        $('#loader-kotak-kerja').show();

        $.ajax({
            url: "<?php echo e(route('workflow.kotak-kerja.data')); ?>",
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (!response || response.status !== 'success') {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Data Kotak Kerja tidak dapat dimuat.');
                    }
                    return;
                }

                let data = response.data || [];

                if (tableKotakKerja) {
                    tableKotakKerja.clear();
                }

                if (!tableKotakKerja) {
                    tableKotakKerja = $('#data-kotak-kerja').DataTable({
                        data: data,
                        responsive: true,
                        autoWidth: false,
                        columns: [
                            {
                                data: null,
                                className: 'text-center align-middle',
                                render: function(data, type, row, meta) {
                                    return meta.row + 1;
                                }
                            },
                            {
                                data: 'submission.nomor_tracking',
                                className: 'align-middle font-weight-bold',
                                render: function(data) {
                                    return '<span class="text-primary">' + escapeHtml(data) + '</span>';
                                }
                            },
                            {
                                data: 'step.kegiatan',
                                className: 'align-middle',
                                render: function(data) {
                                    return escapeHtml(data);
                                }
                            },
                            {
                                data: 'step.role',
                                className: 'align-middle',
                                render: function(data) {
                                    return escapeHtml(data);
                                }
                            },
                            {
                                data: 'execution.status',
                                className: 'text-center align-middle',
                                render: function(data) {
                                    return statusExecution(data);
                                }
                            },
                            {
                                data: 'sla.status',
                                className: 'text-center align-middle',
                                render: function(data) {
                                    return statusSla(data);
                                }
                            },
                            {
                                data: 'sla.due_at',
                                className: 'align-middle',
                                render: function(data) {
                                    return formatDateTime(data);
                                }
                            },
                            {
                                data: null,
                                orderable: false,
                                searchable: false,
                                className: 'text-center align-middle',
                                render: function(data, type, row) {
                                    return renderActions(row);
                                }
                            }
                        ],
                        language: {
                            emptyTable: "Tidak ada pekerjaan aktif di kotak kerja Anda."
                        }
                    });
                } else {
                    tableKotakKerja.clear().rows.add(data).draw();
                }
            },
            error: function(xhr) {
                console.error(xhr);
                if (typeof toastr !== 'undefined') {
                    toastr.error('Terjadi kesalahan saat mengambil data Kotak Kerja.');
                }
            },
            complete: function() {
                $('#loader-kotak-kerja').hide();
            }
        });
    }

    /**
     * ============================================================
     * EVENT LISTENERS
     * ============================================================
     */

    $(document).on('click', '.btn-open-workbox', function() {
        let submissionId = $(this).data('id');
        console.log('Open Workbox:', submissionId);
        
        if (typeof toastr !== 'undefined') {
            // Akan mengarahkan ke halaman detail pengajuan
            window.location.href = "<?php echo e(url('submission')); ?>/" + submissionId + "/show";
        }
    });

    $(document).on('click', '.btn-complete-workbox', function() {
        let button = $(this);
        let assignmentId = button.data('assignment-id');

        if (!assignmentId) {
            toastr.error('Assignment ID tidak ditemukan.');
            return;
        }

        Swal.fire({
            title: 'Selesaikan pekerjaan?',
            text: 'Pekerjaan ini akan ditandai sebagai selesai dan workflow akan diproses oleh sistem.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Selesaikan',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function(result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: "<?php echo e(route('workflow.assignment.complete')); ?>",
                type: "POST",
                data: {
                    _token: "<?php echo e(csrf_token()); ?>",
                    assignment_id: assignmentId,
                    catatan: null
                },
                dataType: "json",
                beforeSend: function() {
                    button.prop('disabled', true);
                    button.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
                },
                success: function(response) {
                    if (!response || response.status !== 'success') {
                        toastr.error(response && response.message ? response.message : 'Pekerjaan gagal diselesaikan.');
                        return;
                    }
                    toastr.success(response.message || 'Pekerjaan berhasil diselesaikan.');
                    loadKotakKerja();
                },
                error: function(xhr) {
                    console.error('Complete Workbox Error:', xhr);
                    let message = 'Pekerjaan gagal diselesaikan.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    toastr.error(message);
                },
                complete: function() {
                    button.prop('disabled', false);
                    button.html('<i class="fas fa-check"></i> Selesaikan');
                }
            });
        });
    });

    $(document).on('click', '.btn-return-workbox', function() {
        let button = $(this);
        let assignmentId = button.data('assignment-id');

        if (!assignmentId) {
            toastr.error('Assignment ID tidak ditemukan.');
            return;
        }

        Swal.fire({
            title: 'Kembalikan pekerjaan?',
            input: 'textarea',
            inputLabel: 'Catatan Pengembalian',
            inputPlaceholder: 'Masukkan alasan atau catatan pengembalian...',
            inputAttributes: {
                'aria-label': 'Catatan Pengembalian'
            },
            showCancelButton: true,
            confirmButtonText: 'Ya, Kembalikan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            icon: 'warning',
            inputValidator: function(value) {
                if (!value || !value.trim()) {
                    return 'Catatan pengembalian wajib diisi.';
                }
                return null;
            }
        }).then(function(result) {
            if (!result.isConfirmed) return;

            console.log('Return assignment:', assignmentId);
            console.log('Catatan Return:', result.value);
            
            toastr.info('Form pengembalian sudah siap. Endpoint Return existing perlu dikonfirmasi sebelum mutation dijalankan.');
        });
    });

    /**
     * INITIAL LOAD
     */
    $(document).ready(function() {
        loadKotakKerja();
    });

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/workflow/kotak-kerja.blade.php ENDPATH**/ ?>