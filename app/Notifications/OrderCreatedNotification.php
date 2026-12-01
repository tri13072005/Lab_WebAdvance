<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Order received: :code', ['code' => $this->order->code]))
            ->greeting(__('Hello :name,', ['name' => $this->order->full_name]))
            ->line(__('We have received your order and will get started right away.'))
            ->line(__('Your order number is :code.', ['code' => $this->order->code]))
            ->action(__('View order confirmation'), $this->order->getCheckoutConfirmationPath())
            ->line(__('Thank you for choosing Coffee & Co.'));
    }
}
