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
    Schema::table('users', function (Blueprint $table) {
        $table->string('phone')->nullable()->unique()->after('email');
        $table->foreignId('city_id')->nullable()->after('phone')->constrained()->nullOnDelete();
        $table->string('role')->default('user')->after('city_id');
    });
}
  


 /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropConstrainedForeignId('city_id');
        $table->dropColumn(['phone', 'role']);
    });
}
};
