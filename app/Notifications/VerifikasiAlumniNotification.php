<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VerifikasiAlumniNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $aksi,
        public string $namaAlumni,
        public string $nim,
    ) {}

    /**
     * Saluran pengiriman notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan ke tabel notifications.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'judul' => 'Aktivitas Verifikasi Alumni',
            'pesan' => "{$this->namaAlumni} (NIM: {$this->nim}) {$this->aksi}.",
            'nama_alumni' => $this->namaAlumni,
            'nim' => $this->nim,
            'aksi' => $this->aksi,
            'url' => route('verifikasi.index'),
        ];
    }
}