<?php

namespace App\Notifications;

use App\Models\TicketOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class TicketOrderStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public TicketOrder $order,
    ) {}

    public static function sendSafely(TicketOrder $order): void
    {
        if (blank($order->buyer_email)) {
            return;
        }

        try {
            $order->loadMissing(['event', 'ticketType', 'tickets.event', 'tickets.ticketType', 'tickets.order']);

            NotificationFacade::route('mail', $order->buyer_email)
                ->notify(new static($order));
        } catch (\Throwable) {
            // Never block ticket purchase or admin verification if mail transport fails
        }
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;
        $eventTitle = $order->event?->title ?? 'Maths Exhibition';
        $tierName = $order->ticketType?->name ?? 'Pass';
        $trackingUrl = route('ticket-orders.show', ['orderCode' => $order->order_code]);

        $mail = (new MailMessage)
            ->greeting("Hello {$order->buyer_name},");

        if ($order->status === TicketOrder::STATUS_VERIFIED) {
            $mail
                ->subject("Your Exhibition Passes Are Ready — {$order->order_code}")
                ->line("Your ticket order **{$order->order_code}** ({$order->quantity}x {$tierName}) for **{$eventTitle}** is confirmed!")
                ->line('Your QR entry passes are attached to this email as a PDF. You can also view or download them anytime using the button below:')
                ->action('View & Download Passes', $trackingUrl);

            if ($order->tickets->isNotEmpty()) {
                $pdfBinary = Pdf::loadView('tickets.pdf', [
                    'tickets' => $order->tickets,
                    'title' => "Order {$order->order_code} Tickets",
                ])
                    ->setPaper('a5', 'portrait')
                    ->output();

                $mail->attachData($pdfBinary, "tickets-{$order->order_code}.pdf", [
                    'mime' => 'application/pdf',
                ]);
            }
        } elseif ($order->status === TicketOrder::STATUS_REJECTED) {
            $reason = $order->rejection_reason ?: 'Payment could not be verified.';

            $mail
                ->subject("Ticket Order Update — {$order->order_code}")
                ->line("We could not confirm your ticket order **{$order->order_code}** for **{$eventTitle}**.")
                ->line("Reason: {$reason}")
                ->action('View Order Status', $trackingUrl);
        } else {
            $mail
                ->subject("Ticket Order Received — {$order->order_code}")
                ->line("Thank you! We received your ticket order **{$order->order_code}** ({$order->quantity}x {$tierName}) for **{$eventTitle}**.")
                ->line('Our team is reviewing your payment proof. Bookmark or use the link below anytime to check your status and download your QR passes once verified:')
                ->action('Track My Tickets', $trackingUrl);
        }

        return $mail->line("Order Reference: {$order->order_code}");
    }
}
