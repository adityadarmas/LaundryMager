<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laundry_settings', function (Blueprint $table) {
            $table->unsignedSmallInteger('courier_pickup_deadline_minutes')
                ->default(30)
                ->after('avg_speed_kmh');
        });
    }

    public function down(): void
    {
        Schema::table('laundry_settings', function (Blueprint $table) {
            $table->dropColumn('courier_pickup_deadline_minutes');
        });
    }
};
