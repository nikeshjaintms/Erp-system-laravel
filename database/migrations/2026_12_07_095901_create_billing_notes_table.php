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
        Schema::create('billing_notes', function (Blueprint $table) {
            $table->id();
            $table->string('note_no')->unique();
            $table->string('note_type'); // Credit Note, Debit Note
            $table->date('date');
            $table->foreignId('billing_invoice_id')->constrained('billing_invoices')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('godown');
            $table->foreignId('godown_id')->nullable()->constrained('godowns')->nullOnDelete();
            $table->text('site_address')->nullable();
            $table->text('billing_address')->nullable();
            $table->string('reason')->nullable();
            $table->string('tax_category')->nullable();

            $table->decimal('subtotal_amt', 14, 2)->default(0);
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

            $table->text('narration')->nullable();
            $table->string('status')->default('Active'); // Active, Cancelled
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_notes');
    }
};
