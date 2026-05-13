<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('holdings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('symbol');          // e.g., 'AAPL'
        $table->string('name')->nullable(); // e.g., 'Apple Inc.'
        $table->decimal('quantity', 12, 6);
        $table->decimal('avg_buy_price', 12, 2);
        $table->timestamps();

        $table->index('symbol');
        $table->unique(['user_id', 'symbol']); // One holding per symbol/user
    });
}
};
