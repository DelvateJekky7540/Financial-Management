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
        // Categories table indexes for searchable/sortable columns
        Schema::table('categories', function (Blueprint $table) {
            $table->index('name', 'categories_name_index');
        });

        // Transactions table indexes for searchable/sortable/filterable columns
        Schema::table('transactions', function (Blueprint $table) {
            $table->index('name', 'transactions_name_index');
            $table->index('date', 'transactions_date_index');
            $table->index('amount', 'transactions_amount_index');
            $table->index('category_id', 'transactions_category_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_name_index');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('transactions_name_index');
            $table->dropIndex('transactions_date_index');
            $table->dropIndex('transactions_amount_index');
            $table->dropIndex('transactions_category_id_index');
        });
    }
};