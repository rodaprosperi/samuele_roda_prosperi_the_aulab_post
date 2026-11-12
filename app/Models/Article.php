<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Laravel\Scout\Searchable;

 #[Fillable(['title', 'subtitle', 'body', 'image', 'is_accepted', 'category_id', 'user_id'])]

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
