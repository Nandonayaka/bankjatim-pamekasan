<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->index(['transaction_date', 'item_id'], 'purchases_date_item_index');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->index(['transaction_date', 'item_id'], 'sales_date_item_index');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex('sales_date_item_index');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropIndex('purchases_date_item_index');
        });
    }
};
