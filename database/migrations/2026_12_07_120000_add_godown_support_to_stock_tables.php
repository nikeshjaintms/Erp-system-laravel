<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->foreignId('godown_id')
                ->nullable()
                ->after('item_id')
                ->constrained('godowns')
                ->nullOnDelete();

            $table->index(['item_id', 'godown_id', 'created_at']);
        });

        Schema::create('item_godown_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('godown_id')->constrained('godowns')->cascadeOnDelete();
            $table->decimal('current_stock', 15, 4)->default(0);
            $table->timestamps();

            $table->unique(['item_id', 'godown_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_godown_stocks');

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropIndex(['item_id', 'godown_id', 'created_at']);
            $table->dropForeign(['godown_id']);
            $table->dropColumn('godown_id');
        });
    }
};
