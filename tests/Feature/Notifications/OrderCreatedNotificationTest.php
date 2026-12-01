<?php

namespace Tests\Feature\Notifications;

use App\Models\Order;
use App\Notifications\OrderCreatedNotification;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrderCreatedNotificationTest extends TestCase
{
    use DatabaseMigrations;

    public function test_checkout_sends_the_order_notification_to_the_order_email(): void
    {
        Notification::fake();

        $userId = 'notification-guest-42';
        $cart = $this->createCartWithItems(3, ['user_id' => $userId]);
        $payload = [
            'full_name' => 'John Doe',
            'phone_number' => '+84111122222',
            'email' => 'john@example.com',
            'shipping_address' => '1 Coffee Street, Hanoi',
        ];

        $this->withSession(['user_id' => $userId])
            ->post(route('checkout.store'), $payload);

        $order = Order::query()->where('cart_id', $cart->id)->firstOrFail();

        Notification::assertSentOnDemand(
            OrderCreatedNotification::class,
            fn (OrderCreatedNotification $notification, array $channels, object $notifiable): bool => $notifiable instanceof AnonymousNotifiable
                && array_key_first($notifiable->routes['mail']) === $order->email,
        );
    }
}
