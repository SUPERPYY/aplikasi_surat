<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class SuratStatusNotification extends Notification
{
    protected $jenisSurat;
    protected $status;

    public function __construct($jenisSurat, $status)
    {
        $this->jenisSurat = $jenisSurat;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['whatsapp'];
    }

    public function toWhatsapp($notifiable)
    {
        $statusText = match ($this->status) {
            'disetujui' => "Permintaan Anda untuk surat *{$this->jenisSurat}* telah ✅ *DISETUJUI* oleh perangkat desa.\n\nSilakan datang ke kantor desa untuk pengambilan atau ikuti petunjuk selanjutnya di aplikasi.",
            'ditolak' => "Mohon maaf, permintaan Anda untuk surat *{$this->jenisSurat}* telah ❌ *DITOLAK* oleh perangkat desa.\n\nSilakan periksa kembali data atau hubungi petugas untuk informasi lebih lanjut.",
            default => "Permintaan Anda untuk surat *{$this->jenisSurat}* sedang kami proses. ⏳",
        };

        return "Halo, Bapak/Ibu {$notifiable->name} 👋\n\n{$statusText}\n\nTerima kasih telah menggunakan layanan surat online desa kami. 🙏";
    }
}
