<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('stripe_payment_intent_id')->nullable()->unique()->after('transaction_id');
            $table->string('stripe_client_secret')->nullable()->after('stripe_payment_intent_id');
            $table->text('failure_reason')->nullable()->after('stripe_client_secret');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['stripe_payment_intent_id', 'stripe_client_secret', 'failure_reason']);
        });
    }
};
