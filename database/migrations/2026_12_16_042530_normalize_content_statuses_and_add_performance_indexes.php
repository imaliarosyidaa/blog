<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The old post form stored the published toggle as "1"/"0" instead of
        // the documented "published"/"draft" values. Normalize existing rows.
        DB::table('posts')->where('status', '1')->update(['status' => 'published']);
        DB::table('posts')->where('status', '0')->update(['status' => 'draft']);

        DB::table('pages')->where('status', '1')->update(['status' => 'published']);
        DB::table('pages')->where('status', '0')->update(['status' => 'draft']);

        DB::table('posts')
            ->where('status', 'published')
            ->whereNull('published_at')
            ->update(['published_at' => DB::raw('created_at')]);

        Schema::table('posts', function (Blueprint $table): void {
            $table->index(['status', 'published_at']);
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->index('status');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->dropIndex(['status', 'published_at']);
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->dropIndex(['status']);
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex(['is_active']);
        });
    }
};
