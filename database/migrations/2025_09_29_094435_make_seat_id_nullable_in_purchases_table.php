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
        Schema::table('purchases', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['seat_id']);

            // Make seat_id nullable
            $table->integer('seat_id')->nullable()->change();

            // Re-add the foreign key constraint with nullable
            $table->foreign('seat_id')->references('id')->on('seats')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['seat_id']);

            // Make seat_id not nullable again
            $table->integer('seat_id')->nullable(false)->change();

            // Re-add the foreign key constraint
            $table->foreign('seat_id')->references('id')->on('seats')->onDelete('cascade');
        });
    }
};
