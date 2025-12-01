<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteDetails extends Model
{
    use HasFactory;
    protected $fillable = [
        'company_name',
        'company_url',
        'web_title',
        'version',
    ];
}
