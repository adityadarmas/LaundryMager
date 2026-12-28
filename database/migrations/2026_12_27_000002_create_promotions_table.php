<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->text('description');
            $table->enum('discount_type', ['percentage', 'fixed', 'free_delivery'])->default('percentage');
            $table->decimal('discount_value', 12, 2)->default(0);
            $table->enum('applies_to', ['all', 'baju', 'karpet', 'ongkir'])->default('all');
            $table->decimal('min_order_amount', 12, 2)->default(0);
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
