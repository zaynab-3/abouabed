<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = ['platform', 'url'];

    public static function network(string $url): ?string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        foreach ([
            'instagram.com'=>'Instagram', 'facebook.com'=>'Facebook', 'fb.me'=>'Facebook',
            'x.com'=>'X', 'twitter.com'=>'X', 'wa.me'=>'WhatsApp', 'whatsapp.com'=>'WhatsApp',
            'youtube.com'=>'YouTube', 'youtu.be'=>'YouTube', 'tiktok.com'=>'TikTok',
            'snapchat.com'=>'Snapchat', 'linkedin.com'=>'LinkedIn', 't.me'=>'Telegram',
            'threads.net'=>'Threads', 'threads.com'=>'Threads', 'pinterest.com'=>'Pinterest',
            'maps.app.goo.gl'=>'Google Maps', 'maps.google.com'=>'Google Maps',
        ] as $domain => $name) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return $name;
            }
        }

        return null;
    }
}
