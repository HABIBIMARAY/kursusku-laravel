<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name');
            $table->string('user_role', 20)->nullable();
            $table->string('action', 10);      // CREATE / UPDATE / DELETE
            $table->string('module', 30);      // Course / Participant / Enrollment
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('description');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();              // created_at = kolom Waktu
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
