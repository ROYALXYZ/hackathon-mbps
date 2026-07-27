<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::table('internships', function(Blueprint $table){$table->string('fik_flow_status')->default('ID diterima')->after('fik_status');$table->string('fik_document_path')->nullable()->after('fik_flow_status');}); } public function down(): void { Schema::table('internships', fn(Blueprint $table)=>$table->dropColumn(['fik_flow_status','fik_document_path'])); } };
