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
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seat_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration_minutes')->nullable();  // Calculated duration
            $table->decimal('hourly_rate', 8, 2);
            $table->decimal('total_amount', 10, 2)->nullable();  // Calculated total
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->integer('setup_time_minutes')->default(0)->after('duration_minutes');
            $table->integer('pure_game_time_minutes')->default(0)->after('setup_time_minutes');
            $table->timestamp('game_started_at')->nullable()->after('pure_game_time_minutes');
            $table->timestamp('game_ended_at')->nullable()->after('game_started_at');
            $table->timestamps();

            $table->index(['seat_id', 'status']);
            $table->index(['customer_id', 'started_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
