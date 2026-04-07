<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            // Gateway column — stripe or paypal
            $table->string('gateway')->default('stripe')->after('id');

            // PayPal specific columns
            $table->string('paypal_order_id')->nullable()->unique()->after('stripe_session_id');
            $table->string('paypal_transaction_id')->nullable()->after('paypal_order_id');
            $table->timestamp('stripe_paid_at')->nullable()->after('status');
            $table->timestamp('paypal_paid_at')->nullable()->after('stripe_paid_at');
        });
    }



    /**
     * Reverse the migrations.
     */

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'gateway',
                'paypal_order_id',
                'paypal_transaction_id',
                'stripe_paid_at',
                'paypal_paid_at',
            ]);
        });
    }
};
