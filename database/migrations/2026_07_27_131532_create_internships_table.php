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
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->string('id_magang')->unique();
            $table->string('nim')->unique();
            $table->string('student_name');
            $table->string('student_email');
            $table->string('study_program');
            $table->string('internship_type')->nullable();
            $table->string('company_name');
            $table->text('company_address')->nullable();
            $table->string('pic_name')->nullable();
            $table->string('pic_title')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('period_months')->nullable();
            $table->string('semester')->nullable();
            $table->string('academic_year')->nullable();
            $table->string('fik_status');
            $table->string('cover_letter_url')->nullable();
            $table->string('dpl_name')->nullable();
            $table->string('dpl_email')->nullable();
            $table->timestamp('fik_synced_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
