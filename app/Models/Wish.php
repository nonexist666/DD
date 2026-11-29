<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    protected $fillable = [
        'invitation_id',
        'nama',
        'pesan', // Sesuaikan dengan nama kolom di database (pesan / ucapan)
        'is_visible',
    ];
}
