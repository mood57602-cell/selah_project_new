<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'quantity')) {
                $table->integer('quantity')->default(0)->after('price');
            }
            if (!Schema::hasColumn('products', 'low_stock_threshold')) {
                $table->integer('low_stock_threshold')->default(5)->after('quantity');
            }
            if (!Schema::hasColumn('products', 'unit_type')) {
                $table->enum('unit_type', ['وحدة', 'كرتون', 'صندوق', 'طبق', 'حبة', 'كيلو', 'لتر'])->default('وحدة')->after('low_stock_threshold');
            }
            if (!Schema::hasColumn('products', 'pieces_per_unit')) {
                $table->integer('pieces_per_unit')->default(1)->after('unit_type');
            }
            if (!Schema::hasColumn('products', 'allow_partial_unit')) {
                $table->boolean('allow_partial_unit')->default(true)->after('pieces_per_unit');
            }
            if (!Schema::hasColumn('products', 'min_order_quantity')) {
                $table->decimal('min_order_quantity', 10, 2)->default(1.00)->after('allow_partial_unit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'quantity',
                'low_stock_threshold',
                'unit_type',
                'pieces_per_unit',
                'allow_partial_unit',
                'min_order_quantity'
            ]);
        });
    }
};