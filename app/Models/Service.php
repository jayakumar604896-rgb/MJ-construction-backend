<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'category',
        'short_desc',
        'full_desc',
        'hero_image',
        'image',
        'features',
        'specifications',
        'deliverables',
        'est_timeline',
        'cost_per_sqft_range',
        'faqs',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'specifications' => 'array',
        'deliverables' => 'array',
        'faqs' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
