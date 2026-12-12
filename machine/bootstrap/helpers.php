<?php

use App\User;
use App\Status;
use App\History;
use App\MenuAkses;
use App\MasterMenu;
use App\JenisDokumen;
use App\MenuGroupAkses;
use App\MasterSmtpConfig;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

    function getMenuParent()
    {
        $akses  = new MenuAkses;
        $menu   = new MenuGroupAkses;

        $count  = $akses->where('userid', Auth::user()->user)->count();

        if($count == 0)
        {
            return view('errors.403');
        }

        $level  = $akses->where('userid', Auth::user()->user)->first()->menu_group_id;

        $data   = $menu
                ->select('menu_master.id AS id', 'menu_master.id_header as id_header', 'menu_master.nama_menu as nama_menu', 'menu_master.type_menu as type_menu', 'menu_master.icon as icon', 'menu_master.route_name as route_name', 'menu_master.class as class', 'menu_master.no_urut as no_urut')
                ->leftJoin('menu_master', 'menu_group_akses.menu_id', '=', 'menu_master.id')
                ->leftJoin('menu_group', 'menu_group_akses.group_id', '=', 'menu_group.id')
                ->leftJoin('menu_akses', 'menu_group.id', '=', 'menu_akses.menu_group_id')
                ->where(['type_menu' => 'header', 'userid' => Auth::user()->user])->orderBy('no_urut')->get();

        if($level == 1)
        {
            $menu = new MasterMenu;

            $data = $menu->where('type_menu', 'header')->orderBy('no_urut')->get();
        }

        return $data;
    }

    function getMenuChild($menu_id)
    {
        $akses  = new MenuAkses;
        $menu   = new MenuGroupAkses;

        $data   = $menu
                ->select('menu_master.id AS id', 'menu_master.id_header as id_header', 'menu_master.nama_menu as nama_menu', 'menu_master.type_menu as type_menu', 'menu_master.icon as icon', 'menu_master.route_name as route_name', 'menu_master.class as class', 'menu_master.no_urut as no_urut')
                ->leftJoin('menu_master', 'menu_group_akses.menu_id', '=', 'menu_master.id')
                ->leftJoin('menu_group', 'menu_group_akses.group_id', '=', 'menu_group.id')
                ->leftJoin('menu_akses', 'menu_group.id', '=', 'menu_akses.menu_group_id')
                ->where([
                    'type_menu' => 'child',
                    'userid' => Auth::user()->user,
                    'id_header' => $menu_id])->orderBy('no_urut')->get();

        $level  = $akses->where('userid', Auth::user()->user)->first()->menu_group_id;

        if($level == 1)
        {
            $menu   = new MasterMenu;

            $data   = $menu->where([
                'type_menu'     => 'child',
                'id_header'     => $menu_id
            ])->orderBy('no_urut')->get();
        }

        return $data;
    }

    function getModul($route_name)
    {
        $modul  = "";
        $menu   = new MasterMenu;
        $count  = $menu->where('route_name', $route_name)->count();

        if($count > 0)
        {
            $modul  = $menu->where('route_name', $route_name)->first()->modul;
        }

        return $modul;
    }

    function recordHistory($id_submission, $activity, $status, $catatan, $userid)
    {
        History::create([
            'id_submission' => $id_submission,
            'activity'      => $activity,
            'catatan'       => $catatan,
            'userid'        => $userid,
            'status_tujuan' => $status
        ]);    
    }

    function getNamaUser($userid)
    {
        $user = User::where('id', $userid)->first();

        return $user->nama;
    }

    function getNamaStatus($status_id, $column)
    {
        if ($status_id === 'completed' || $status_id === '0') {
            return $column === 'color' ? '#198754' : 'Selesai';
        }

        if ($status_id === 'rejected') {
            return $column === 'color' ? '#dc3545' : 'Ditolak';
        }

        $step = \\Illuminate\\Support\\Facades\\DB::table('workflow_config_steps')
            ->where('id', $status_id)
            ->first();

        if (!$step) {
            return $column === 'color' ? '#6c757d' : 'Tahap tidak tersedia';
        }

        return $column === 'color'
            ? '#0c6b3f'
            : $step->nama_tahapan;
    }

    function getJenisDokumen($id)
    {
        $dokumen = JenisDokumen::where('id', $id)->first();
        
        return $dokumen->nama_dokumen;
    }

    if (!function_exists('sendSubmissionStatusEmail')) {
        /**
         * Kirim email pemberitahuan perubahan status pengajuan.
         *
         * @param string $recipientEmail
         * @param array  $data
         * @return bool
         */
        function sendSubmissionStatusEmail($recipientEmail, array $data)
        {
            $required = [
                'kode_pengajuan',
                'judul_pengajuan',
                'jenis_pengajuan',
                'status',
                'waktu_pembaruan',
            ];

            foreach ($required as $key) {
                if (!isset($data[$key]) || trim((string) $data[$key]) === '') {
                    Log::warning('Email status pengajuan tidak dikirim: data tidak lengkap.', [
                        'field' => $key,
                    ]);

                    return false;
                }
            }

            if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
                Log::warning('Email status pengajuan tidak dikirim: alamat penerima tidak valid.');
                return false;
            }

            $smtpConfig = MasterSmtpConfig::getConfig();

            if (!$smtpConfig) {
                Log::warning('Email status pengajuan tidak dikirim: konfigurasi SMTP tidak aktif.');
                return false;
            }

            
            try {
                $transport = new \Swift_SmtpTransport(
                    $smtpConfig->mail_host,
                    (int) $smtpConfig->mail_port,
                    $smtpConfig->mail_encryption === 'none'
                        ? null
                        : $smtpConfig->mail_encryption
                );

                if (!empty($smtpConfig->mail_username)) {
                    $transport->setUsername($smtpConfig->mail_username);
                }

                if (!empty($smtpConfig->mail_password)) {
                    $transport->setPassword($smtpConfig->mail_password);
                }

                $mailer = new \Swift_Mailer($transport);

                $message = (new \Swift_Message(
                    'Pembaruan Status Pengajuan - ' . $data['kode_pengajuan']
                ))
                    ->setFrom([
                        $smtpConfig->mail_from_address => $smtpConfig->mail_from_name,
                    ])
                    ->setTo([$recipientEmail])
                    ->setBody(
                        view('emails.submission-status', [
                            'kode_pengajuan'  => $data['kode_pengajuan'],
                            'judul_pengajuan' => $data['judul_pengajuan'],
                            'jenis_pengajuan' => $data['jenis_pengajuan'],
                            'status'          => $data['status'],
                            'waktu_pembaruan' => $data['waktu_pembaruan'],
                        ])->render(),
                        'text/html'
                    );

                $mailer->send($message);

                return true;
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error(
                    'Gagal mengirim email perubahan status pengajuan.',
                    [
                        'exception' => get_class($e),
                        'message' => $e->getMessage(),
                        'kode_pengajuan' => $data['kode_pengajuan'] ?? null,
                    ]
                );

                return false;
            }
        }
    }