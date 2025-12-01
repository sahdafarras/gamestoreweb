<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'price', 'thumbnail', 
        'file_path', 'size', 'version', 'download_count',
        'average_rating', 'total_ratings', 'is_active'
    ];

    // Relationship dengan Genre (Many-to-Many)
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'game_genre');
    }

    // Relationship dengan Gallery (One-to-Many)
    public function galleries()
{
    return $this->hasMany(GameGallery::class, 'game_id');
}


    // Helper method cek apakah game gratis
    public function isFree()
    {
        return $this->price == 0;
    }

    // Helper method format price
    public function formattedPrice()
    {
        return $this->isFree() ? 'Gratis' : 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}