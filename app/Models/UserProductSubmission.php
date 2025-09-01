<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProductSubmission extends Model
{
    use HasFactory;

    protected $table = 'products'; // table ka naam jo migration me banaya hai

    protected $fillable = [
        'name',
        'description',
        'thumbnail',
        'thumbnail_url',
        'video_link',
        'links',
        'tags',
        'user_id',
    ];

    protected $casts = [
        'links' => 'array',
        'tags'  => 'array',
    ];
}
