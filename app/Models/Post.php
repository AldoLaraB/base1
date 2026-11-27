<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

class Post extends Model
{
    use HasFactory;
    use HasMedia;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'status',
        'published_at',
        'notified_at',
        'views',
    ];

    protected $casts = [
        'status' => PostStatus::class,
        'published_at' => 'datetime',
        'notified_at' => 'datetime',
        'views' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('is_approved', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query
            ->where('status', PostStatus::Published->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeDraft($query)
    {
        return $query->where('status', PostStatus::Draft->value);
    }

    /**
     * Render the post content as safe HTML.
     *
     * Rich text authored with the WYSIWYG editor is sanitized through
     * HTMLPurifier (allow-list), so the stored HTML can never inject scripts.
     * Plain-text content is rendered as Markdown so line breaks become
     * paragraphs.
     */
    protected function contentHtml(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $raw = (string) ($this->content ?? '');

                if ($raw !== strip_tags($raw)) {
                    return Purifier::clean($raw, 'post');
                }

                return Str::markdown($raw, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]);
            },
        );
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->primaryMedia('cover')?->getUrl();
    }

    public function isPublic(): bool
    {
        return $this->status === PostStatus::Published
            && $this->published_at !== null
            && $this->published_at->isPast();
    }

    /**
     * Published posts are visible to everyone. Drafts and scheduled posts
     * are visible only to the author or an admin.
     */
    public function isVisibleTo(?User $user): bool
    {
        if ($this->isPublic()) {
            return true;
        }

        return $user !== null
            && ($user->isAdmin() || $this->user_id === $user->id);
    }
}
