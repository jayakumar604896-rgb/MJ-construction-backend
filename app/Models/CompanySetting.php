<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'tagline',
        'logo',
        'phone',
        'email',
        'address',
        'whatsapp_number',
        'google_maps_url',
        'social_links',
        'working_hours',
        'about_footer',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];
}
