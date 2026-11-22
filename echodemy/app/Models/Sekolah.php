<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sekolah extends Model
{
    use SoftDeletes;
    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';
    protected $fillable = [
        'nama',
        'npsn',
        'detail_alamat',
        'nomor_telepon',
        'email',
        'logo',
        'singkatan',
        'jenjang',
        'wilayah_kode',
        'is_active',
        'status',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_kode', 'kode');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    public function logs()
    {
        return $this->hasMany(Log::class);
    }

    public function kotaKabupaten(): ?string
    {
        if (! $this->wilayah_kode) {
            return null;
        }

        $segments = explode('.', $this->wilayah_kode);

        if (count($segments) < 2) {
            return null;
        }

        $kabKode = $segments[0] . '.' . $segments[1];

        return Wilayah::find($kabKode)?->nama;
    }

    public static function generateSingkatan(string $nama): string
    {
        $abaikan = ['dan', 'di', 'yang', 'of', 'the'];
        $kata = preg_split('/\s+/', trim(preg_replace('/[^A-Za-z0-9\s]/', '', $nama)));

        $inisial = collect($kata)
            ->filter()
            ->reject(fn($k) => in_array(strtolower($k), $abaikan))
            ->map(fn($k) => ctype_digit($k) ? $k : strtoupper(mb_substr($k, 0, 1)))
            ->join('');

        $dasar = substr($inisial ?: 'SKL', 0, 5);
        $kode = $dasar;
        $i = 1;

        while (static::withTrashed()->where('singkatan', $kode)->exists()) {
            $akhiran = (string) ++$i;
            $kode = substr($dasar, 0, 5 - strlen($akhiran)) . $akhiran;
        }

        return $kode;
    }
}
