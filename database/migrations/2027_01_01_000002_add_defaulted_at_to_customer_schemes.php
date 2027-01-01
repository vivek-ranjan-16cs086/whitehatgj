<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::table('customer_schemes', fn (Blueprint $table) => $table->timestamp('defaulted_at')->nullable()->after('admin_notes')); }
    public function down(): void { Schema::table('customer_schemes', fn (Blueprint $table) => $table->dropColumn('defaulted_at')); }
};
