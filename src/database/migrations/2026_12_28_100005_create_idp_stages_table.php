<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('idp_stages', function (Blueprint $table) {
            $table->id();
            $table->integer('stage_number');            // 1-4
            $table->string('label');
            $table->string('period');
            $table->enum('status', ['locked','active','done'])->default('locked');
            $table->text('activities')->nullable();     // JSON array
            $table->string('gate_description')->nullable();
            $table->boolean('gate_open')->default(false);
            // solo_mode: gate_open bisa dibuka sendiri setelah upload bukti
            $table->timestamps();
        });

        Schema::create('idp_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idp_stage_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path')->nullable();
            $table->enum('status', ['missing','submitted','verified'])->default('missing');
            // solo_mode: verified bisa di-set sendiri
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idp_evidences');
        Schema::dropIfExists('idp_stages');
    }
};
