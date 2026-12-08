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
        Schema::create('client_issue_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_issue_id')->constrained('client_issues')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('item_code');
            $table->string('item_name');
            $table->decimal('quantity', 15, 4);
            $table->decimal('rate', 15, 4)->default(0);
            $table->decimal('balance', 15, 4)->default(0);
            $table->decimal('item_weight', 15, 4)->default(0);
            $table->decimal('total_weight', 15, 4)->default(0);
            $table->string('work_order_no')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_issue_items');
    }
};
