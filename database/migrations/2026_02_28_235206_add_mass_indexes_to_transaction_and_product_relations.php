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
        $transactionIdTables = [
            'allergy_medicines', 'encounter_conditions', 'encounter_support_conditions', 'encounters', 'finances', 'promotion_usages', 'supporting_transaction_icd10s', 'transaction_primaries', 'transaction_action_details', 'transaction_actions', 'transaction_conditions', 'transaction_detail_packages', 'transaction_details', 'transaction_diagnoses', 'transaction_icd9s', 'transaction_nurses', 'transaction_payments', 'transaction_physical_examinations', 'transaction_products', 'transaction_proof_of_actions', 'transaction_recipe_real_details', 'transaction_recipe_reals', 'transaction_references', 'transaction_secondaries', 'user_control_schedules', 'user_incentives'
        ];

        $productIdTables = [
            'allergy_medicines', 'dead_stocks', 'defectas', 'deposit_items', 'deposit_recipes', 'finance_recipes', 'finance_items', 'history_stock_opname_items', 'medication_ingredients', 'medications', 'product_expired_dates', 'product_import_stocks', 'product_packages', 'product_price_histories', 'product_prices', 'product_stock_histories', 'product_stocks', 'product_units', 'purchase_order_items', 'purchase_requisition_items', 'purchase_return_indices', 'stock_mutation_details', 'stock_opname_item_details', 'stock_opname_items', 'transaction_action_details', 'transaction_actions', 'transaction_detail_packages', 'transaction_details', 'transaction_products', 'transaction_recipe_real_details', 'transaction_recipe_reals', 'transaction_recipes', 'products'
        ];

        foreach ($transactionIdTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'transaction_id')) {
                // Check if index exists native via Raw SQL check
                $indexName = $tableName . '_transaction_id_index';
                $exists = collect(DB::select("SELECT indexname FROM pg_indexes WHERE schemaname = 'public' AND tablename = '{$tableName}'"))
                    ->contains('indexname', $indexName);

                if (!$exists) {
                    Schema::table($tableName, function (Blueprint $table) {
                        $table->index('transaction_id');
                    });
                }
            }
        }

        foreach ($productIdTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'product_id')) {
                $indexName = $tableName . '_product_id_index';
                $exists = collect(DB::select("SELECT indexname FROM pg_indexes WHERE schemaname = 'public' AND tablename = '{$tableName}'"))
                    ->contains('indexname', $indexName);

                if (!$exists) {
                    Schema::table($tableName, function (Blueprint $table) {
                        $table->index('product_id');
                    });
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $transactionIdTables = [
            'allergy_medicines', 'encounter_conditions', 'encounter_support_conditions', 'encounters', 'finances', 'promotion_usages', 'supporting_transaction_icd10s', 'transaction_primaries', 'transaction_action_details', 'transaction_actions', 'transaction_conditions', 'transaction_detail_packages', 'transaction_details', 'transaction_diagnoses', 'transaction_icd9s', 'transaction_nurses', 'transaction_payments', 'transaction_physical_examinations', 'transaction_products', 'transaction_proof_of_actions', 'transaction_recipe_real_details', 'transaction_recipe_reals', 'transaction_references', 'transaction_secondaries', 'user_control_schedules', 'user_incentives'
        ];

        $productIdTables = [
            'allergy_medicines', 'dead_stocks', 'defectas', 'deposit_items', 'deposit_recipes', 'finance_recipes', 'finance_items', 'history_stock_opname_items', 'medication_ingredients', 'medications', 'product_expired_dates', 'product_import_stocks', 'product_packages', 'product_price_histories', 'product_prices', 'product_stock_histories', 'product_stocks', 'product_units', 'purchase_order_items', 'purchase_requisition_items', 'purchase_return_indices', 'stock_mutation_details', 'stock_opname_item_details', 'stock_opname_items', 'transaction_action_details', 'transaction_actions', 'transaction_detail_packages', 'transaction_details', 'transaction_products', 'transaction_recipe_real_details', 'transaction_recipe_reals', 'transaction_recipes', 'products'
        ];

        foreach ($transactionIdTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'transaction_id')) {
                $indexName = $tableName . '_transaction_id_index';
                $exists = collect(DB::select("SELECT indexname FROM pg_indexes WHERE schemaname = 'public' AND tablename = '{$tableName}'"))
                    ->contains('indexname', $indexName);

                if ($exists) {
                    Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                        $table->dropIndex($indexName);
                    });
                }
            }
        }

        foreach ($productIdTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'product_id')) {
                $indexName = $tableName . '_product_id_index';
                $exists = collect(DB::select("SELECT indexname FROM pg_indexes WHERE schemaname = 'public' AND tablename = '{$tableName}'"))
                    ->contains('indexname', $indexName);

                if ($exists) {
                    Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                        $table->dropIndex($indexName);
                    });
                }
            }
        }
    }
};
