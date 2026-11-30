<?php

namespace App\Notifications;

use App\Models\Laporan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LaporanStatusBerubah extends Notification
{
    use Queueable;

    public Laporan $laporan;
    public string $statusBaru;
    public ?string $keterangan;

    public function __construct(Laporan $laporan, string $statusBaru, ?string $keterangan = null)
    {
        $this->laporan = $laporan;
        $this->statusBaru = $statusBaru;
        $this->keterangan = $keterangan;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = Laporan::labelStatus($this->statusBaru);

        $mail = (new MailMessage)
            ->subject("Status Laporan #{$this->laporan->kode_pelacakan} Diperbarui: {$statusLabel}")
            ->greeting('Halo, ' . ($notifiable->nama ?? 'Pengguna Ruang Puan'))
            ->line("Status laporan Anda dengan kode #{$this->laporan->kode_pelacakan} telah diperbarui menjadi:")
            ->line("**{$statusLabel}**");

        if (!empty($this->keterangan)) {
            $mail->line("Keterangan: {$this->keterangan}");
        }

        return $mail->action('Lacak Status Laporan', route('pelaporan.lacak', $this->laporan->kode_pelacakan))
                    ->line('Kami terus mendampingi Anda di setiap proses pemulihan dan penanganan.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'laporan_id'     => $this->laporan->id,
            'kode_pelacakan' => $this->laporan->kode_pelacakan,
            'status_baru'    => $this->statusBaru,
            'status_label'   => Laporan::labelStatus($this->statusBaru),
            'keterangan'     => $this->keterangan,
            'pesan'          => "Status laporan #{$this->laporan->kode_pelacakan} berubah menjadi " . Laporan::labelStatus($this->statusBaru),
            'url'            => route('pelaporan.lacak', $this->laporan->kode_pelacakan),
        ];
    }
}
