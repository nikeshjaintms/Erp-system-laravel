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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_no')->unique();
            $table->date('date');
            $table->date('valid_until')->nullable();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->string('contractor_name');
            $table->string('godown')->nullable();
            $table->foreignId('godown_id')->nullable()->constrained('godowns')->nullOnDelete();
            $table->text('site_address')->nullable();
            $table->text('billing_address')->nullable();
            $table->decimal('total_rental_amt', 14, 2)->default(0);
            $table->decimal('total_security_amt', 14, 2)->default(0);
            $table->decimal('total_weight', 14, 2)->default(0);
            $table->decimal('gst_rate', 5, 2)->default(18.00);
            $table->decimal('gst_amount', 14, 2)->default(0);
            $table->decimal('grand_total', 14, 2)->default(0);
            $table->decimal('security_gst_amount', 14, 2)->default(0);
            $table->decimal('security_grand_total', 14, 2)->default(0);
            $table->text('terms_conditions')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->default('Pending');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
