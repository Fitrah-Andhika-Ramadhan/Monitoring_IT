<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('uptime_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('system');
            $table->string('description');
            $table->enum('status', ['open','closed'])->default('open');
            $table->integer('duration_minutes')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uptime_incidents');
    }
};
