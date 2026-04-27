<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Expand the method enum to include 'chapa'
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE payments MODIFY COLUMN method ENUM(
                'credit_card','debit_card','paypal','bank_transfer','cash','online','chapa'
            ) NOT NULL DEFAULT 'cash'");
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->string('chapa_tx_ref')->nullable()->unique()->after('paypal_payer_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('chapa_tx_ref');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE payments MODIFY COLUMN method ENUM(
                'credit_card','debit_card','paypal','bank_transfer','cash','online'
            ) NOT NULL DEFAULT 'cash'");
        }
    }
};
