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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('duration_months')->nullable();
            $table->string('pic_email')->nullable();
            $table->string('pic_phone')->nullable();
            $table->string('student_phone')->nullable();
            $table->text('reason')->nullable();
            $table->text('description')->nullable();
            $table->text('skills')->nullable();
            $table->string('purpose')->nullable();
            $table->string('addressed_to')->nullable();
            $table->text('supporting_documents')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('draft');
            $table->text('review_note')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
