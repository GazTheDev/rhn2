<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'article_id',
        'body',
        'points_awarded'
    ];

    /**
     * Get the user that owns the comment.
     * This method defines the inverse of the one-to-many relationship
     * between a User and their Comments.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
