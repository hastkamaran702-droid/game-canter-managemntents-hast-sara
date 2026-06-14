<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('session_id')->nullable()->constrained('game_sessions')->onDelete('cascade');  // Nullable for standalone purchases
            $table->foreignId('seat_id')->nullable()->constrained()->onDelete('cascade');  // For standalone purchases, we still track which seat area
            $table->integer('quantity');  // How many items purchased
            $table->decimal('unit_price', 10, 2);  // Price per unit at time of purchase
            $table->decimal('total_amount', 10, 2);  // Total amount for this purchase
            $table->enum('type', ['standalone', 'session_attached'])->default('standalone');  // Type of purchase
            $table->text('notes')->nullable();  // Any special notes
            $table->timestamp('purchased_at');  // When the purchase was made
            $table->timestamps();

            $table->index(['session_id', 'type']);
            $table->index(['seat_id', 'purchased_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
