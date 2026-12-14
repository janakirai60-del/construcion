<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('status');
            $table->timestamp('last_replied_at')->nullable()->after('admin_notes');
            $table->foreignId('handled_by')->nullable()->after('last_replied_at')
                ->constrained('users')->nullOnDelete();
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('handled_by');
            $table->timestamp('last_replied_at')->nullable()->after('admin_notes');
        });
    }

    public function down(): void
    {
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->dropForeign(['handled_by']);
            $table->dropColumn(['admin_notes', 'last_replied_at', 'handled_by']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['admin_notes', 'last_replied_at']);
        });
    }
};
