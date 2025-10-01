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
        Schema::table('chat_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('chat_sessions', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('isi_keluhan');
            }
            if (!Schema::hasColumn('chat_sessions', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('chat_sessions', 'location_captured_at')) {
                $table->timestamp('location_captured_at')->nullable()->after('longitude');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chat_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('chat_sessions', 'location_captured_at')) 
                $table->dropColumn('location_captured_at');
            if (Schema::hasColumn('chat_sessions', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('chat_sessions', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });
    }
};
