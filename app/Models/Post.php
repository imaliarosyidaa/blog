<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * Average reading speed in words per minute.
     */
    public const WORDS_PER_MINUTE = 200;

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'reading_time',
        'meta_title',
        'meta_description',
        'thumbnail',
        'status',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'reading_time' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if ($post->isDirty('content') || blank($post->getRawOriginal('reading_time'))) {
                $post->attributes['reading_time'] = $post->calculateReadingTime();
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Limit the query to posts that visitors are allowed to see.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && ($this->published_at === null || $this->published_at->isPast());
    }

    /**
     * Estimate how long the article takes to read based on its word count.
     */
    public function calculateReadingTime(?string $content = null): int
    {
        $plainText = strip_tags($content ?? (string) $this->content);
        $words = str_word_count($plainText);

        return max(1, (int) ceil($words / self::WORDS_PER_MINUTE));
    }

    public function metaTitle(): string
    {
        $metaTitle = $this->attributes['meta_title'] ?? null;

        return filled($metaTitle) ? (string) $metaTitle : $this->title;
    }

    public function metaDescription(): string
    {
        $metaDescription = $this->attributes['meta_description'] ?? null;

        return filled($metaDescription) ? (string) $metaDescription : $this->excerpt;
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => filled($this->thumbnail)
                ? Storage::disk('public')->url($this->thumbnail)
                : null,
        );
    }

    /**
     * @return Attribute<string, never>
     */
    protected function excerpt(): Attribute
    {
        return Attribute::get(function (): string {
            $storedExcerpt = $this->attributes['excerpt'] ?? null;

            if (filled($storedExcerpt)) {
                return (string) $storedExcerpt;
            }

            $plainText = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $this->content)));

            return Str::limit($plainText, 160);
        });
    }

    /**
     * @return Attribute<int, never>
     */
    protected function readingTime(): Attribute
    {
        return Attribute::get(function (): int {
            $storedReadingTime = $this->attributes['reading_time'] ?? null;

            return filled($storedReadingTime)
                ? (int) $storedReadingTime
                : $this->calculateReadingTime();
        });
    }
}
