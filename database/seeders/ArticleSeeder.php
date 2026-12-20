<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ArticleSeeder extends Seeder
{
    /**
     * Seed the eight editorial articles, their categories, and tags.
     */
    public function run(): void
    {
        $author = $this->resolveAuthor();
        $articles = array_merge(
            require __DIR__.'/data/articles-part-one.php',
            require __DIR__.'/data/articles-part-two.php',
        );

        foreach ($articles as $article) {
            $category = Category::query()->firstOrCreate(
                ['slug' => $article['category']['slug']],
                [
                    'name' => $article['category']['name'],
                    'description' => $article['category']['description'],
                ],
            );

            $thumbnail = $this->resolveThumbnail($article['thumbnail']);

            $post = Post::query()->firstOrNew(['slug' => $article['slug']]);

            $post->fill([
                'user_id' => $author->getKey(),
                'category_id' => $category->getKey(),
                'title' => $article['title'],
                'excerpt' => $article['excerpt'],
                'content' => $article['content'],
                'thumbnail' => $thumbnail,
                'status' => 'published',
                'published_at' => now()->subDays($article['published_days_ago'])->setTime(9, 0),
                'meta_title' => $article['meta_title'],
                'meta_description' => $article['meta_description'],
            ]);

            $post->reading_time = $post->calculateReadingTime($article['content']);
            $post->save();

            $tagIds = collect($article['tags'])
                ->map(fn (string $name): int => Tag::query()->firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name],
                )->getKey())
                ->all();

            $post->tags()->sync($tagIds);
        }

        $this->command?->info('Seeded '.count($articles).' editorial articles.');
    }

    private function resolveAuthor(): User
    {
        $author = User::query()->where('is_admin', true)->orderBy('id')->first()
            ?? User::query()->orderBy('id')->first();

        if ($author !== null) {
            return $author;
        }

        return User::query()->firstOrCreate(
            ['email' => 'redaksi@kitabcoding.test'],
            [
                'name' => 'Redaksi Kitab Coding',
                'password' => Str::password(24),
                'is_admin' => false,
            ],
        );
    }

    private function resolveThumbnail(string $name): string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp', 'gif'] as $extension) {
            $path = "articles/{$name}.{$extension}";

            if (Storage::disk('public')->exists($path)) {
                return $path;
            }
        }

        throw new RuntimeException(
            "Thumbnail for [{$name}] is missing. Run: php database/seeders/data/generate-thumbnails.php",
        );
    }
}
