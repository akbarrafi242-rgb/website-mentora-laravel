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
        Schema::table('user_sessions', function (Blueprint $table) {
        $table->foreignId('mentor_id')->nullable()->constrained('mentors')->onDelete('set null');
        $table->integer('duration')->default(1); // durasi dalam jam
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_sessions', function (Blueprint $table) {
        $table->dropForeign(['mentor_id']);
        $table->dropColumn(['mentor_id', 'duration']);
        });
    }
};
