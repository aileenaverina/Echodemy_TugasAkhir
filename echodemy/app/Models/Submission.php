<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Submission extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'latihan_id',
        'user_id',
        'file',
        'nilai',
        'status',
        'nilai_akhir',
    ];

    public function latihan()
    {
        return $this->belongsTo(Latihan::class, 'latihan_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function batasSelesai(): Carbon
    {
        $akhir = $this->created_at->copy()->addMinutes($this->latihan->waktu_kerja);
        $deadline = $this->latihan->batas_waktu;

        return $deadline && $deadline->lessThan($akhir) ? $deadline->copy() : $akhir;
    }
}
