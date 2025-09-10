<?php

namespace App\Notifications;

use App\Models\MultiBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class MultiBookingStatusUpdated extends Notification
{
    use Queueable;

    protected $booking;

    /**
     * Create a new notification instance.
     *
     * @param MultiBooking $booking
     */
    public function __construct(MultiBooking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail']; // Add 'database' if you want to store notifications
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
                    ->subject('Multi-Booking Status Updated')
                    ->greeting('Hello ' . ($notifiable->name ?? 'User') . ',')
                    ->line('Your multi-booking (ID: Multi-' . $this->booking->id . ') has been approved.')
                    ->line('New Status: ' . ucfirst($this->booking->status))
                    ->line('Logistics Fee: ₦' . number_format($this->booking->logistics_fee ?? 0, 2))
                    ->line('Handling Fee: ₦' . number_format($this->booking->handling_fee ?? 0, 2))
                    ->line('Caution Fee: ₦' . number_format($this->booking->caution_fee ?? 0, 2))
                    ->line('Thank you for using our service!');

        // Add action button for bookings.my-bookings route if it exists
        if (in_array('bookings.my-bookings', array_keys(\Route::getRoutes()->getRoutesByName()))) {
            $mail->action('Click to See Details', route('bookings.my-bookings'));
        }

        return $mail;
    }

    /**
     * Get the array representation of the notification (for database storage, if needed).
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'status' => $this->booking->status,
            'logistics_fee' => $this->booking->logistics_fee ?? 0,
            'handling_fee' => $this->booking->handling_fee ?? 0,
            'caution_fee' => $this->booking->caution_fee ?? 0,
            'message' => 'Your multi-booking status has been updated to ' . ucfirst($this->booking->status) . '.',
        ];
    }
}