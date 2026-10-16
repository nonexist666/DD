<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationEvent extends Model
{
    protected $guarded = ['id'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
