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
        Schema::create('client_receives', function (Blueprint $table) {
            $table->id();
            $table->string('receive_no')->unique();
            $table->date('date');
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('billing_code')->nullable();
            $table->string('client_ref_no')->nullable();
            $table->string('godown')->default('SUMIT SHUTTERING STORE(GJ)');
            $table->foreignId('godown_id')->nullable()->constrained('godowns')->nullOnDelete();
            $table->text('site_address')->nullable();
            $table->text('billing_address')->nullable();

            // Quantity & Weights
            $table->decimal('total_quantity', 12, 4)->default(0);
            $table->decimal('total_weight_actual', 12, 4)->default(0);
            $table->decimal('total_weight_manual', 12, 4)->default(0);
            $table->decimal('total_rejected_qty', 12, 4)->default(0);
            $table->decimal('total_breakage_amt', 12, 2)->default(0);
            $table->decimal('total_repair_amt', 12, 2)->default(0);

            // Transport & Gate Entry Details
            $table->string('vehicle_number')->nullable();
            $table->string('transporter_name')->nullable();
            $table->string('transporter_gst_no')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_mobile_no')->nullable();
            $table->string('driver_license')->nullable();
            $table->string('driver_aadhaar_no')->nullable();
            $table->text('driver_address')->nullable();
            $table->string('eway_bill_no')->nullable();
            $table->date('eway_billing_date')->nullable();
            $table->string('gr_no')->nullable();
            $table->date('gr_date')->nullable();
            $table->string('mode_of_transport')->default('By Road');
            $table->string('gate_entry_no')->nullable();
            $table->string('truck_in_time')->nullable();
            $table->string('truck_out_time')->nullable();
            $table->string('toll_kanta_name')->nullable();
            $table->string('toll_receipt_no')->nullable();
            $table->decimal('distance_km', 8, 2)->nullable();

            // Inward Logistics Charges
            $table->decimal('cartage', 10, 2)->default(0);
            $table->decimal('loading', 10, 2)->default(0);
            $table->decimal('unloading', 10, 2)->default(0);
            $table->decimal('misc_charges', 10, 2)->default(0);

            $table->text('description')->nullable();
            $table->string('status')->default('Received'); // Received, Inspected, Approved, Cancelled
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_receives');
    }
};
