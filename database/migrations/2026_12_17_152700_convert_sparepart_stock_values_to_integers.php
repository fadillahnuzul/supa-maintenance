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
        Schema::table('maintenance.spareparts', function (Blueprint $table) {
            $table->integer('minimum_stock')->default(0)->change();
            $table->integer('stock')->default(0)->change();
        });

        Schema::table('maintenance.sparepart_stock_logs', function (Blueprint $table) {
            $table->integer('quantity_change')->change();
            $table->integer('stock_before')->change();
            $table->integer('stock_after')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance.spareparts', function (Blueprint $table) {
            $table->decimal('minimum_stock', 14, 3)->default(0)->change();
            $table->decimal('stock', 14, 3)->default(0)->change();
        });

        Schema::table('maintenance.sparepart_stock_logs', function (Blueprint $table) {
            $table->decimal('quantity_change', 14, 3)->change();
            $table->decimal('stock_before', 14, 3)->change();
            $table->decimal('stock_after', 14, 3)->change();
        });
    }
};
