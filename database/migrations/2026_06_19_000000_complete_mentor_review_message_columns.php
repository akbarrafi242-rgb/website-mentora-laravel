<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Melengkapi kolom yang dipakai aplikasi tetapi belum ada di migration.
     * Aman dijalankan di database lama: kolom yang sudah ada dilewati.
     */
    public function up(): void
    {
        Schema::table('mentors', function (Blueprint $table) {
            if (! Schema::hasColumn('mentors', 'bio')) {
                $table->text('bio')->nullable();
            }
            if (! Schema::hasColumn('mentors', 'price')) {
                $table->integer('price')->nullable();
            }
            if (! Schema::hasColumn('mentors', 'rating')) {
                $table->decimal('rating', 3, 2)->default(0);
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('session_id')->nullable()->change();
        });

        // Pesan boleh berisi lampiran saja, tanpa teks.
        Schema::table('messages', function (Blueprint $table) {
            $table->text('body')->nullable()->change();
        });
    }

    /**
     * Kolomnya dipertahankan karena bisa sudah berisi data.
     */
    public function down(): void
    {
        //
    }
};
