<?php

namespace App\Models;
use App\Models\like ;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
      protected $fillable = [
        'body',
        'user_id',
        'image',
    ];
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
    public function comments()
    {
        return $this->hasMany(comment::class);
    }
    public function likesCount()
    {
        return $this->morphMany(Like::class, 'likeable')->count();
    }
    public function commentsCount()
    {
        return $this->hasMany(comment::class)->count();
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
