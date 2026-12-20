<?php

use App\Filament\Pages\Analytics;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Customers\Pages\CreateCustomer;
use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Tags\Pages\CreateTag;
use App\Filament\Resources\Tags\Pages\ListTags;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
});

it('loads every admin list and create page', function (string $page) {
    Livewire::test($page)->assertOk();
})->with([
    ListPosts::class,
    CreatePost::class,
    ListPages::class,
    CreatePage::class,
    ListTags::class,
    CreateTag::class,
    ListCategories::class,
    CreateCategory::class,
    ListProducts::class,
    CreateProduct::class,
    ListCustomers::class,
    CreateCustomer::class,
    ListOrders::class,
    CreateOrder::class,
    ListUsers::class,
    CreateUser::class,
    Analytics::class,
]);

it('creates a post in Filament and shows it on the frontend', function () {
    $tag = Tag::factory()->create(['name' => 'Filament', 'slug' => 'filament']);
    $category = Category::factory()->create(['name' => 'Tutorial', 'slug' => 'tutorial']);

    Livewire::test(CreatePost::class)
        ->fillForm([
            'title' => 'Filament Created Article',
            'slug' => 'filament-created-article',
            'category_id' => $category->getKey(),
            'status' => 'published',
            'published_at' => now(),
            'excerpt' => 'A short excerpt created from the admin panel.',
            'content' => '<p>This post was created from the admin panel.</p><h2>Section</h2><p>More content.</p>',
            'meta_title' => 'Filament Created Article Meta',
            'meta_description' => 'A meta description created from the admin panel.',
            'tags' => [$tag->getKey()],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('posts', [
        'slug' => 'filament-created-article',
        'status' => 'published',
        'category_id' => $category->getKey(),
        'meta_title' => 'Filament Created Article Meta',
    ]);

    $post = Post::query()->where('slug', 'filament-created-article')->firstOrFail();

    expect($post->tags->pluck('id')->all())->toBe([$tag->getKey()])
        ->and($post->reading_time)->toBeGreaterThanOrEqual(1);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Filament Created Article')
        ->assertSee('Tutorial');

    $this->get(route('articles.show', $post))
        ->assertOk()
        ->assertSee('Filament Created Article Meta')
        ->assertSee('A meta description created from the admin panel.');
});

it('updates a post in Filament', function () {
    $post = Post::factory()->create([
        'title' => 'Original Title',
        'slug' => 'original-title',
    ]);

    Livewire::test(EditPost::class, ['record' => $post->getKey()])
        ->fillForm([
            'title' => 'Updated Title',
            'slug' => 'original-title',
            'status' => 'published',
            'published_at' => now(),
            'excerpt' => 'Updated excerpt for the article.',
            'content' => '<p>Updated content.</p>',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($post->fresh())
        ->title->toBe('Updated Title')
        ->status->toBe('published');
});

it('deletes a post from the Filament table', function () {
    $post = Post::factory()->create();

    Livewire::test(ListPosts::class)
        ->callAction(TestAction::make('delete')->table($post))
        ->assertNotified();

    expect(Post::find($post->getKey()))->toBeNull();
});

it('denies panel access to non-admin users', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/admin')->assertForbidden();
});

it('redirects guests from the admin panel to the login page', function () {
    auth()->logout();

    $this->get('/admin')->assertRedirect('/admin/login');
});

it('creates a product in Filament', function () {
    $category = Category::factory()->create();

    Livewire::test(CreateProduct::class)
        ->fillForm([
            'category_id' => $category->getKey(),
            'name' => 'Filament Product',
            'slug' => 'filament-product',
            'price' => 49.99,
            'stock' => 10,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('products', [
        'slug' => 'filament-product',
        'category_id' => $category->getKey(),
    ]);
});
