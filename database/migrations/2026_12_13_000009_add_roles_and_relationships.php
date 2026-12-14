<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('admin')->after('password');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('author')
                ->constrained()->nullOnDelete();
        });

        Schema::table('quote_requests', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->after('service_type')
                ->constrained()->nullOnDelete();
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->foreignId('handled_by')->nullable()->after('is_read')
                ->constrained('users')->nullOnDelete();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('sort_order')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn('created_by');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropForeign(['handled_by']);
            $table->dropColumn('handled_by');
        });

        Schema::table('quote_requests', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
