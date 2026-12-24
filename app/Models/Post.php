<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory;

    // user_id is left out on purpose: create posts through $user->posts()
    protected $fillable = ['category_id', 'title', 'slug', 'body', 'image', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // Remove the uploaded file when its post is deleted
        static::deleted(function (Post $post) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
        });
    }

    // Own upload first, otherwise one of the pictures in public/images/defaults
    public function coverUrl(): ?string
    {
        if ($this->image) {
            return asset('storage/'.$this->image);
        }

        $defaults = glob(public_path('images/defaults/*.{jpg,jpeg,png,webp}'), GLOB_BRACE);

        return $defaults
            ? asset('images/defaults/'.rawurlencode(basename($defaults[$this->id % count($defaults)])))
            : null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_likes')->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
