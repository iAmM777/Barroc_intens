<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReminder extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Invoice $invoice) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Betalingsherinnering factuur '.$this->invoice->invoice_number)
            ->greeting('Betalingsherinnering')
            ->line('Onze administratie heeft nog geen betaling ontvangen voor factuur '.$this->invoice->invoice_number.'.')
            ->line('Openstaand bedrag: EUR '.number_format((float) $this->invoice->total_amount, 2, ',', '.'))
            ->line('Gelieve het openstaande bedrag zo snel mogelijk te voldoen.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
