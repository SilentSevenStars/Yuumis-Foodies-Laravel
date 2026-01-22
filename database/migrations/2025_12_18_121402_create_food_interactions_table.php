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
        Schema::create('food_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('food_id')->nullable()->constrained('food')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->string('search_term')->nullable();
            $table->enum('action_type', ['search', 'view', 'add_to_cart', 'category_view'])->default('view');
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index(['user_id', 'action_type']);
            $table->index(['food_id', 'action_type']);
            $table->index(['category_id', 'created_at']);
            $table->index('search_term');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_interactions');
    }
};
