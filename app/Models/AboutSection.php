<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'main_description',
        'secondary_description',
        'years_experience',
        'completed_projects',
        'happy_clients',
        'expert_workers',
        'mission',
        'vision',
        'image_1',
        'image_2',
    ];
}
