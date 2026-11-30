<?php

namespace App\Notifications;

use App\Models\PenugasanLaporan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuktiDitolak extends Notification
{
    use Queueable;

    public PenugasanLaporan $penugasan;
    public string $catatanAdmin;

    public function __construct(PenugasanLaporan $penugasan, string $catatanAdmin)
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

        return (new MailMessage)
            ->subject('Perhatian: Bukti Penanganan Ditolak - Laporan #' . $laporan->kode_pelacakan)
            ->greeting('Halo, ' . ($notifiable->nama ?? 'Pihak Instansi'))
            ->line('Bukti penanganan yang Anda ajukan untuk laporan #' . $laporan->kode_pelacakan . ' memerlukan perbaikan atau DITOLAK oleh Admin.')
            ->line('Catatan / Alasan Admin: ' . $this->catatanAdmin)
            ->line('Status penugasan dikembalikan ke "Sedang Ditangani".')
            ->action('Perbarui Bukti & Penanganan', route('instansi.laporan.show', $this->penugasan->id))
            ->line('Silakan lengkapi bukti atau tindakan sesuai instruksi Admin, kemudian tandai selesai kembali.');
    }

    public function toArray(object $notifiable): array
    {
        $laporan = $this->penugasan->laporan;

        return [
            'penugasan_id'   => $this->penugasan->id,
            'laporan_id'     => $laporan->id,
            'kode_pelacakan' => $laporan->kode_pelacakan,
            'pesan'          => "Bukti penanganan laporan #{$laporan->kode_pelacakan} ditolak oleh Admin. Catatan: {$this->catatanAdmin}",
            'catatan_admin'  => $this->catatanAdmin,
            'url'            => route('instansi.laporan.show', $this->penugasan->id),
        ];
    }
}
