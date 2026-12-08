<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class MasterSmtpConfig extends Model
{
    use SoftDeletes;

    /**
     * Nama tabel.
     */
    protected $table = 'master_smtp_configs';

    /**
     * Primary key.
     */
    protected $primaryKey = 'id';

    /**
     * Tipe primary key.
     */
    protected $keyType = 'int';

    /**
     * Primary key tidak menggunakan auto increment.
     * ID konfigurasi tunggal selalu 1.
     */
    public $incrementing = false;

    /**
     * Kolom yang boleh diisi secara mass assignment.
     */
    protected $fillable = [
        'mail_host',
        'mail_port',
        'mail_encryption',
        'mail_username',
        'mail_password',
        'mail_from_address',
        'mail_from_name',
        'status',
        'deskripsi',
    ];

    /**
     * Kolom yang tidak boleh ditampilkan dalam
     * hasil serialisasi model.
     */
    protected $hidden = [
        'mail_password',
    ];

    /**
     * Casting tipe data.
     */
    protected $casts = [
        'id' => 'integer',
        'mail_port' => 'integer',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Enkripsi password SMTP sebelum disimpan.
     */
    public function setMailPasswordAttribute($value)
    {
        if ($value !== null && $value !== '') {
            $this->attributes['mail_password'] =
                Crypt::encryptString($value);
        }
    }

    /**
     * Dekripsi password SMTP ketika dibaca.
     */
    public function getMailPasswordAttribute($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Crypt::decryptString($value);
    }

    /**
     * Mengambil konfigurasi SMTP tunggal.
     *
     * Mengembalikan null jika belum dikonfigurasi,
     * dinonaktifkan, atau sudah dihapus.
     */
    public static function getConfig()
    {
        return static::where('id', 1)
            ->where('status', 1)
            ->first();
    }

    /**
     * Mengambil record tunggal untuk diperbarui.
     *
     * Jika belum ada, siapkan instance baru
     * dengan ID tetap 1.
     */
    public static function getConfigForUpdate()
    {
        return static::firstOrNew([
            'id' => 1,
        ]);
    }

    /**
     * Menyimpan atau memperbarui konfigurasi tunggal.
     *
     * Password kosong saat update tidak akan
     * menimpa password yang sudah tersimpan.
     */
    public static function saveConfig(array $data)
    {
        $config = static::withTrashed()->find(1);

        if (!$config) {
            $config = new static();
            $config->id = 1;
        }

        if ($config->trashed()) {
            $config->restore();
        }

        if (
            !isset($data['mail_password']) ||
            $data['mail_password'] === ''
        ) {
            unset($data['mail_password']);
        }

        $config->fill($data);
        $config->save();

        return $config;
    }
}