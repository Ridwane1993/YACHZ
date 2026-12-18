<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_outside_coverage')->default(false);
            $table->boolean('delivery_quote_confirmed')->default(true);
        });

        DB::table('orders')
            ->whereNotIn('city', array_keys(config('yachz.delivery_zones', [])))
            ->update(['is_outside_coverage' => true]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['is_outside_coverage', 'delivery_quote_confirmed']);
        });
    }
};
