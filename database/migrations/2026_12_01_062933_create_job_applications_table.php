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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('restrict');

            $table->string('job_title', 255);
            $table->text('job_description')->nullable();

            $table->string('employment_type', 50)->nullable();
            $table->string('work_setup', 50)->nullable();

            $table->decimal('salary_min',12, 2)->nullable();
            $table->decimal('salary_max',12, 2)->nullable();

            $table->string('job_url', 2048)->nullable();

            $table->string('status', 50)->default('saved');

            $table->date('applied_at')->nullable();
            $table ->date('next_follow_up_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'applied_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
