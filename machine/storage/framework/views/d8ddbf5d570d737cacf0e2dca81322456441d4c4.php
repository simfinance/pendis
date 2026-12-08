


<?php $__env->startSection('header'); ?>

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <style>
        /* =========================================================
           SMTP CONFIGURATION
           CLEAN KEMENAG STYLE
        ========================================================= */

        .smtp-page {
            background: #f8fafc;
            min-height: 100vh;
        }

        .smtp-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 8px 30px rgba(0, 82, 43, 0.08);
        }

        .smtp-card-header {
            background: linear-gradient(
                135deg,
                #064e3b 0%,
                #006a37 60%,
                #008746 100%
            );
            color: #ffffff;
            padding: 20px 24px;
            border: 0;
        }

        .smtp-header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .smtp-title-wrapper {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .smtp-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .smtp-title {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.1px;
        }

        .smtp-subtitle {
            margin: 4px 0 0;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.76);
        }

        .smtp-card-body {
            padding: 24px;
        }

        .smtp-section {
            margin-bottom: 26px;
        }

        .smtp-section:last-child {
            margin-bottom: 0;
        }

        .smtp-section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf1f2;
        }

        .smtp-section-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ecfdf3;
            color: #006a37;
            font-size: 14px;
        }

        .smtp-section-title {
            margin: 0;
            color: #1e293b;
            font-size: 14px;
            font-weight: 700;
        }

        .smtp-section-description {
            margin: 3px 0 0;
            color: #94a3b8;
            font-size: 11px;
        }

        .form-label-smtp {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .form-label-smtp .required {
            color: #dc2626;
        }

        .form-control-smtp {
            width: 100%;
            min-height: 42px;
            padding: 9px 13px;
            border: 1px solid #dbe4e8;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .form-control-smtp:focus {
            outline: none;
            border-color: #008746;
            box-shadow: 0 0 0 3px rgba(0, 135, 70, 0.08);
        }

        .form-control-smtp:disabled {
            background: #f8fafc;
            cursor: not-allowed;
        }

        .form-control-smtp::placeholder {
            color: #a0aec0;
        }

        select.form-control-smtp {
            cursor: pointer;
        }

        textarea.form-control-smtp {
            min-height: 85px;
            resize: vertical;
        }

        .smtp-hint {
            margin-top: 6px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.5;
        }

        .smtp-input-group {
            display: flex;
            align-items: stretch;
        }

        .smtp-input-group .form-control-smtp {
            border-radius: 10px 0 0 10px;
        }

        .smtp-input-group .btn-toggle-password {
            width: 44px;
            flex-shrink: 0;
            border: 1px solid #dbe4e8;
            border-left: 0;
            border-radius: 0 10px 10px 0;
            background: #f8fafc;
            color: #64748b;
        }

        .smtp-input-group .btn-toggle-password:hover {
            color: #006a37;
            background: #ecfdf3;
        }

        .smtp-status-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 17px;
            border: 1px solid #dcefe4;
            border-radius: 12px;
            background: #f8fcfa;
        }

        .smtp-status-title {
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .smtp-status-description {
            margin-top: 3px;
            color: #94a3b8;
            font-size: 11px;
        }

        .smtp-switch {
            width: 43px;
            height: 23px;
            position: relative;
            display: inline-block;
            flex-shrink: 0;
        }

        .smtp-switch input {
            width: 0;
            height: 0;
            opacity: 0;
        }

        .smtp-switch-slider {
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: #cbd5e1;
            cursor: pointer;
            transition: 0.2s;
        }

        .smtp-switch-slider:before {
            content: "";
            position: absolute;
            width: 17px;
            height: 17px;
            left: 3px;
            top: 3px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.18);
            transition: 0.2s;
        }

        .smtp-switch input:checked + .smtp-switch-slider {
            background: #008746;
        }

        .smtp-switch input:checked + .smtp-switch-slider:before {
            transform: translateX(20px);
        }

        .smtp-test-box {
            padding: 19px;
            border: 1px solid #dcefe4;
            border-radius: 14px;
            background: linear-gradient(
                135deg,
                #f8fcfa,
                #ffffff
            );
        }

        .smtp-test-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 7px;
            color: #1e293b;
            font-size: 13px;
            font-weight: 700;
        }

        .smtp-test-description {
            margin-bottom: 16px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }

        .smtp-test-status {
            display: none;
            margin-top: 12px;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 12px;
        }

        .smtp-test-status.success {
            display: block;
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .smtp-test-status.error {
            display: block;
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .smtp-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 17px 24px;
            border-top: 1px solid #edf1f2;
            background: #fafcfc;
        }

        .smtp-footer-note {
            color: #94a3b8;
            font-size: 11px;
        }

        .btn-smtp-save {
            border: 0;
            border-radius: 10px;
            padding: 10px 18px;
            color: #ffffff;
            background: linear-gradient(
                135deg,
                #064e3b,
                #008746
            );
            box-shadow: 0 4px 12px rgba(0, 106, 55, 0.18);
            font-size: 12px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-smtp-save:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0, 106, 55, 0.22);
        }

        .btn-smtp-save:disabled,
        .btn-smtp-test:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        .btn-smtp-test {
            border: 1px solid #008746;
            border-radius: 9px;
            padding: 9px 15px;
            background: #ffffff;
            color: #006a37;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-smtp-test:hover {
            background: #ecfdf3;
            color: #00522b;
        }

        .smtp-info-card {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px 15px;
            border: 1px solid #dbeafe;
            border-radius: 11px;
            background: #f8fbff;
            color: #475569;
            font-size: 11px;
            line-height: 1.6;
        }

        .smtp-info-card i {
            margin-top: 2px;
            color: #2563eb;
        }

        .smtp-info-card strong {
            color: #1e293b;
        }

        .smtp-state-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
        }

        .smtp-state-badge.active {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .smtp-state-badge.inactive {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        @media (max-width: 767px) {
            .smtp-card-body {
                padding: 17px;
            }

            .smtp-card-header {
                padding: 17px;
            }

            .smtp-header-content {
                align-items: flex-start;
            }

            .smtp-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .smtp-footer .btn-smtp-save {
                width: 100%;
            }

            .smtp-status-box {
                align-items: flex-start;
            }
        }
    </style>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

<div class="content-wrapper smtp-page">

    <!-- PAGE HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 style="
                        font-size: 20px;
                        font-weight: 700;
                        color: #1e293b;
                    ">
                        Konfigurasi SMTP
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="#">Pengaturan</a>
                        </li>
                        <li class="breadcrumb-item active">
                            SMTP
                        </li>
                    </ol>
                </div>

            </div>
        </div>
    </section>


    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-10 col-xl-9">

                    <div class="card smtp-card">

                        <!-- CARD HEADER -->
                        <div class="smtp-card-header">

                            <div class="smtp-header-content">

                                <div class="smtp-title-wrapper">

                                    <div class="smtp-icon">
                                        <i class="fas fa-envelope-open-text"></i>
                                    </div>

                                    <div>
                                        <h3 class="smtp-title">
                                            Pengaturan Email Sistem
                                        </h3>

                                        <p class="smtp-subtitle">
                                            Kelola koneksi SMTP untuk pengiriman email Pendis Connect
                                        </p>
                                    </div>

                                </div>

                                <?php if($smtpConfig && $smtpConfig->status): ?>
                                    <span class="smtp-state-badge active">
                                        <i class="fas fa-check-circle"></i>
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="smtp-state-badge inactive">
                                        <i class="fas fa-pause-circle"></i>
                                        Nonaktif
                                    </span>
                                <?php endif; ?>

                            </div>

                        </div>


                        <!-- CARD BODY -->
                        <div class="smtp-card-body">

                            <form id="form-smtp-config" autocomplete="off">

                                <?php echo csrf_field(); ?>

                                <!-- SMTP CONNECTION -->
                                <div class="smtp-section">

                                    <div class="smtp-section-heading">

                                        <div class="smtp-section-icon">
                                            <i class="fas fa-server"></i>
                                        </div>

                                        <div>
                                            <h4 class="smtp-section-title">
                                                Koneksi SMTP
                                            </h4>

                                            <p class="smtp-section-description">
                                                Pengaturan server dan metode keamanan email
                                            </p>
                                        </div>

                                    </div>


                                    <div class="row">

                                        <!-- HOST -->
                                        <div class="col-md-8">
                                            <div class="form-group">

                                                <label for="mail_host"
                                                       class="form-label-smtp">
                                                    SMTP Host
                                                    <span class="required">*</span>
                                                </label>

                                                <input type="text"
                                                       id="mail_host"
                                                       name="mail_host"
                                                       class="form-control-smtp"
                                                       placeholder="Contoh: smtp.gmail.com"
                                                       value="<?php echo e(old('mail_host', optional($smtpConfig)->mail_host)); ?>"
                                                       required>

                                                <div class="smtp-hint">
                                                    Alamat server SMTP dari penyedia email.
                                                </div>

                                            </div>
                                        </div>


                                        <!-- PORT -->
                                        <div class="col-md-4">
                                            <div class="form-group">

                                                <label for="mail_port"
                                                       class="form-label-smtp">
                                                    SMTP Port
                                                    <span class="required">*</span>
                                                </label>

                                                <input type="number"
                                                       id="mail_port"
                                                       name="mail_port"
                                                       class="form-control-smtp"
                                                       min="1"
                                                       max="65535"
                                                       placeholder="587"
                                                       value="<?php echo e(old('mail_port', optional($smtpConfig)->mail_port ?? 587)); ?>"
                                                       required>

                                                <div class="smtp-hint">
                                                    Umumnya 587 (TLS) atau 465 (SSL).
                                                </div>

                                            </div>
                                        </div>


                                        <!-- ENCRYPTION -->
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label for="mail_encryption"
                                                       class="form-label-smtp">
                                                    Enkripsi
                                                    <span class="required">*</span>
                                                </label>

                                                <select id="mail_encryption"
                                                        name="mail_encryption"
                                                        class="form-control-smtp"
                                                        required>

                                                    <option value="tls"
                                                        <?php echo e(old('mail_encryption', optional($smtpConfig)->mail_encryption ?? 'tls') == 'tls' ? 'selected' : ''); ?>>
                                                        TLS
                                                    </option>

                                                    <option value="ssl"
                                                        <?php echo e(old('mail_encryption', optional($smtpConfig)->mail_encryption) == 'ssl' ? 'selected' : ''); ?>>
                                                        SSL
                                                    </option>

                                                    <option value="none"
                                                        <?php echo e(old('mail_encryption', optional($smtpConfig)->mail_encryption) == 'none' ? 'selected' : ''); ?>>
                                                        Tanpa Enkripsi
                                                    </option>

                                                </select>

                                            </div>
                                        </div>


                                        <!-- STATUS -->
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label class="form-label-smtp">
                                                    Status Konfigurasi
                                                </label>

                                                <div class="smtp-status-box">

                                                    <div>
                                                        <div class="smtp-status-title">
                                                            Aktifkan SMTP
                                                        </div>

                                                        <div class="smtp-status-description">
                                                            Gunakan konfigurasi ini untuk pengiriman email.
                                                        </div>
                                                    </div>

                                                    <label class="smtp-switch">
                                                        <input type="checkbox"
                                                               id="status"
                                                               name="status"
                                                               value="1"
                                                               <?php echo e(old('status', optional($smtpConfig)->status ?? 1) ? 'checked' : ''); ?>>

                                                        <span class="smtp-switch-slider"></span>
                                                    </label>

                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                </div>


                                <!-- AUTHENTICATION -->
                                <div class="smtp-section">

                                    <div class="smtp-section-heading">

                                        <div class="smtp-section-icon">
                                            <i class="fas fa-user-lock"></i>
                                        </div>

                                        <div>
                                            <h4 class="smtp-section-title">
                                                Autentikasi SMTP
                                            </h4>

                                            <p class="smtp-section-description">
                                                Kredensial yang digunakan untuk masuk ke server email
                                            </p>
                                        </div>

                                    </div>


                                    <div class="row">

                                        <!-- USERNAME -->
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label for="mail_username"
                                                       class="form-label-smtp">
                                                    Username SMTP
                                                    <span class="required">*</span>
                                                </label>

                                                <input type="text"
                                                       id="mail_username"
                                                       name="mail_username"
                                                       class="form-control-smtp"
                                                       placeholder="Alamat email atau username SMTP"
                                                       value="<?php echo e(old('mail_username', optional($smtpConfig)->mail_username)); ?>"
                                                       autocomplete="off"
                                                       required>

                                            </div>
                                        </div>


                                        <!-- PASSWORD -->
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label for="mail_password"
                                                       class="form-label-smtp">
                                                    Password SMTP
                                                    <?php if(!$smtpConfig): ?>
                                                        <span class="required">*</span>
                                                    <?php endif; ?>
                                                </label>

                                                <div class="smtp-input-group">

                                                    <input type="password"
                                                           id="mail_password"
                                                           name="mail_password"
                                                           class="form-control-smtp"
                                                           placeholder="<?php echo e($smtpConfig ? 'Kosongkan jika tidak ingin mengubah password' : 'Masukkan password SMTP'); ?>"
                                                           autocomplete="new-password"
                                                           <?php echo e(!$smtpConfig ? 'required' : ''); ?>>

                                                    <button type="button"
                                                            class="btn-toggle-password"
                                                            id="toggle-password"
                                                            aria-label="Tampilkan password">

                                                        <i class="fas fa-eye"></i>

                                                    </button>

                                                </div>

                                                <div class="smtp-hint">
                                                    Password tidak ditampilkan kembali demi keamanan.
                                                    <?php if($smtpConfig): ?>
                                                        Kosongkan jika tetap menggunakan password tersimpan.
                                                    <?php else: ?>
                                                        Wajib diisi untuk konfigurasi pertama.
                                                    <?php endif; ?>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                </div>


                                <!-- SENDER -->
                                <div class="smtp-section">

                                    <div class="smtp-section-heading">

                                        <div class="smtp-section-icon">
                                            <i class="fas fa-paper-plane"></i>
                                        </div>

                                        <div>
                                            <h4 class="smtp-section-title">
                                                Identitas Pengirim
                                            </h4>

                                            <p class="smtp-section-description">
                                                Informasi yang ditampilkan kepada penerima email
                                            </p>
                                        </div>

                                    </div>


                                    <div class="row">

                                        <!-- FROM ADDRESS -->
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label for="mail_from_address"
                                                       class="form-label-smtp">
                                                    Email Pengirim
                                                    <span class="required">*</span>
                                                </label>

                                                <input type="email"
                                                       id="mail_from_address"
                                                       name="mail_from_address"
                                                       class="form-control-smtp"
                                                       placeholder="noreply@pendisconnect.id"
                                                       value="<?php echo e(old('mail_from_address', optional($smtpConfig)->mail_from_address)); ?>"
                                                       required>

                                            </div>
                                        </div>


                                        <!-- FROM NAME -->
                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label for="mail_from_name"
                                                       class="form-label-smtp">
                                                    Nama Pengirim
                                                    <span class="required">*</span>
                                                </label>

                                                <input type="text"
                                                       id="mail_from_name"
                                                       name="mail_from_name"
                                                       class="form-control-smtp"
                                                       placeholder="Pendis Connect"
                                                       value="<?php echo e(old('mail_from_name', optional($smtpConfig)->mail_from_name)); ?>"
                                                       required>

                                            </div>
                                        </div>


                                        <!-- DESCRIPTION -->
                                        <div class="col-md-12">
                                            <div class="form-group mb-0">

                                                <label for="deskripsi"
                                                       class="form-label-smtp">
                                                    Keterangan
                                                </label>

                                                <textarea id="deskripsi"
                                                          name="deskripsi"
                                                          class="form-control-smtp"
                                                          placeholder="Keterangan konfigurasi SMTP (opsional)"><?php echo e(old('deskripsi', optional($smtpConfig)->deskripsi)); ?></textarea>

                                            </div>
                                        </div>

                                    </div>

                                </div>


                                <!-- INFO -->
                                <div class="smtp-info-card mb-4">

                                    <i class="fas fa-info-circle"></i>

                                    <div>
                                        <strong>Informasi keamanan</strong><br>
                                        Kredensial SMTP disimpan pada database dan password
                                        dienkripsi oleh aplikasi. Pastikan akses halaman ini
                                        hanya diberikan kepada administrator yang berwenang.
                                    </div>

                                </div>


                                <!-- TEST EMAIL -->
                                <div class="smtp-section">

                                    <div class="smtp-section-heading">

                                        <div class="smtp-section-icon">
                                            <i class="fas fa-vial"></i>
                                        </div>

                                        <div>
                                            <h4 class="smtp-section-title">
                                                Tes Pengiriman Email
                                            </h4>

                                            <p class="smtp-section-description">
                                                Pastikan konfigurasi SMTP dapat digunakan untuk mengirim email.
                                            </p>
                                        </div>

                                    </div>


                                    <div class="smtp-test-box">

                                        <div class="smtp-test-heading">
                                            <i class="fas fa-envelope"
                                               style="color: #008746;"></i>

                                            Kirim Email Tes
                                        </div>

                                        <p class="smtp-test-description">
                                            Masukkan alamat email tujuan untuk menguji
                                            konfigurasi SMTP yang sudah tersimpan dan aktif.
                                            Simpan perubahan konfigurasi terlebih dahulu
                                            sebelum menjalankan tes.
                                        </p>


                                        <div class="row align-items-end">

                                            <div class="col-md-8">
                                                <div class="form-group mb-md-0">

                                                    <label for="test_email"
                                                           class="form-label-smtp">
                                                        Email Tujuan
                                                        <span class="required">*</span>
                                                    </label>

                                                    <input type="email"
                                                           id="test_email"
                                                           name="test_email"
                                                           class="form-control-smtp"
                                                           placeholder="nama@email.com"
                                                           autocomplete="off">

                                                </div>
                                            </div>


                                            <div class="col-md-4 mt-3 mt-md-0">

                                                <button type="button"
                                                        id="btn-test-smtp"
                                                        class="btn btn-smtp-test btn-block">

                                                    <i class="fas fa-paper-plane mr-1"></i>
                                                    Tes Kirim Email

                                                </button>

                                            </div>

                                        </div>


                                        <div id="smtp-test-status"
                                             class="smtp-test-status"></div>

                                    </div>

                                </div>

                            </form>

                        </div>


                        <!-- CARD FOOTER -->
                        <div class="smtp-footer">

                            <div class="smtp-footer-note">
                                <i class="fas fa-shield-alt mr-1"></i>
                                Konfigurasi SMTP tunggal untuk sistem Pendis Connect
                            </div>

                            <button type="button"
                                    id="btn-save-smtp"
                                    class="btn btn-smtp-save">

                                <i class="fas fa-save mr-1"></i>
                                Simpan Konfigurasi

                            </button>

                        </div>

                    </div>

                </div>


                <!-- SIDE INFORMATION -->
                <div class="col-lg-2 col-xl-3">

                    <div class="card smtp-card mb-3">

                        <div class="card-body">

                            <div style="
                                color: #006a37;
                                font-size: 13px;
                                font-weight: 700;
                                margin-bottom: 13px;
                            ">
                                <i class="fas fa-lightbulb mr-1"></i>
                                Panduan SMTP
                            </div>

                            <div style="
                                color: #64748b;
                                font-size: 11px;
                                line-height: 1.8;
                            ">
                                <p>
                                    <strong style="color: #334155;">
                                        Gmail
                                    </strong><br>
                                    Host: smtp.gmail.com<br>
                                    Port: 587<br>
                                    Enkripsi: TLS
                                </p>

                                <p>
                                    <strong style="color: #334155;">
                                        SMTP SSL
                                    </strong><br>
                                    Port yang umum digunakan: 465<br>
                                    Enkripsi: SSL
                                </p>

                                <p class="mb-0">
                                    Nilai di atas merupakan contoh umum.
                                    Gunakan detail SMTP sesuai penyedia
                                    email yang digunakan.
                                </p>
                            </div>

                        </div>

                    </div>


                    <div class="card smtp-card">

                        <div class="card-body">

                            <div style="
                                color: #006a37;
                                font-size: 13px;
                                font-weight: 700;
                                margin-bottom: 10px;
                            ">
                                <i class="fas fa-lock mr-1"></i>
                                Keamanan
                            </div>

                            <div style="
                                color: #64748b;
                                font-size: 11px;
                                line-height: 1.8;
                            ">
                                <p>
                                    Gunakan password aplikasi atau
                                    kredensial khusus SMTP jika
                                    disediakan oleh penyedia email.
                                </p>

                                <p class="mb-0">
                                    Jangan membagikan password SMTP
                                    kepada pihak yang tidak berwenang.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('footer'); ?>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<script>
    $(document).ready(function () {

        /*
         * CSRF TOKEN
         */
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        /*
         * TOGGLE PASSWORD
         */
        $('#toggle-password').on('click', function () {

            var input = $('#mail_password');
            var icon = $(this).find('i');

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }

        });


        /*
         * UTILITAS: AMBIL PESAN ERROR VALIDASI
         */
        function getErrorMessage(xhr, fallback) {

            if (
                xhr.responseJSON &&
                xhr.responseJSON.errors
            ) {
                var errors = xhr.responseJSON.errors;
                var firstError = Object.values(errors)[0];

                if (firstError && firstError.length > 0) {
                    return firstError[0];
                }
            }

            if (
                xhr.responseJSON &&
                xhr.responseJSON.message
            ) {
                return xhr.responseJSON.message;
            }

            return fallback;
        }


        /*
         * UTILITAS: STATUS HASIL TES
         */
        function showTestStatus(type, message) {

            var box = $('#smtp-test-status');

            box.removeClass('success error')
               .addClass(type)
               .text(message)
               .show();

        }


        /*
         * SIMPAN KONFIGURASI SMTP
         */
        $('#btn-save-smtp').on('click', function () {

            var button = $(this);
            var form = $('#form-smtp-config')[0];

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            var formData = {
                mail_host: $('#mail_host').val().trim(),
                mail_port: $('#mail_port').val(),
                mail_encryption: $('#mail_encryption').val(),
                mail_username: $('#mail_username').val().trim(),
                mail_password: $('#mail_password').val(),
                mail_from_address: $('#mail_from_address').val().trim(),
                mail_from_name: $('#mail_from_name').val().trim(),
                status: $('#status').is(':checked') ? 1 : 0,
                deskripsi: $('#deskripsi').val()
            };

            button.prop('disabled', true)
                .html(
                    '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...'
                );

            $.ajax({

                url: "<?php echo e(route('admin.smtp.save')); ?>",

                type: 'POST',

                data: formData,

                success: function (response) {

                    if (response.success) {

                        /*
                         * Password dikosongkan kembali
                         * setelah penyimpanan berhasil.
                         */
                        $('#mail_password').val('');
                        $('#mail_password').attr(
                            'placeholder',
                            'Kosongkan jika tidak ingin mengubah password'
                        );
                        $('#mail_password').prop('required', false);

                        $('#smtp-test-status')
                            .removeClass('success error')
                            .hide();

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            confirmButtonColor: '#006a37',
                            confirmButtonText: 'OK'
                        }).then(function () {
                            /*
                             * Perbarui badge status dari server
                             * dengan memuat ulang halaman hanya
                             * setelah pengguna menutup notifikasi.
                             */
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menyimpan',
                            text: response.message || 'Konfigurasi gagal disimpan.',
                            confirmButtonColor: '#006a37'
                        });

                    }

                },

                error: function (xhr) {

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: getErrorMessage(
                            xhr,
                            'Terjadi kesalahan saat menyimpan konfigurasi SMTP.'
                        ),
                        confirmButtonColor: '#006a37'
                    });

                },

                complete: function () {

                    button.prop('disabled', false)
                        .html(
                            '<i class="fas fa-save mr-1"></i> Simpan Konfigurasi'
                        );

                }

            });

        });


        /*
         * TES KIRIM EMAIL
         */
        $('#btn-test-smtp').on('click', function () {

            var button = $(this);
            var email = $('#test_email').val().trim();

            $('#smtp-test-status')
                .removeClass('success error')
                .hide();

            if (!email) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Email Tujuan Belum Diisi',
                    text: 'Masukkan alamat email tujuan untuk melakukan tes.',
                    confirmButtonColor: '#006a37'
                });

                $('#test_email').focus();

                return;
            }

            var emailInput = document.getElementById('test_email');

            if (!emailInput.checkValidity()) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Format Email Tidak Valid',
                    text: 'Periksa kembali alamat email tujuan.',
                    confirmButtonColor: '#006a37'
                });

                $('#test_email').focus();

                return;
            }

            button.prop('disabled', true)
                .html(
                    '<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim...'
                );

            showTestStatus(
                'success',
                'Sedang mengirim email tes. Mohon tunggu...'
            );

            $.ajax({

                url: "<?php echo e(route('admin.smtp.test')); ?>",

                type: 'POST',

                data: {
                    test_email: email
                },

                success: function (response) {

                    if (response.success) {

                        showTestStatus(
                            'success',
                            response.message
                        );

                        Swal.fire({
                            icon: 'success',
                            title: 'Email Berhasil Dikirim',
                            text: response.message,
                            confirmButtonColor: '#006a37'
                        });

                    } else {

                        showTestStatus(
                            'error',
                            response.message || 'Email tes gagal dikirim.'
                        );

                        Swal.fire({
                            icon: 'error',
                            title: 'Pengiriman Gagal',
                            text: response.message || 'Email tes gagal dikirim.',
                            confirmButtonColor: '#006a37'
                        });

                    }

                },

                error: function (xhr) {

                    var message = getErrorMessage(
                        xhr,
                        'Terjadi kesalahan saat mengirim email tes.'
                    );

                    showTestStatus('error', message);

                    Swal.fire({
                        icon: 'error',
                        title: 'Tes Email Gagal',
                        text: message,
                        confirmButtonColor: '#006a37'
                    });

                },

                complete: function () {

                    button.prop('disabled', false)
                        .html(
                            '<i class="fas fa-paper-plane mr-1"></i> Tes Kirim Email'
                        );

                }

            });

        });

    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/pent6488/machine/resources/views/smtp.blade.php ENDPATH**/ ?>