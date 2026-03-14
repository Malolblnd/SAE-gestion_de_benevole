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
        Schema::table('notification_user', function (Blueprint $table) {
            if (!Schema::hasColumn('notification_user', 'unread')) {
                $table->boolean('unread')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notification_user', function (Blueprint $table) {
            if (Schema::hasColumn('notification_user', 'unread')) {
                $table->dropColumn('unread');
            }
        });
    }
};
