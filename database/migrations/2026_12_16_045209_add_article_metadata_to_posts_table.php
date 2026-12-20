<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->text('excerpt')->nullable()->after('slug');
            $table->foreignId('category_id')
                ->nullable()
                ->after('user_id')
                ->constrained()
                ->nullOnDelete();
            $table->unsignedSmallInteger('reading_time')->nullable()->after('content');
            $table->string('meta_title', 70)->nullable()->after('reading_time');
            $table->text('meta_description')->nullable()->after('meta_title');

            $table->index(['category_id', 'status', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['category_id', 'status', 'published_at']);
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn(['excerpt', 'reading_time', 'meta_title', 'meta_description']);
        });
    }
};
