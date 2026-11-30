<?php

namespace App\Notifications;

use App\Models\PenugasanLaporan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuktiMenungguVerifikasi extends Notification
{
    use Queueable;

    public PenugasanLaporan $penugasan;

    public function __construct(PenugasanLaporan $penugasan)
    {
        $this->penugasan = $penugasan;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $laporan = $this->penugasan->laporan;
        $instansi = $this->penugasan->instansi;

        return (new MailMessage)
            ->subject('Bukti Penanganan Menunggu Verifikasi: #' . $laporan->kode_pelacakan)
            ->greeting('Halo, ' . ($notifiable->nama ?? 'Admin'))
            ->line("Instansi {$instansi->nama} telah menandai penanganan laporan #{$laporan->kode_pelacakan} selesai dan mengunggah bukti penanganan.")
            ->line('Catatan Instansi: ' . ($this->penugasan->catatan_instansi ?: '-'))
            ->action('Periksa Bukti Laporan', route('admin.laporan.show', $laporan->id))
            ->line('Silakan periksa galeri bukti penanganan untuk menyetujui atau menolak penyelesaian laporan.');
    }

    public function toArray(object $notifiable): array
    {
        $laporan = $this->penugasan->laporan;
        $instansi = $this->penugasan->instansi;

        return [
            'penugasan_id'   => $this->penugasan->id,
            'laporan_id'     => $laporan->id,
            'kode_pelacakan' => $laporan->kode_pelacakan,
            'instansi_nama'  => $instansi->nama,
            'pesan'          => "Instansi {$instansi->nama} telah mengunggah bukti penanganan untuk laporan #{$laporan->kode_pelacakan} dan menunggu verifikasi Anda.",
            'url'            => route('admin.laporan.show', $laporan->id),
        ];
    }
}
