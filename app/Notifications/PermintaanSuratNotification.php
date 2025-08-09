<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\PermintaanSurat;

class PermintaanSuratNotification extends Notification
{
    use Queueable;

    protected $permintaan;
    protected $mode; // 'baru' atau 'update'

    public function __construct(PermintaanSurat $permintaan, string $mode = 'baru')
    {
        $this->permintaan = $permintaan;
        $this->mode = $mode;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->mode === 'update'
                ? 'Permintaan surat dari ' . $this->permintaan->nama . ' telah diperbarui.'
                : 'Permintaan surat baru dari ' . $this->permintaan->nama,
            'url' => route('permintaan-surat.index', $this->permintaan->id),
            'permintaan_surat_id' => $this->permintaan->id,
            'mode' => $this->mode,
        ];
    }
}