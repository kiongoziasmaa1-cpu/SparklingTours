<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_fares', function (Blueprint $table): void {
            $table->decimal('price', 15, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('transport_fares')->whereNull('price')->update(['price' => '0.00']);
        Schema::table('transport_fares', function (Blueprint $table): void {
            $table->decimal('price', 15, 2)->nullable(false)->change();
        });
    }
};
