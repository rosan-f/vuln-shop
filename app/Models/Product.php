<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function getImageAttribute($value): ?string
    {
        if ($value) {
            return $value;
        }

        $images = [
            'headphones.png', 'usb-hub.png', 'keyboard.png',
            'monitor.png', 'ssd.png', 'webcam.png',
            'mouse.png', 'laptop-stand.png', 'desk-lamp.png',
        ];
        $index = max(0, ((int) ($this->attributes['id'] ?? 1)) - 1) % count($images);

        return 'images/products/' . $images[$index];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
