<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $fillable = ['text', 'user_id', 'commentable_id', 'commentable_type', 'parent_id'];

    // Связь с родителем (Новость, Видео или другой Комментарий)
    public function commentable()
    {
        return $this->morphTo();
    }

    // Связь для получения ответов на текущий комментарий
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')->with('replies');
    }

    // A comment belongs to a parent comment (if it's a reply)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // A comment belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
