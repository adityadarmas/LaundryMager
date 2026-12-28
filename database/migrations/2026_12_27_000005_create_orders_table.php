<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('contact_message_id')->nullable()->constrained('contact_messages')->nullOnDelete();

            // Data pelanggan
            $table->string('customer_name');
            $table->string('customer_phone', 30);
            $table->text('pickup_address');
            $table->decimal('pickup_latitude', 10, 7)->nullable();
            $table->decimal('pickup_longitude', 10, 7)->nullable();
            $table->decimal('distance_km', 6, 2)->default(0);

            // Jenis layanan & status alur
            $table->enum('service_type', ['baju', 'karpet', 'keduanya'])->default('baju');
            $table->enum('status', [
                'menunggu_kurir',
                'dijemput_kurir',
                'diproses',
                'selesai_cuci',
                'diantar_kurir',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_kurir');

            // Snapshot tarif saat pesanan dibuat / diukur ulang
            $table->decimal('price_per_kg', 12, 2)->default(0);
            $table->decimal('price_per_cm2', 10, 4)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('promo_code', 40)->nullable();

            // Estimasi awal
            $table->decimal('estimated_weight_kg', 8, 2)->default(0);
            $table->decimal('estimated_area_cm2', 12, 2)->default(0);
            $table->decimal('estimated_total', 12, 2)->default(0);

            // Hasil ukur ulang oleh kurir
            $table->decimal('actual_weight_kg', 8, 2)->default(0);
            $table->decimal('actual_carpet_length_cm', 8, 2)->default(0);
            $table->decimal('actual_carpet_width_cm', 8, 2)->default(0);
            $table->decimal('actual_area_cm2', 12, 2)->default(0);
            $table->decimal('actual_subtotal', 12, 2)->default(0);
            $table->decimal('actual_total', 12, 2)->default(0);
            $table->text('measurement_notes')->nullable();

            // Waktu & batas maksimal penjemputan
            $table->unsignedSmallInteger('pickup_deadline_minutes')->default(30);
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('pickup_deadline_at')->nullable();
            $table->timestamp('measured_at')->nullable();
            $table->timestamp('laundry_ready_at')->nullable();
            $table->timestamp('out_for_delivery_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            // Konfirmasi penerimaan pelanggan
            $table->string('received_by_name')->nullable();
            $table->text('delivery_note')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();

            $table->index(['branch_id', 'status']);
            $table->index(['assigned_courier_id', 'status']);
            $table->index(['status', 'delivered_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
