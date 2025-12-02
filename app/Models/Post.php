<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['body', 'image'];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }

    public function savedBy()
    {
        return $this->belongsToMany(User::class, 'saved_posts')->withTimestamps();
    }

    public function pinnedBy()
    {
        return $this->belongsToMany(User::class, 'pinned_posts')->withTimestamps();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    // Helper methods
    public function isLikedByUser()
    {
        return $this->likes()->where('user_id', auth()->id())->exists();
    }

    public function isSavedByUser()
    {
        return $this->savedBy()->where('user_id', auth()->id())->exists();
    }

    public function isPinnedByUser()
    {
        return $this->pinnedBy()->where('user_id', auth()->id())->exists();
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    // delete
    public function canBeDeletedBy(Authenticatable $user)
    {
        return $this->user_id === $user->id;
    }
}