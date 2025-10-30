<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{

    protected $fillable = ['name', 'email', 'user_id'];


    public function users()
    {
        return $this->hasMany(User::class, 'company_id')->with('hitUrls');
    }

    public function hitUrls()
    {
        return $this->hasMany(ShortUrl::class, 'company_id', 'id')
            ->select('id', 'company_id', 'clicks');
    }

    public function shortUrls()
    {
        return $this->hasMany(ShortUrl::class, 'company_id', 'id');
    }
}
