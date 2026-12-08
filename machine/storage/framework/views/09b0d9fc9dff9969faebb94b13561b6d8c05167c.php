
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembaruan Status Pengajuan</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f7f5; font-family:Arial, Helvetica, sans-serif; color:#24352e;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f3f7f5; padding:30px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%; max-width:600px; background:#ffffff; border:1px solid #e1ebe5; border-radius:12px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="padding:26px 32px; background:#064e3b;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td style="vertical-align:middle;">
                                        <div style="font-size:12px; line-height:18px; letter-spacing:1.4px; color:#b9dfca; font-weight:bold; text-transform:uppercase;">
                                            Pendis Connect
                                        </div>
                                        <div style="margin-top:6px; font-size:22px; line-height:29px; color:#ffffff; font-weight:bold;">
                                            Pembaruan Status Pengajuan
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Intro -->
                    <tr>
                        <td style="padding:30px 32px 18px;">
                            <p style="margin:0 0 10px; font-size:15px; line-height:23px; color:#33483d;">
                                Halo,
                            </p>
                            <p style="margin:0; font-size:14px; line-height:23px; color:#53665b;">
                                Terdapat pembaruan status pada submission Anda. Berikut ringkasan informasi submission:
                            </p>
                        </td>
                    </tr>

                    <!-- Details -->
                    <tr>
                        <td style="padding:0 32px 24px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #dce9e1; border-radius:8px; overflow:hidden;">
                                <tr>
                                    <td colspan="2" style="padding:13px 16px; background:#edf6f0; border-bottom:1px solid #dce9e1;">
                                        <span style="font-size:12px; line-height:18px; font-weight:bold; letter-spacing:.7px; color:#17613f; text-transform:uppercase;">
                                            Informasi Pengajuan
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td width="38%" style="padding:13px 16px; border-bottom:1px solid #edf1ee; font-size:13px; line-height:20px; color:#718077;">
                                        Kode Pengajuan
                                    </td>
                                    <td style="padding:13px 16px; border-bottom:1px solid #edf1ee; font-size:14px; line-height:20px; font-weight:bold; color:#1f4532;">
                                        <?php echo e($kode_pengajuan); ?>

                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:13px 16px; border-bottom:1px solid #edf1ee; font-size:13px; line-height:20px; color:#718077;">
                                        Judul Pengajuan
                                    </td>
                                    <td style="padding:13px 16px; border-bottom:1px solid #edf1ee; font-size:14px; line-height:21px; font-weight:bold; color:#24352e;">
                                        <?php echo e($judul_pengajuan); ?>

                                    </td>
                                </tr>

                                <tr style="display: none;">
                                    <td style="padding:13px 16px; border-bottom:1px solid #edf1ee; font-size:13px; line-height:20px; color:#718077;">
                                        Jenis Pengajuan
                                    </td>
                                    <td style="padding:13px 16px; border-bottom:1px solid #edf1ee; font-size:14px; line-height:21px; color:#33483d;">
                                        <?php echo e($jenis_pengajuan); ?>

                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:13px 16px; border-bottom:1px solid #edf1ee; font-size:13px; line-height:20px; color:#718077;">
                                        Status
                                    </td>
                                    <td style="padding:13px 16px; border-bottom:1px solid #edf1ee;">
                                        <span style="display:inline-block; padding:5px 11px; background:#e7f4eb; border:1px solid #c5e4cf; border-radius:20px; font-size:12px; line-height:17px; font-weight:bold; color:#17613f;">
                                            <?php echo e($status); ?>

                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:13px 16px; font-size:13px; line-height:20px; color:#718077;">
                                        Waktu Pembaruan
                                    </td>
                                    <td style="padding:13px 16px; font-size:14px; line-height:21px; color:#33483d;">
                                        <?php echo e($waktu_pembaruan); ?>

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Note -->
                    <tr>
                        <td style="padding:0 32px 28px;">
                            <div style="padding:14px 16px; background:#f7faf8; border-left:3px solid #008746; border-radius:4px;">
                                <p style="margin:0; font-size:13px; line-height:21px; color:#53665b;">
                                    Email ini dikirim secara otomatis oleh sistem Pendis Connect sebagai pemberitahuan perubahan status pengajuan. Mohon tidak membalas email ini.
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:18px 32px; background:#f7faf8; border-top:1px solid #e6eee9; text-align:center;">
                            <p style="margin:0; font-size:12px; line-height:19px; color:#6e7e74;">
                                <strong style="color:#17613f;">Pendis Connect</strong><br>
                                Kementerian Agama Republik Indonesia
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html><?php /**PATH /home/pent6488/machine/resources/views/emails/submission-status.blade.php ENDPATH**/ ?>