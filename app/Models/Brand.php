<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Suppor\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug';
        'logo',
    ];
    public function setNameAttribute($value):void
    {
        $this->atributes['name'] = $value
        $this->atributes['slug'] = Str::slug(title: $value);
    }

    public function produks(): HasMany
    {
        return $this->hasMany(related: produk::class);
    }
}
