<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationGallery extends Model
{
    protected $guarded = ['id'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
