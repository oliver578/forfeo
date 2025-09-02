<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name', 
        'description',
        'preview_image',
        'category',
        'price_modifier',
        'is_active',
        'sort_order',
        'config'
    ];

    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean',
        'price_modifier' => 'decimal:2'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get config value with default
     */
    public function getConfigValue($key, $default = null)
    {
        return data_get($this->config, $key, $default);
    }
}
