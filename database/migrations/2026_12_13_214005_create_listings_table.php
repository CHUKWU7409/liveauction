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
    Schema::create('listings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();
        $table->foreignId('city_id')->constrained();
        $table->foreignId('category_id')->constrained();
        $table->string('title');
        $table->text('description');
        $table->string('condition_grade');
        $table->string('serial_number')->nullable();
        $table->string('sale_type');
        $table->unsignedBigInteger('seller_amount');
        $table->unsignedBigInteger('buy_now_amount')->nullable();
        $table->unsignedBigInteger('platform_fee');
        $table->unsignedSmallInteger('auction_hours')->nullable();
        $table->string('status')->default('draft');
        $table->text('review_note')->nullable();
        $table->timestamp('approved_at')->nullable();
        $table->timestamps();

        $table->index(['city_id', 'status']);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
