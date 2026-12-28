<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vulnerabilities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('system');
            $table->enum('severity', ['critical','high','medium','low'])->default('medium');
            $table->enum('status', ['open','in_progress','closed'])->default('open');
            $table->date('found_at');
            $table->date('closed_at')->nullable();
            // age_days dihitung otomatis via accessor
            $table->string('assigned_to')->default('Fitrah');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vulnerabilities');
    }
};
