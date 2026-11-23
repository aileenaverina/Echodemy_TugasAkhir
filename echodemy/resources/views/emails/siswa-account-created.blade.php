@php
    $judul = match ($alasan) {
        'email' => 'Email Akun Kamu Diperbarui',
        'reset' => 'Password Akun Orang Tua Diganti',
        default => 'Akun Siswa Kamu Sudah Aktif',
    };
@endphp
<x-mail::message>
# {{ $judul }}

Halo, {{ $siswa->nama_lengkap }}.

@if ($alasan === 'baru')
Berikut akun login untuk mengakses Echodemy:
@elseif ($alasan === 'email')
Karena email akun diubah, password siswa dan orang tua / wali ikut diganti. Berikut akun login terbaru:
@else
Berikut akun login terbaru untuk orang tua / wali:
@endif

@if ($siswaPassword)
**Akun Siswa**

- **Kode User:** {{ $siswa->kode_user }}
- **Password:** {{ $siswaPassword }}

@endif
**Akun Orang Tua / Wali**

- **Kode User:** {{ $ortu->kode_user }}
- **Password:** {{ $ortuPassword }}

<x-mail::button :url="route('login')">
Login Sekarang
</x-mail::button>

Berikan akun orang tua / wali kepada orang tua kamu agar bisa memantau nilai di Echodemy.

Terima kasih,<br>
Tim Echodemy
</x-mail::message>