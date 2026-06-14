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
        Schema::table('game_sessions', function (Blueprint $table) {
            $table->foreignId('game_id')->nullable()->constrained()->onDelete('set null')->after('seat_id');
            $table->integer('game_attribute_value')->nullable()->after('game_id');  // e.g., 8 minutes halftime, 3 rounds, etc.
            $table->decimal('game_price', 10, 2)->nullable()->after('game_attribute_value');  // Calculated game price
            $table->decimal('final_price', 10, 2)->nullable()->after('game_price');  // max(seat_price, game_price)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_sessions', function (Blueprint $table) {
            $table->dropForeign(['game_id']);
            $table->dropColumn(['game_id', 'game_attribute_value', 'game_price', 'final_price']);
        });
    }
};
