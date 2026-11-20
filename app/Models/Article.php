<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Laravel\Scout\Searchable;

 #[Fillable(['title', 'subtitle', 'body', 'image', 'slug', 'is_accepted', 'category_id', 'user_id'])]

class Article extends Model
{
    use Searchable;

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title'    => $this->title,
            'subtitle' => $this->subtitle,
            'body'     => $this->body,
            'category' => $this->category->name,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function readDuration(): int
    {
        return max(1, intval(round(str_word_count($this->body) / 200)));
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
