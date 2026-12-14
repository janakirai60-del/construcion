<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->date('start_date')->nullable()->after('year');
            $table->date('completion_date')->nullable()->after('start_date');
            $table->boolean('is_published')->default(true)->after('is_featured');
            $table->timestamp('published_at')->nullable()->after('is_published');

            $table->index(['is_published', 'status']);
            $table->index('completion_date');
        });

        DB::table('projects')
            ->whereNull('published_at')
            ->update(['published_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['is_published', 'status']);
            $table->dropColumn(['start_date', 'completion_date', 'is_published', 'published_at']);
        });
    }
};
