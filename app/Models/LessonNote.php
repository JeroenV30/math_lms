<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCourse;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['module_id', 'lesson_slug', 'body', 'bookmarked'])]
class LessonNote extends Model
{
    use BelongsToCourse;

    protected function casts(): array
    {
        return ['bookmarked' => 'boolean'];
    }
}
