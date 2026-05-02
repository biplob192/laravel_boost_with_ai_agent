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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('parents')->nullOnDelete();
            $table->string('tenant_id');
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->date('date_of_birth')->nullable();
            $table->string('admission_number')->unique()->nullable();
            $table->date('admission_date')->nullable();
            $table->string('blood_group', 10)->nullable();
            $table->text('medical_info')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'tenant_id']);
            $table->index(['tenant_id', 'parent_id']);
            $table->index('admission_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
