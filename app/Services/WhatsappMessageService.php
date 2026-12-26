<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\WhatsappTemplate;

class WhatsappMessageService
{
    /**
     * Membuat pesan WhatsApp berdasarkan template aktif.
     */
    public function generate(
        string $eventKey,
        Booking $booking,
        ?string $paymentStatus = null
    ): ?string {

        $template = WhatsappTemplate::where(
            'event_key',
            $eventKey
        )
        ->where('is_active', true)
        ->first();

        // Jika template tidak ditemukan atau tidak aktif.
        if (!$template) {
            return null;
        }

        $placeholders = [
            '{{booking_code}}' => $booking->booking_code,
            '{{customer_name}}' => $booking->customer_name,
            '{{whatsapp_number}}' => $booking->whatsapp_number,
            '{{booking_status}}' => $booking->booking_status,
            '{{payment_status}}' => $paymentStatus ?? '-',
            '{{total_amount}}' => 'Rp ' . number_format(
                (float) $booking->total_amount,
                0,
                ',',
                '.'
            ),
            '{{rental_start_date}}' => $booking->rental_start_date
                ? $booking->rental_start_date->format('d-m-Y')
                : '-',
        ];

        return str_replace(
            array_keys($placeholders),
            array_values($placeholders),
            $template->message_body
        );
    }
}
