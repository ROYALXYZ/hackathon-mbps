<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('workflow_forms', function (Blueprint $table) { $table->id(); $table->foreignId('internship_id')->constrained()->cascadeOnDelete(); $table->string('form_key'); $table->json('data'); $table->string('status')->default('draft'); $table->timestamps(); $table->unique(['internship_id','form_key']); }); } public function down(): void { Schema::dropIfExists('workflow_forms'); } };
