<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    public const TYPES = [
        'berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'agenda' => 'Agenda',
        'layanan' => 'Layanan', 'galeri' => 'Galeri',
    ];

    protected $fillable = ['type', 'title', 'category', 'body', 'image', 'date', 'is_published'];
    protected $casts = ['date' => 'date', 'is_published' => 'boolean'];
}
