<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if Wish Money gateway already exists
        $existingGateway = DB::table('external_services')
            ->where('name', 'Wish Money')
            ->where('type', 'payment')
            ->first();

        if (!$existingGateway) {
            DB::table('external_services')->insert([
                'name' => 'Wish Money',
                'type' => 'payment',
                'details' => 'Phone Number;+1234567890', // Users will update with their phone number
                'module_status' => json_encode(['ecommerce' => true, 'salepro' => true]),
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('external_services')
            ->where('name', 'Wish Money')
            ->where('type', 'payment')
            ->delete();
    }
};