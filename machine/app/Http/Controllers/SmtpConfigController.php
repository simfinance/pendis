<?php

namespace App\Http\Controllers;

use App\MasterSmtpConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Throwable;

class SmtpConfigController extends Controller
{
    /**
     * Menampilkan halaman konfigurasi SMTP.
     */
    public function index()
    {
        $smtpConfig = MasterSmtpConfig::withTrashed()
            ->find(1);

        return view('smtp', compact('smtpConfig'));
    }

    /**
     * Menyimpan atau memperbarui konfigurasi SMTP tunggal.
     */
    public function save(Request $request)
    {
        $existingConfig = MasterSmtpConfig::withTrashed()
            ->find(1);

        $passwordRules = $existingConfig
            ? 'nullable|string|min:8|max:255'
            : 'required|string|min:8|max:255';

        $validator = Validator::make($request->all(), [
            'mail_host' => [
                'required',
                'string',
                'max:255',
            ],
            'mail_port' => [
                'required',
                'integer',
                'between:1,65535',
            ],
            'mail_encryption' => [
                'required',
                'in:tls,ssl,none',
            ],
            'mail_username' => [
                'required',
                'string',
                'max:255',
            ],
            'mail_password' => $passwordRules,
            'mail_from_address' => [
                'required',
                'email',
                'max:255',
            ],
            'mail_from_name' => [
                'required',
                'string',
                'max:255',
            ],
            'status' => [
                'required',
                'in:0,1',
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'mail_host.required' =>
                'Host SMTP wajib diisi.',
            'mail_port.required' =>
                'Port SMTP wajib diisi.',
            'mail_port.between' =>
                'Port SMTP harus antara 1 sampai 65535.',
            'mail_encryption.in' =>
                'Pilihan enkripsi SMTP tidak valid.',
            'mail_username.required' =>
                'Username SMTP wajib diisi.',
            'mail_password.required' =>
                'Password SMTP wajib diisi.',
            'mail_password.min' =>
                'Password SMTP minimal 8 karakter.',
            'mail_from_address.required' =>
                'Email pengirim wajib diisi.',
            'mail_from_address.email' =>
                'Format email pengirim tidak valid.',
            'mail_from_name.required' =>
                'Nama pengirim wajib diisi.',
            'status.required' =>
                'Status konfigurasi wajib dipilih.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Periksa kembali data konfigurasi.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            $data = $validator->validated();

            $smtpConfig = MasterSmtpConfig::saveConfig($data);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Konfigurasi SMTP berhasil disimpan.',
                'data' => [
                    'id' => $smtpConfig->id,
                    'mail_host' => $smtpConfig->mail_host,
                    'mail_port' => $smtpConfig->mail_port,
                    'mail_encryption' =>
                        $smtpConfig->mail_encryption,
                    'mail_username' =>
                        $smtpConfig->mail_username,
                    'mail_from_address' =>
                        $smtpConfig->mail_from_address,
                    'mail_from_name' =>
                        $smtpConfig->mail_from_name,
                    'status' => $smtpConfig->status,
                ],
            ]);
        } catch (Throwable $e) {
            DB::rollBack();

            report($e);

            return response()->json([
                'success' => false,
                'message' =>
                    'Gagal menyimpan konfigurasi SMTP.',
            ], 500);
        }
    }

    /**
     * Mengirim email tes menggunakan konfigurasi SMTP
     * tunggal yang telah tersimpan.
     */
    
    public function test(Request $request)
    {
        $validated = $request->validate([
            'test_email' => 'required|email|max:255',
        ]);

        $smtpConfig = MasterSmtpConfig::getConfig();

        if (!$smtpConfig) {
            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi SMTP belum aktif atau belum tersedia.',
            ], 422);
        }

        try {
            $this->applySmtpConfig($smtpConfig);

            \Illuminate\Support\Facades\Mail::raw(
                'Ini adalah email tes dari Pendis Connect. Jika Anda menerima email ini, konfigurasi SMTP berhasil digunakan.',
                function ($message) use ($validated, $smtpConfig) {
                    $message->to($validated['test_email'])
                        ->from(
                            $smtpConfig->mail_from_address,
                            $smtpConfig->mail_from_name
                        )
                        ->subject('Tes Email Pendis Connect');
                }
            );

            return response()->json([
                'success' => true,
                'message' => 'Email tes berhasil dikirim.',
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('SMTP test gagal', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Email tes gagal dikirim. Periksa konfigurasi SMTP dan koneksi server.',
            ], 500);
        }
    }
    
    private function applySmtpConfig($smtpConfig)
    {
        config([
            'mail.driver' => 'smtp',
            'mail.host' => $smtpConfig->mail_host,
            'mail.port' => (int) $smtpConfig->mail_port,
            'mail.encryption' => $smtpConfig->mail_encryption === 'none'
                ? null
                : $smtpConfig->mail_encryption,
            'mail.username' => $smtpConfig->mail_username,
            'mail.password' => $smtpConfig->mail_password,
            'mail.from.address' => $smtpConfig->mail_from_address,
            'mail.from.name' => $smtpConfig->mail_from_name,
        ]);
    }
}