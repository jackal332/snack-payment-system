<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('snacks', function (Blueprint $table) {
            $table->integer('stock')->default(0)->after('price');
            $table->integer('sold_today')->default(0)->after('stock');
            $table->date('last_restock_date')->nullable()->after('sold_today');
        });
    }

    public function down(): void
    {
        Schema::table('snacks', function (Blueprint $table) {
            $table->dropColumn(['stock', 'sold_today', 'last_restock_date']);
        });
    }
};