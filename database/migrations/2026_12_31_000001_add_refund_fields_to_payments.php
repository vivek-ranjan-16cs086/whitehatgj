<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway_refund_id')->nullable()->after('transaction_id');
            $table->timestamp('refunded_at')->nullable()->after('paid_at');
            $table->unsignedBigInteger('refunded_by')->nullable()->after('recorded_by');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['gateway_refund_id', 'refunded_at', 'refunded_by']);
        });
    }
};
