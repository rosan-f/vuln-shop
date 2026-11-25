<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    // Mass assignment vulnerability - no protection
    protected $guarded = [];

    // Store password as md5 intentionally
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = md5($value);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function uploads()
    {
        return $this->hasMany(Upload::class);
    }
}
