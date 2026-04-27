<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL: expand method enum; SQLite stores strings so no DDL change needed
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE payments MODIFY COLUMN method ENUM(
                'credit_card','debit_card','paypal','bank_transfer','cash','online'
            ) NOT NULL DEFAULT 'cash'");
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->string('paypal_order_id')->nullable()->unique()->after('transaction_id');
            $table->string('paypal_payer_id')->nullable()->after('paypal_order_id');
            $table->string('bank_reference')->nullable()->after('paypal_payer_id');
            $table->date('bank_transfer_date')->nullable()->after('bank_reference');
            $table->string('received_by')->nullable()->after('bank_transfer_date');
            $table->text('notes')->nullable()->after('received_by');
            $table->timestamp('paid_at')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'paypal_order_id', 'paypal_payer_id',
                'bank_reference', 'bank_transfer_date',
                'received_by', 'notes', 'paid_at',
            ]);
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE payments MODIFY COLUMN method ENUM(
                'cash','credit_card','debit_card','online'
            ) NOT NULL DEFAULT 'cash'");
        }
    }
};
