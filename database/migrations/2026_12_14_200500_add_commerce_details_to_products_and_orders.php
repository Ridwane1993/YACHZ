<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('usages')->nullable()->after('options');
            $table->json('highlights')->nullable()->after('usages');
            $table->string('dimensions', 255)->nullable()->after('highlights');
            $table->text('box_contents')->nullable()->after('dimensions');
            $table->string('assembly_video_url', 2048)->nullable()->after('box_contents');
            $table->boolean('assembly_available')->default(false)->after('assembly_video_url');
            $table->unsignedInteger('assembly_price')->default(0)->after('assembly_available');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->text('internal_note')->nullable()->after('stock_reserved_at');
            $table->string('courier_name', 120)->nullable()->after('internal_note');
            $table->string('payment_status', 30)->default('pending')->after('payment_method');
            $table->timestamp('payment_received_at')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['internal_note', 'courier_name', 'payment_status', 'payment_received_at']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['usages', 'highlights', 'dimensions', 'box_contents', 'assembly_video_url', 'assembly_available', 'assembly_price']);
        });
    }
};
