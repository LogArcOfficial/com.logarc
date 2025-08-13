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
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_timestamp')->nullable();
            $table->string('app_env')->nullable()->default('local');
            $table->string('level')->nullable()->default('info');
            $table->string('class_name')->nullable();
            $table->string('method_name')->nullable();
            $table->integer('line_number')->nullable();
            $table->longText('message')->nullable();
            $table->json('data')->nullable();
            $table->json('user')->nullable();

            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['project_id', 'level']);
            $table->index('class_name');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
