<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('client_code', 50)->nullable()->unique()->after('id');
        });

        $existingClients = DB::table('clients')
            ->whereNull('client_code')
            ->orderBy('id')
            ->get(['id']);

        if ($existingClients->isNotEmpty()) {
            $usedLookup = array_flip(
                DB::table('clients')->whereNotNull('client_code')->pluck('client_code')->all()
            );
            $seq = 1;

            foreach ($existingClients as $client) {
                do {
                    $candidate = 'CL-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
                    $seq++;
                } while (isset($usedLookup[$candidate]));

                $usedLookup[$candidate] = true;
                DB::table('clients')->where('id', $client->id)->update(['client_code' => $candidate]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['client_code']);
            $table->dropColumn('client_code');
        });
    }
};
