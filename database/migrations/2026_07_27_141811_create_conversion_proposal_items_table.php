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
        Schema::create('conversion_proposal_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversion_proposal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained();
            $table->json('outcome_ids');
            $table->string('activity');
            $table->text('objective');
            $table->unsignedInteger('hours');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversion_proposal_items');
    }
};
