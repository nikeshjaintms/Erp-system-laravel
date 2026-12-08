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
        Schema::table('client_issues', function (Blueprint $table) {
            $table->foreignId('godown_id')->nullable()->after('godown')->constrained('godowns')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_issues', function (Blueprint $table) {
            $table->dropForeign(['godown_id']);
            $table->dropColumn('godown_id');
        });
    }
};
