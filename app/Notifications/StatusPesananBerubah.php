<?php

namespace App\Notifications;

use App\Models\Pesanan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusPesananBerubah extends Notification
{
    public function __construct(public Pesanan $pesanan) {}

    public function via($notifiable): array
    {
        // hormati pengaturan user (default aktif)
        $aktif = $notifiable->preferensi['notif']['status'] ?? true;

        return $aktif ? ['database', 'mail'] : [];
    }

    public function toMail($notifiable): MailMessage
    {
        $en = ($notifiable->preferensi['bahasa_notif'] ?? 'id') === 'en';

        $judul = $en ? 'Your order status has changed' : 'Status pesananmu berubah';
        $isi   = $en
            ? "Order #{$this->pesanan->order_id} is now: {$this->pesanan->label_status}."
            : "Pesanan #{$this->pesanan->order_id} sekarang: {$this->pesanan->label_status}.";

        return (new MailMessage)->subject($judul)->line($isi);
    }

    public function toArray($notifiable): array
    {
        return [
            'pesanan_id' => $this->pesanan->id,
            'pesan' => "Pesanan #{$this->pesanan->order_id}: {$this->pesanan->label_status}",
        ];
    }
}