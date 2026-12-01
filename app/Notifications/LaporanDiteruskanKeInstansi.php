<?php

namespace App\Notifications;

use App\Models\PenugasanLaporan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LaporanDiteruskanKeInstansi extends Notification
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

        return (new MailMessage)
            ->subject('Penugasan Laporan Baru: #' . $laporan->kode_pelacakan)
            ->greeting('Halo, ' . ($notifiable->nama ?? 'Pihak Instansi'))
            ->line('Admin telah meneruskan sebuah laporan kasus untuk ditindaklanjuti oleh instansi Anda.')
            ->line('Kode Laporan: ' . $laporan->kode_pelacakan)
            ->line('Kategori Kasus: ' . $laporan->jenisKasusLabel())
            ->line('Batas Waktu Respons: ' . ($this->penugasan->batas_respons_at?->format('d M Y H:i') ?? '-'))
            ->action('Buka Detail Laporan', route('instansi.laporan.show', $this->penugasan->id))
            ->line('Mohon segera konfirmasi (terima atau tolak) laporan ini sebelum batas waktu berakhir.');
    }

    public function toArray(object $notifiable): array
    {
        $laporan = $this->penugasan->laporan;

        return [
            'penugasan_id'     => $this->penugasan->id,
            'laporan_id'       => $laporan->id,
            'kode_pelacakan'   => $laporan->kode_pelacakan,
            'jenis_kasus'      => $laporan->jenisKasusLabel(),
            'pesan'            => 'Laporan baru #' . $laporan->kode_pelacakan . ' telah diteruskan ke instansi Anda.',
            'batas_respons_at' => $this->penugasan->batas_respons_at?->toIso8601String(),
            'url'              => route('instansi.laporan.show', $this->penugasan->id),
        ];
    }
}
