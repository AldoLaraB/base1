<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    public function publishedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class)->published();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * IDs of tags that have at least one published post.
     *
     * @return array<int, int>
     */
    public static function publishedIds(): array
    {
        return static::whereHas('posts', fn ($query) => $query->published())
            ->pluck('id')
            ->all();
    }

    /**
     * Parse a comma-separated tag string and return the matching tag IDs.
     *
     * @return array<int, int>
     */
    public static function createFromString(?string $tagString): array
    {
        if ($tagString === null || trim($tagString) === '') {
            return [];
        }

        $tagIds = [];

        foreach (explode(',', $tagString) as $name) {
            $name = trim($name);

            if ($name === '') {
                continue;
            }

            $tag = static::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );

            $tagIds[] = $tag->id;
        }

        return array_values(array_unique($tagIds));
    }
}
