<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('releases', function (Blueprint $table) {
            $table->id();
            $table->string('version');                  // v2.4
            $table->string('system')->default('career_rc3id');
            $table->enum('type', ['feature','fix','update','hotfix'])->default('feature');
            $table->enum('status', ['draft','staging','production','rolled_back'])->default('draft');
            // Checklist steps — solo_mode: semua bisa dicentang sendiri
            $table->boolean('step_unit_test')->default(false);
            $table->boolean('step_staging')->default(false);
            $table->boolean('step_approved')->default(true);  // auto-true di solo mode
            $table->boolean('step_deployed')->default(false);
            $table->boolean('step_release_notes')->default(false);
            $table->boolean('step_docs_updated')->default(false);
            $table->string('git_tag')->nullable();
            $table->text('notes')->nullable();
            $table->json('ticket_ids')->nullable();     // [1,2,3]
            $table->timestamp('deployed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('releases');
    }
};
