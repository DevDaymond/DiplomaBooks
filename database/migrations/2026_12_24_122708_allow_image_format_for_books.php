<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('format')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('books')->where('format', 'image')->exists()) {
            throw new RuntimeException('Convert image books to a supported format before rolling back this migration.');
        }

        Schema::table('books', function (Blueprint $table) {
            $table->enum('format', ['pdf', 'epub', 'docx'])->change();
        });
    }
};
