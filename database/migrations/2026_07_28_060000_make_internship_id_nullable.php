<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internships', fn (Blueprint $table) => $table->string('id_magang')->nullable()->change());
    }

    public function down(): void
    {
        Schema::table('internships', fn (Blueprint $table) => $table->string('id_magang')->nullable(false)->change());
    }
};
