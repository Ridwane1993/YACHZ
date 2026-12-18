<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->uuid('courier_access_token')->nullable()->unique()->after('courier_phone');
            $table->string('delivery_proof_path')->nullable()->after('courier_access_token');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['courier_access_token']);
            $table->dropColumn(['courier_access_token', 'delivery_proof_path']);
        });
    }
};
