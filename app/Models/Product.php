<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','name','image_url','description','price'];

    protected static function booted(): void {
        static::creating(function ($product) {
            if (! $product->id) $product->id = (string) Str::uuid();
        });
    }

    // Price helpers (cents → money)
    public function priceMoney(): string {
        return sprintf('$%0.2f', $this->price / 100);
    }
}
