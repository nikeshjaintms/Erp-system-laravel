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
        Schema::create('client_issues', function (Blueprint $table) {
            $table->id();
            $table->string('issue_no')->unique();
            $table->date('date');
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('billing_code')->nullable();
            $table->string('client_ref_no')->nullable();
            $table->string('godown')->default('SUMIT SHUTTERING STORE(GJ)');
            $table->text('site_address')->nullable();
            $table->text('billing_address')->nullable();

            // Summary Totals
            $table->decimal('total_weight_manual', 15, 4)->default(0);
            $table->decimal('total_weight_actual', 15, 4)->default(0);
            $table->decimal('total_quantity', 15, 4)->default(0);
            $table->string('status')->default('Dispatched'); // Dispatched, Pending, Cancelled

            // Details Tab: Transport, Vehicle, Driver & Charges
            $table->decimal('cartage', 15, 2)->nullable();
            $table->decimal('loading', 15, 2)->nullable();
            $table->decimal('laffa_charges', 15, 2)->nullable();
            $table->decimal('misc_charges', 15, 2)->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('transporter_name')->nullable();
            $table->string('transporter_gst_no')->nullable();
            $table->decimal('total_weight_kg', 15, 4)->nullable();
            $table->string('driver_name')->nullable();
            $table->string('toll_receipt_no')->nullable();
            $table->string('driver_mobile_no')->nullable();
            $table->string('work_order_no')->nullable();
            $table->decimal('cartage_rate_per_ton', 15, 2)->nullable();
            $table->decimal('dismantling_charges', 15, 2)->nullable();
            $table->string('time_out_dispatch')->nullable();

            $table->decimal('green_tax', 15, 2)->nullable();
            $table->string('root_permit_no')->nullable();
            $table->decimal('approx_value_of_goods', 15, 2)->nullable();
            $table->string('sending_state')->nullable();
            $table->date('gr_date')->nullable();
            $table->string('gr_no')->nullable();
            $table->string('gr_to')->nullable();
            $table->string('mt')->nullable();
            $table->string('driver_license')->nullable();
            $table->string('mode_of_transport')->nullable();
            $table->date('valid_upto')->nullable();
            $table->decimal('painting_charges', 15, 2)->nullable();
            $table->string('transporter_id')->nullable();

            $table->string('eway_bill_no')->nullable();
            $table->date('eway_billing_date')->nullable();
            $table->decimal('approx_tax_value', 15, 2)->nullable();
            $table->string('use_print_setting')->default('Challan');
            $table->decimal('unloading', 15, 2)->nullable();
            $table->string('truck_in_time')->nullable();
            $table->string('truck_out_time')->nullable();
            $table->string('toll_kanta_name')->nullable();
            $table->string('driver_aadhaar_no')->nullable();
            $table->decimal('distance_km', 10, 2)->nullable();
            $table->string('gate_entry_no')->nullable();
            $table->text('driver_address')->nullable();
            $table->text('description')->nullable();

            // Approx Tax Calculation / E-waybill Tab
            $table->decimal('approx_taxable_amt', 15, 2)->nullable();
            $table->decimal('cgst_rate', 5, 2)->default(0);
            $table->decimal('cgst_amount', 15, 2)->default(0);
            $table->decimal('sgst_rate', 5, 2)->default(0);
            $table->decimal('sgst_amount', 15, 2)->default(0);
            $table->decimal('igst_rate', 5, 2)->default(0);
            $table->decimal('igst_amount', 15, 2)->default(0);
            $table->decimal('net_amount', 15, 2)->nullable();
            $table->boolean('dispatch_from_diff_bill_from')->default(false);
            $table->string('tax_category')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_issues');
    }
};
