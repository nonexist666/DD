<?php

namespace App\Models;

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
}
