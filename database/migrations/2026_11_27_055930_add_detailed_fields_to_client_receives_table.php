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
        Schema::table('client_receives', function (Blueprint $table) {
            $table->decimal('laffa_charges', 15, 2)->nullable()->default(0)->after('misc_charges');
            $table->decimal('total_weight_kg', 15, 4)->nullable()->default(0)->after('total_weight_manual');
            $table->string('time_out_dispatch')->nullable()->after('truck_out_time');
            $table->decimal('green_tax', 15, 2)->nullable()->default(0)->after('laffa_charges');
            $table->string('root_permit_no')->nullable()->after('green_tax');
            $table->decimal('approx_value_of_goods', 15, 2)->nullable()->default(0)->after('root_permit_no');
            $table->string('sending_state')->nullable()->after('approx_value_of_goods');
            $table->string('gr_to')->nullable()->after('gr_no');
            $table->string('mt')->nullable()->after('gr_to');
            $table->string('tax_category')->nullable()->after('mt');
            $table->decimal('approx_tax_value', 15, 2)->nullable()->default(0)->after('tax_category');
            $table->string('use_print_setting')->nullable()->default('Challan')->after('approx_tax_value');
            $table->decimal('repair_charges', 15, 2)->nullable()->default(0)->after('use_print_setting');
            $table->decimal('breakage_charges', 15, 2)->nullable()->default(0)->after('repair_charges');
            $table->string('work_order_no')->nullable()->after('breakage_charges');
            $table->decimal('cartage_rate_per_ton', 15, 2)->nullable()->default(0)->after('work_order_no');
            $table->string('against_challan_no')->nullable()->after('cartage_rate_per_ton');
            $table->decimal('loss_charges', 15, 2)->nullable()->default(0)->after('against_challan_no');
            $table->decimal('dismantling_charges', 15, 2)->nullable()->default(0)->after('loss_charges');
            $table->decimal('painting_charges', 15, 2)->nullable()->default(0)->after('dismantling_charges');
            $table->string('transporter_id')->nullable()->after('painting_charges');
            $table->json('partial_assembly')->nullable()->after('transporter_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_receives', function (Blueprint $table) {
            $table->dropColumn([
                'laffa_charges',
                'total_weight_kg',
                'time_out_dispatch',
                'green_tax',
                'root_permit_no',
                'approx_value_of_goods',
                'sending_state',
                'gr_to',
                'mt',
                'tax_category',
                'approx_tax_value',
                'use_print_setting',
                'repair_charges',
                'breakage_charges',
                'work_order_no',
                'cartage_rate_per_ton',
                'against_challan_no',
                'loss_charges',
                'dismantling_charges',
                'painting_charges',
                'transporter_id',
                'partial_assembly',
            ]);
        });
    }
};
