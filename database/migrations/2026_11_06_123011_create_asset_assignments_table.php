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
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            // Foreign Keys linking assets and departments
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');

            // Assignment detail fields
            $table->string('employee_name');
            $table->date('assigned_date');
            $table->date('return_date')->nullable();
            $table->string('status')->default('Assigned'); // e.g., Assigned, Returned
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
