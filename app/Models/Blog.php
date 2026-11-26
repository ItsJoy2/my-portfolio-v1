<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedContent;
use Database\Factories\BlogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'slug', 'content', 'thumbnail', 'status', 'user_id', 'title_bn', 'content_bn'])]
class Blog extends Model
{
    /** @use HasFactory<BlogFactory> */
    use HasFactory;

    use HasLocalizedContent;

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
