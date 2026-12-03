<?php

namespace App\Models;

use App\Services\PackageService;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $guarded = ['id'];

    // Proteksi agar slug tidak bisa diubah saat update
    public static function boot()
    {
        parent::boot();
        static::updating(function ($invitation) {
            if ($invitation->isDirty('slug')) {
                throw new \Exception('Slug undangan bersifat permanen dan tidak dapat diubah.');
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function events()
    {
        return $this->hasMany(InvitationEvent::class);
    }

    public function galleries()
    {
        return $this->hasMany(InvitationGallery::class);
    }

    public function loveStories()
    {
        return $this->hasMany(LoveStory::class);
    }

    public function digitalWallets()
    {
        return $this->hasMany(DigitalWallet::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function rsvps()
    {
        return $this->hasMany(Rsvp::class);
    }

    public function wishes()
    {
        return $this->hasMany(Wish::class);
    }

    /**
     * Definisi lengkap paket undangan ini.
     *
     * @return array<string, mixed>
     */
    public function package(): array
    {
        return app(PackageService::class)->get($this->paket);
    }

    public function packageLabel(): string
    {
        return app(PackageService::class)->label($this->paket);
    }

    /**
     * Apakah paket undangan ini memiliki fitur tertentu.
     */
    public function hasPackageFeature(string $feature): bool
    {
        return app(PackageService::class)->hasFeature($this->paket, $feature);
    }

    /**
     * Batas pemakaian fitur pada paket ini. `null` berarti tanpa batas.
     */
    public function packageLimit(string $key): ?int
    {
        return app(PackageService::class)->limit($this->paket, $key);
    }
}
