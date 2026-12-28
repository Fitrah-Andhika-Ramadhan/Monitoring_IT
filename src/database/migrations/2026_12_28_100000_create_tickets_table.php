<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();           // T-001
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('system');                   // career_rc3id, sigaptb, rc3id, ats, internal
            $table->string('requester')->nullable();
            $table->enum('priority', ['low','medium','high'])->default('medium');
            $table->enum('status', ['backlog','todo','doing','done'])->default('backlog');
            // solo_mode: tidak ada kolom waiting_approval — langsung doing → done
            $table->string('type')->default('bug');     // bug, feature, content, access
            $table->date('due_date')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('release_version')->nullable();
            $table->integer('time_spent_minutes')->default(0);
            $table->integer('task_category')->default(1); // 1-9 sesuai analisis jabatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
