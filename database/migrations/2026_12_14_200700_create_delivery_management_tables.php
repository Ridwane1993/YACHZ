<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->string('city', 120);
            $table->string('district', 120)->nullable();
            $table->unsignedInteger('fee');
            $table->string('delay', 180)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['city', 'is_active']);
        });

        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('delivery_zone_id')->nullable()->after('district')->constrained('delivery_zones')->nullOnDelete();
            $table->foreignId('courier_id')->nullable()->after('courier_name')->constrained('couriers')->nullOnDelete();
            $table->timestamp('delivered_at')->nullable()->after('payment_received_at');
        });

        foreach (config('yachz.delivery_zones', []) as $city => $zone) {
            DB::table('delivery_zones')->insert([
                'city' => $city,
                'district' => null,
                'fee' => $zone['fee'],
                'delay' => $zone['delay'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('delivery_zone_id');
            $table->dropConstrainedForeignId('courier_id');
            $table->dropColumn('delivered_at');
        });
        Schema::dropIfExists('couriers');
        Schema::dropIfExists('delivery_zones');
    }
};
