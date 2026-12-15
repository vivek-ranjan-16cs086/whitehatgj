<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('kyc_status', 20)->default('details')->index();
            $table->text('kyc_document')->nullable();
            $table->text('kyc_reason')->nullable();
            $table->timestamp('kyc_submitted_at')->nullable();
            $table->timestamp('kyc_reviewed_at')->nullable();
            $table->unsignedBigInteger('kyc_reviewer_id')->nullable();
        });
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::table('users')->whereNull('email')->exists()) {
            throw new RuntimeException('Complete missing emails before reverting mobile registration.');
        }
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->dropIndex(['kyc_status']);
            $table->dropColumn(['phone_verified_at', 'kyc_status', 'kyc_document', 'kyc_reason',
                'kyc_submitted_at', 'kyc_reviewed_at', 'kyc_reviewer_id']);
        });
    }
};
