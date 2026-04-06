<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'percentage',
        'icon',
        'order'
    ];

    // TAMBAHKAN METHOD INI UNTUK ADMIN
    public static function getCategories()
    {
        return [
            'Frontend',
            'Backend',
            'Design',
            'Tools',
            'Database'
        ];
    }
}