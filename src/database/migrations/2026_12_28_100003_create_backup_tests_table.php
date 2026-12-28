<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('backup_tests', function (Blueprint $table) {
            $table->id();
            $table->string('system');
            $table->enum('result', ['pass','fail'])->default('pass');
            $table->integer('duration_seconds')->default(0);
            $table->date('tested_at');
            $table->string('tested_by')->default('Fitrah');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_tests');
    }
};
