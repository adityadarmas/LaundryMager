<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('price_per_kg', 12, 2)->default(8000);
            $table->decimal('price_per_cm2', 10, 4)->default(2.0000);
            $table->decimal('shirt_weight_kg', 6, 3)->default(0.250);
            $table->decimal('pants_weight_kg', 6, 3)->default(0.400);
            $table->decimal('jacket_weight_kg', 6, 3)->default(0.600);
            $table->decimal('min_weight_kg', 6, 2)->default(1.00);
            $table->decimal('free_delivery_km', 6, 2)->default(2.00);
            $table->decimal('delivery_fee_per_km', 10, 2)->default(3000);
            $table->decimal('max_delivery_km', 6, 2)->default(15.00);
            $table->unsignedSmallInteger('avg_speed_kmh')->default(25);
            $table->string('store_name')->default('Laundry Mager');
            $table->string('store_tagline')->default('Jemput ke depan pintu, balik rapi dan wangi.');
            $table->text('store_address')->nullable();
            $table->string('store_phone', 30)->nullable();
            $table->string('store_whatsapp', 30)->nullable();
            $table->string('store_email')->nullable();
            $table->string('store_hours')->nullable();
            $table->decimal('store_latitude', 10, 7)->default(-7.9666200);
            $table->decimal('store_longitude', 10, 7)->default(112.6326320);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_settings');
    }
};
