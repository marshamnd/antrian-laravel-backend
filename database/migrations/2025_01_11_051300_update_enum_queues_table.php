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
        Schema::table('queues', function (Blueprint $table) {
            // Mengubah enum status dengan menambahkan nilai baru
            $table->enum('status', ['waiting', 'called', 'completed'])->default('waiting')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('queues', function (Blueprint $table) {
            // Kembalikan enum status ke nilai awal
            $table->enum('status', ['waiting', 'called'])->default('waiting')->change();
        });
    }
};
