<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $guarded = ['id'];

    public function catalogs()
    {
        return $this->hasMany(Catalog::class);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }
}
