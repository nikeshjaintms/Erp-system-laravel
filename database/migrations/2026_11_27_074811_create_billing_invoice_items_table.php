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
        Schema::create('billing_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_invoice_id')->constrained('billing_invoices')->cascadeOnDelete();
            $table->foreignId('item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->string('item_code');
            $table->string('item_name');
            $table->string('item_group')->nullable();
            $table->date('from_date');
            $table->date('to_date');
            $table->decimal('quantity', 12, 2)->default(0);
            $table->integer('days')->default(0);
            $table->decimal('days_qty', 14, 2)->default(0); // Days * Qty
            $table->decimal('rate', 12, 2)->default(0);
            $table->decimal('amt', 14, 2)->default(0);
            $table->decimal('dis_percent', 5, 2)->default(0);
            $table->decimal('dis_amt', 14, 2)->default(0);
            $table->decimal('amt_after_dis', 14, 2)->default(0);
            $table->decimal('total_amt', 14, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_invoice_items');
    }
};
