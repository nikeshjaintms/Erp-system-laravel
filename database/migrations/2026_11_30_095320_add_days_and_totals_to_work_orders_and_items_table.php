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
        Schema::table('work_orders', function (Blueprint $table) {
            $table->decimal('total', 14, 2)->default(0)->after('tonnage_rate');
            $table->decimal('gst_rate', 5, 2)->default(18.00)->after('total');
            $table->decimal('gst_amount', 14, 2)->default(0)->after('gst_rate');
            $table->decimal('final_total', 14, 2)->default(0)->after('gst_amount');
        });

        Schema::table('work_order_items', function (Blueprint $table) {
            $table->integer('days')->default(1)->after('item_name');
            $table->decimal('amount', 14, 2)->default(0)->after('hire_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_order_items', function (Blueprint $table) {
            $table->dropColumn(['days', 'amount']);
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropColumn(['total', 'gst_rate', 'gst_amount', 'final_total']);
        });
    }
};
