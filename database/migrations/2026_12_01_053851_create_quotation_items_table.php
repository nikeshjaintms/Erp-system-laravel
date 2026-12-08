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
        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained('quotations')->cascadeOnDelete();
            $table->foreignId('item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->string('item_code')->nullable();
            $table->string('item_name');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->decimal('rate_rpd', 12, 2)->default(0);
            $table->decimal('loss_charge', 12, 2)->default(0);
            $table->integer('days')->default(30);
            $table->decimal('rental_amt', 14, 2)->default(0);
            $table->decimal('security_amt', 14, 2)->default(0);
            $table->decimal('weight', 12, 2)->default(0);
            $table->decimal('total_weight', 14, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
    }
};
