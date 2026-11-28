<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'logo',
        'phone',
        'email',
        'address',
        'facebook',
        'instagram',
        'whatsapp',
        'hero_title',
        'hero_subtitle',
        'about_text',
    ];
}