<?php

namespace App\Notifications;

use App\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentVerifiedNotification extends Notification
{
    use Queueable;
 
    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Pembayaran Diverifikasi',
            'message' => 'Pembayaran untuk pesanan ' . $this->order->order_number . ' telah diverifikasi. Silakan mulai mengerjakan pesanan.',
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
        ];
    }
}