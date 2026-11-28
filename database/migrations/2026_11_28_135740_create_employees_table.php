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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 30)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            $table->string('job_title', 100);
            $table->enum('employment_type', ['full-time', 'part-time', 'contract']);
            $table->date('hire_date');
            $table->decimal('salary', 12, 2);
            $table->enum('status', ['active', 'inactive', 'terminated']);
            $table->text('address')->nullable();
            $table->timestamps();

            // Indexes for frequently filtered / sorted columns.
            // (department_id already gets an index from constrained(); see notes.)
            $table->index('status');
            $table->index('employment_type');
            $table->index('hire_date');
            $table->index(['last_name', 'first_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};