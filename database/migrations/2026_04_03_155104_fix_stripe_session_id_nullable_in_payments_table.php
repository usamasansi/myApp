<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_fix_stripe_session_id_nullable_in_payments_table.php

    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('stripe_session_id')->nullable()->change(); // ← was NOT NULL
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('stripe_session_id')->nullable(false)->change();
        });
    }
};
