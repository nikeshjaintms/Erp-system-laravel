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
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('work_order_no')->unique();
            $table->date('date');
            $table->string('godown')->default('SUMIT SHUTTERING STORE(GJ)');
            $table->foreignId('godown_id')->nullable()->constrained('godowns')->nullOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('client_so_no')->nullable(); // Client So.No

            // Used Tonnage Rate
            $table->boolean('is_tonnage_rate_used')->default(false);
            $table->decimal('tonnage_rate', 12, 2)->default(0);

            // Validity
            $table->boolean('has_validity')->default(false);
            $table->date('validity_from_date')->nullable();
            $table->date('validity_to_date')->nullable();

            // Addresses
            $table->text('site_address')->nullable();
            $table->text('billing_address')->nullable();
            $table->boolean('is_manual_address')->default(false);
            $table->text('manual_address')->nullable();

            // Description / Remarks Tab
            $table->text('description')->nullable();

            $table->string('status', 50)->default('Active'); // Active, Completed, Cancelled
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
