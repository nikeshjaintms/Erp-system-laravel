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
        Schema::create('client_receive_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_receive_id')->constrained('client_receives')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('item_code');
            $table->string('item_name');
            $table->string('against_assembly')->nullable();
            $table->decimal('quantity', 12, 4)->default(0);
            $table->decimal('rate', 12, 4)->default(0);
            $table->decimal('balance', 12, 4)->default(0);
            $table->decimal('item_weight', 12, 4)->default(0);
            $table->decimal('total_weight', 12, 4)->default(0);
            $table->decimal('rejected_qty', 12, 4)->default(0);

            // Breakage details (from Image 1 modal)
            $table->decimal('breakage_qty', 12, 4)->default(0);
            $table->decimal('breakage_rate', 12, 4)->default(0);
            $table->decimal('breakage_amt', 12, 2)->default(0);
            $table->string('breakage_desc')->nullable();

            // Repair details (from Image 1 modal)
            $table->decimal('repair_qty', 12, 4)->default(0);
            $table->decimal('repair_rate', 12, 4)->default(0);
            $table->decimal('repair_amt', 12, 2)->default(0);
            $table->string('repair_desc')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_receive_items');
    }
};
