<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedContent;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'tech_stack', 'github_url', 'live_url', 'thumbnail', 'title_bn', 'description_bn'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    use HasLocalizedContent;

    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
        ];
    }
}
