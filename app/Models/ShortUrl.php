<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{


    protected $fillable = ['url', 'short_code', 'user_id', 'clicks'];

    /**
     * Get the user that owns the short URL.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the client associated with the short URL.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }


   
}
