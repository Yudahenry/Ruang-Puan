<?php

namespace App\Notifications;

use App\Models\PenugasanLaporan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuktiDisetujui extends Notification
{
    use Queueable;

    public PenugasanLaporan $penugasan;
    public ?string $catatanAdmin;

    public function __construct(PenugasanLaporan $penugasan, ?string $catatanAdmin = null)
    {
        $this->penugasan = $penugasan;
        $this->catatanAdmin = $catatanAdmin;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $laporan = $this->penugasan->laporan;

        $mail = (new MailMessage)
            ->subject('Bukti Penanganan Disetujui - Laporan #' . $laporan->kode_pelacakan . ' Selesai')
            ->greeting('Halo, ' . ($notifiable->nama ?? 'Pihak Instansi'))
            ->line('Bukti penanganan yang Anda ajukan untuk laporan #' . $laporan->kode_pelacakan . ' telah DISETUJUI oleh Admin.')
            ->line('Status laporan kini resmi dinyatakan SELESAI.');

        if (!empty($this->catatanAdmin)) {
            $mail->line('Catatan Admin: ' . $this->catatanAdmin);
        }

        return $mail->action('Lihat Detail Penugasan', route('instansi.laporan.show', $this->penugasan->id))
                    ->line('Terima kasih atas kerja sama dan dedikasi instansi Anda dalam mendampingi korban.');
    }

    public function toArray(object $notifiable): array
    {
        $laporan = $this->penugasan->laporan;

        return [
            'penugasan_id'   => $this->penugasan->id,
            'laporan_id'     => $laporan->id,
            'kode_pelacakan' => $laporan->kode_pelacakan,
            'pesan'          => "Bukti penanganan laporan #{$laporan->kode_pelacakan} telah disetujui Admin. Laporan resmi selesai.",
            'catatan_admin'  => $this->catatanAdmin,
            'url'            => route('instansi.laporan.show', $this->penugasan->id),
        ];
    }
}
