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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            // Foreign Keys linking parent domain tables
            $table->foreignId('category_id')->constrained('asset_categories')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');

            // Asset details
            $table->string('asset_tag')->unique();
            $table->string('serial_number')->unique();
            $table->string('model_name');
            $table->decimal('purchase_cost', 10, 2);
            $table->date('purchase_date');
            $table->string('photo')->nullable(); // Stores uploaded image file path
            $table->string('condition')->default('New'); // e.g., New, Good, Damaged
            $table->string('status')->default('In Stock'); // e.g., Deployed, In Stock, Repairs
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
