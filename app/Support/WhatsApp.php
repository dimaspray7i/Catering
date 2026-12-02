<?php

namespace App\Support;

use App\Services\SettingService;

/**
 * Builds wa.me links using the WhatsApp number managed from the admin panel.
 */
class WhatsApp
{
    public function __construct(private SettingService $settings) {}

    /** Normalizes Indonesian numbers to international format (62xxxxxxxxx). */
    public function number(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->settings->get('whatsapp_number'));

        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return strlen($digits) >= 10 && strlen($digits) <= 15 ? $digits : null;
    }

    public function isConfigured(): bool
    {
        return $this->number() !== null;
    }

    /** Generic chat link. Falls back to the contact page when no number is configured. */
    public function link(?string $message = null): string
    {
        $number = $this->number();
        if ($number === null) {
            return route('contact');
        }

        $message ??= (string) $this->settings->get('whatsapp_greeting', '');

        return 'https://wa.me/'.$number.($message !== '' ? '?text='.rawurlencode($message) : '');
    }

    /**
     * Order/consultation link with the item name and price prefilled.
     * $details holds optional customer choices (label => value), e.g. Durasi, Jumlah meal, Area pengiriman.
     * Shipping costs are never calculated here: the customer asks, the business confirms.
     *
     * @param  array<string, string|int|null>  $details
     */
    public function orderLink(string $type, string $name, ?int $price, ?string $priceUnit = null, array $details = []): string
    {
        $brand = (string) $this->settings->get('site_name', config('app.name'));
        $price = Text::rupiah($price);

        $lines = ["Halo {$brand}, saya ingin konsultasi dan memesan catering.", '', "{$type}: {$name}"];
        // The price line is only included when a price has been set by the admin.
        if ($price !== null) {
            $lines[] = 'Harga: '.$price.(filled($priceUnit) ? ' / '.ltrim($priceUnit, '/ ') : '');
        }
        foreach ($details as $label => $value) {
            if (filled($value) && $label !== 'Area pengiriman') {
                $lines[] = "{$label}: {$value}";
            }
        }
        $lines[] = '';
        $lines[] = 'Area pengiriman saya: '.($details['Area pengiriman'] ?? '');
        $lines[] = 'Apakah area tersebut masuk jangkauan pengiriman dan mendapatkan gratis ongkir?';
        $lines[] = 'Mohon bantu konsultasi pilihan menu dan ketentuan pemesanannya. Terima kasih.';

        return $this->link(implode("\n", $lines));
    }
    /** Opens WhatsApp in a new tab; the contact-page fallback stays in the same tab. */
    public function linkAttributes(): string
    {
        return $this->isConfigured() ? ' target="_blank" rel="noopener"' : '';
    }
}
