<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public Booking $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable): array
    {
        return ['mail']; // email message
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Confirmed ✅')
            ->greeting("Hi {$notifiable->name},")
            ->line("Your booking (#{$this->booking->id}) is confirmed.")
            ->line("Ticket ID: {$this->booking->ticket_id}")
            ->line("Quantity: {$this->booking->quantity}")
            ->line("Status: {$this->booking->status}")
            ->line("Thank you for booking!");
    }
}
