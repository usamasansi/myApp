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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('stripe_payment_intent_id')->nullable()->after('stripe_session_id');
            $table->string('idempotency_key')->nullable()->unique()->after('stripe_payment_intent_id');
            $table->unsignedBigInteger('amount_cents')->nullable()->after('amount'); // store in cents too
            $table->string('stripe_customer_id')->nullable()->after('user_id');
            $table->json('stripe_metadata')->nullable()->after('stripe_customer_id');
            $table->string('failure_reason')->nullable()->after('status');
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            //
        });
    }
};
