<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\PermintaanSurat;

class SuratSelesaiNotification extends Notification
{
    use Queueable;

    protected $permintaan;

    public function __construct(PermintaanSurat $permintaan)
    {
        $this->permintaan = $permintaan;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Permintaan surat Anda (' . $this->permintaan->jenis_surat . ') telah selesai diproses.',
            'url' => route('surat-selesai.index'), // arahkan ke halaman daftar surat selesai
            'permintaan_surat_id' => $this->permintaan->id,
        ];
    }
}