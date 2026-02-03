<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'icon',
    ];
    

    public function produks(): HasMany
    {
        return $this->HasMany(related: Produk::class);
    }

    public function setNameAtribute($value): void
    {
        $this->atributes['name'] = $value;
        $this->atributes['slug'] = str::slug(title: $value);
    }
}