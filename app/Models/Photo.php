<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'created_by',
        'updated_by',
    ];

    // Relasi komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relasi likes
    public function likes()
    {
        return $this->hasMany(Like::class, 'photo_id', 'id');
    }

    // Total likes (user + guest)
    public function getTotalLikesAttribute()
    {
        return $this->likes()->count() + ($this->guest_likes ?? 0);
    }

    // Statistik foto populer
    public static function populerCount()
    {
        return self::withCount('likes')
            ->having('likes_count', '>=', 5)
            ->get()
            ->count();
    }

    // 🔥 Relasi: siapa yang upload fotonya
    public function createdBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // 🔥 Relasi: siapa yang terakhir update fotonya
    public function updatedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }
}
