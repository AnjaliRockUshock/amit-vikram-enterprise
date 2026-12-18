<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'sku',
        'description',
        'price',
        'unit',
        'image',
        'featured',
        'in_stock',
        'sort_order',
    ];

    protected $appends = [
        'image_url',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'price',
        'unit',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'featured' => 'boolean',
            'in_stock' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return url($this->image);
    }
}
