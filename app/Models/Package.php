<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'badge',
        'tagline',
        'description',
        'price_per_sqft',
        'recommended_for',
        'is_popular',
        'features',
        'detailed_specs',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'detailed_specs' => 'array',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
