<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    // ⬇️ INI KUNCI UTAMANYA
    protected $table = 'educations';

    protected $fillable = [
        'school',
        'level',
        'major',
        'start_year',
        'end_year',
        'institution',
        'degree',
        'year_start',
        'year_end',
        'description',
        'order'
    ];

    public static function getLevels()
    {
        return [
            'SD' => 'Sekolah Dasar',
            'SMP' => 'Sekolah Menengah Pertama',
            'SMA' => 'Sekolah Menengah Atas',
            'D3' => 'Diploma (D3)',
            'S1' => 'Sarjana (S1)',
            'S2' => 'Magister (S2)',
            'S3' => 'Doktor (S3)'
        ];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'desc');
    }
}

