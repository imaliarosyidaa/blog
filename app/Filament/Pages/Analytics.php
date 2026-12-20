<?php

namespace App\Filament\Pages;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Page as PageModel;
use App\Models\Post;
use App\Models\Product;
use Filament\Pages\Page;

class Analytics extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Analytics';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.pages.analytics';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'stats' => [
                'Posts' => Post::count(),
                'Published posts' => Post::published()->count(),
                'Pages' => PageModel::count(),
                'Products' => Product::count(),
                'Customers' => Customer::count(),
                'Orders' => Order::count(),
                'Revenue' => '$'.number_format((float) Order::sum('total'), 2),
            ],
            'latestPosts' => Post::with('user')
                ->latest('created_at')
                ->limit(5)
                ->get(),
        ];
    }
}
