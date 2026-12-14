<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            return;
        }

        try {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropUnique('categories_slug_unique');
            });
        } catch (Throwable) {
            // Fresh installs already have the composite unique; nothing to drop.
        }

        try {
            Schema::table('categories', function (Blueprint $table) {
                $table->unique(['type', 'slug']);
            });
        } catch (Throwable) {
            // Composite unique already present on fresh installs.
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('categories')) {
            return;
        }

        try {
            Schema::table('categories', function (Blueprint $table) {
                $table->unique('slug');
            });
        } catch (Throwable) {
            // Ignore rollback failures for the unique constraint swap.
        }
    }
};
