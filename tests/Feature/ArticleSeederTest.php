<?php

use App\Models\Post;
use Database\Seeders\ArticleSeeder;
use Illuminate\Support\Facades\Storage;

it('seeds eight published editorial articles with thumbnails', function () {
    $this->seed(ArticleSeeder::class);

    $posts = Post::query()->whereIn('slug', [
        'ai-mengubah-masa-depan-dunia-kerja',
        'panduan-membangun-aplikasi-web-dengan-laravel',
        'mengenal-aws-dan-infrastruktur-cloud-modern',
        'pentingnya-keamanan-data-di-era-digital',
        'memahami-perbedaan-backend-dan-frontend-development',
        'bagaimana-big-data-membantu-pengambilan-keputusan',
        'roadmap-menjadi-software-engineer-profesional',
        'bagaimana-teknologi-mengubah-dunia-pendidikan',
    ])->get();

    expect($posts)->toHaveCount(8)
        ->and($posts->pluck('slug')->unique())->toHaveCount(8)
        ->and($posts->every(fn (Post $post): bool => $post->status === 'published'))->toBeTrue()
        ->and($posts->every(fn (Post $post): bool => $post->category_id !== null))->toBeTrue()
        ->and($posts->every(fn (Post $post): bool => $post->tags->count() === 6))->toBeTrue()
        ->and($posts->every(fn (Post $post): bool => $post->reading_time >= 4))->toBeTrue()
        ->and($posts->every(
            fn (Post $post): bool => filled($post->thumbnail)
                && Storage::disk('public')->exists($post->thumbnail),
        ))->toBeTrue();
});

it('does not create duplicate articles when the seeder runs again', function () {
    $this->seed(ArticleSeeder::class);
    $this->seed(ArticleSeeder::class);

    expect(Post::query()->count())->toBe(8);
});
