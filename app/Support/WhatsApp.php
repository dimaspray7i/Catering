<?php

namespace App\Support;

use App\Services\SettingService;

/**
 * Builds wa.me links for a WhatsApp contact managed from the admin panel (Konten Website > Kontak).
 *
 * The default instance is the main contact for consultation and orders (settings "whatsapp_*"):
 * every order link of the site goes there. nutrition() is the nutrition consultant (settings "nutrition_whatsapp_*").
 */
class WhatsApp
{
    private ?self $nutrition = null;

    /** @param  string  $key  Settings prefix of the contact: "whatsapp" (main) or "nutrition_whatsapp". */
    public function __construct(private SettingService $settings, private string $key = 'whatsapp') {}

    /** The nutrition consultation contact (a separate number with its own name and greeting). */
    public function nutrition(): self
    {
        return $this->nutrition ??= new self($this->settings, 'nutrition_whatsapp');
    }

    /** Contact person, e.g. "Admin Vani". */
    public function name(): ?string
    {
        return $this->setting('name');
    }

    /** What the contact is for, e.g. "Konsultasi & Pemesanan". */
    public function role(): ?string
    {
        return $this->setting('role');
    }

    /** "Name — Role", or whichever of the two is set. */
    public function title(): ?string
    {
        return collect([$this->name(), $this->role()])->filter()->implode(' — ') ?: null;
    }

    public function description(): ?string
    {
        return $this->setting('description');
    }

    /** The contact number in international format (62xxxxxxxxx), as used by wa.me. */
    public function number(): ?string
    {
        return self::normalize($this->settings->get($this->key.'_number'));
    }

    /**
     * Normalizes a number as typed by the admin ("0821-…", "+62 821 …", "821…") to wa.me format:
     * digits only, Indonesian numbers with the 62 country code. Null when it cannot be a valid number.
     */
    public static function normalize(?string $input): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $input);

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

    /** Readable form of the number, e.g. "+62 821-6082-0641" (Indonesian mobile grouping 3-4-rest). */
    public function displayNumber(): ?string
    {
        $number = $this->number();
        if ($number === null) {
            return null;
        }
        if (! str_starts_with($number, '62')) {
            return '+'.$number;
        }
        $local = substr($number, 2);

        return '+62 '.implode('-', array_filter([substr($local, 0, 3), substr($local, 3, 4), substr($local, 7)], 'strlen'));
    }

    /** tel: link for calling the same number. */
    public function telLink(): ?string
    {
        return $this->number() ? 'tel:+'.$this->number() : null;
    }

    /** Generic chat link. Falls back to the contact page when no number is configured. */
    public function link(?string $message = null): string
    {
        $number = $this->number();
        if ($number === null) {
            return route('contact');
        }

        $message ??= (string) $this->setting('greeting');

        return 'https://wa.me/'.$number.($message !== '' ? '?text='.rawurlencode($message) : '');
    }

    /** Chat link with the contact's greeting followed by context, e.g. "Paket: Paket A". */
    public function linkAbout(string $context): string
    {
        return $this->link(trim($this->setting('greeting')."\n\n".$context));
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

        $greeting = $this->name() ? "Halo {$this->name()}, saya ingin konsultasi dan memesan catering {$brand}." : "Halo {$brand}, saya ingin konsultasi dan memesan catering.";
        $lines = [$greeting, '', "{$type}: {$name}"];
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
        $lines[] = 'Mohon konfirmasi apakah area tersebut masuk jangkauan pengiriman, serta biaya ongkirnya.';
        $lines[] = 'Mohon bantu konsultasi pilihan menu dan ketentuan pemesanannya. Terima kasih.';

        return $this->link(implode("\n", $lines));
    }

    /** Opens WhatsApp in a new tab; the contact-page fallback stays in the same tab. */
    public function linkAttributes(): string
    {
        return $this->isConfigured() ? ' target="_blank" rel="noopener"' : '';
    }

    private function setting(string $field): ?string
    {
        $value = trim((string) $this->settings->get($this->key.'_'.$field));

        return $value !== '' ? $value : null;
    }
}
