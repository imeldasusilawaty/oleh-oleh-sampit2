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
        Schema::create('order_destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('city_id')->constrained(); // Destination city
            $table->foreignId('province_id')->constrained(); // Destination province
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('address');
            $table->string('postal_code');
            $table->string('label')->default('Home'); // Home, Office, etc.
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_destinations');
    }
};
