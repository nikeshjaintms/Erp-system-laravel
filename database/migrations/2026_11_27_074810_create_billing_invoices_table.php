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
        Schema::create('billing_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('bill_no')->unique(); // e.g. SSHB01262
            $table->date('date');
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->date('from_date');
            $table->date('to_date');
            $table->string('tax_category')->nullable(); // e.g. --SELECT--, GST 18%, etc.
            $table->string('billing_code')->nullable();
            $table->string('sale_account')->default('HIRE CHARGES');
            $table->string('work_order_no')->nullable();
            $table->string('godown');
            $table->foreignId('godown_id')->nullable()->constrained('godowns')->nullOnDelete();
            $table->text('site_address')->nullable();
            $table->text('billing_address')->nullable();

            // Discount sub-header
            $table->decimal('hire_charges_before_discount', 14, 2)->default(0);
            $table->boolean('is_discount_enabled')->default(false);
            $table->decimal('discount_amt', 14, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('total_hire_amt', 14, 2)->default(0);

            // Right Panel Charges
            $table->decimal('breakage_charges', 12, 2)->default(0);
            $table->decimal('loss_charges', 12, 2)->default(0);
            $table->decimal('repair_charges', 12, 2)->default(0);
            $table->decimal('cartage', 12, 2)->default(0);
            $table->decimal('loading', 12, 2)->default(0);
            $table->decimal('unloading', 12, 2)->default(0);
            $table->decimal('laffa', 12, 2)->default(0);
            $table->decimal('miscellaneous', 12, 2)->default(0);
            $table->decimal('green_tax', 12, 2)->default(0);
            $table->decimal('dismantling_charges', 12, 2)->default(0);
            $table->decimal('painting_charges', 12, 2)->default(0);

            // Taxable & Taxes
            $table->decimal('taxable_amt', 14, 2)->default(0);
            $table->string('tcs_category')->nullable();
            $table->decimal('tcs_percent', 5, 2)->default(0);
            $table->decimal('tcs_amt', 12, 2)->default(0);
            $table->boolean('cgst_enabled')->default(false);
            $table->decimal('cgst_percent', 5, 2)->default(0);
            $table->decimal('cgst_amt', 12, 2)->default(0);
            $table->boolean('sgst_enabled')->default(false);
            $table->decimal('sgst_percent', 5, 2)->default(0);
            $table->decimal('sgst_amt', 12, 2)->default(0);
            $table->boolean('igst_enabled')->default(false);
            $table->decimal('igst_percent', 5, 2)->default(0);
            $table->decimal('igst_amt', 12, 2)->default(0);
            $table->boolean('round_off_enabled')->default(false);
            $table->decimal('round_off_amt', 8, 2)->default(0);
            $table->decimal('net_amt', 14, 2)->default(0);

            // Additional details & e-Invoice
            $table->text('narration')->nullable();
            $table->string('code_away_from_provision')->nullable();
            $table->string('irn')->nullable();
            $table->string('ack_no')->nullable();
            $table->date('ack_date')->nullable();
            $table->string('new_bill_against_old_cancelled')->nullable();

            // Status: Active, Cancelled, Cancelled & Zero
            $table->string('status')->default('Active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_invoices');
    }
};
