<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->unique();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('marital_status', 20)->nullable();
            $table->date('anniversary_date')->nullable();
            $table->string('role', 20)->default('customer')->index();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('schemes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->unsignedSmallInteger('duration_months');
            $table->decimal('monthly_amount', 12, 2)->nullable();
            $table->unsignedTinyInteger('due_day')->default(5);
            $table->text('company_benefit')->nullable();
            $table->text('terms')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('customer_schemes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scheme_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('pending')->index();
            $table->decimal('monthly_amount', 12, 2);
            $table->date('start_date')->nullable();
            $table->date('maturity_date')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('scheme_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_scheme_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('installment_number');
            $table->date('due_date');
            $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('upcoming')->index();
            $table->timestamps();
            $table->unique(['customer_scheme_id', 'installment_number']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheme_installment_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('receipt_number')->unique();
            $table->decimal('amount', 12, 2);
            $table->string('mode', 30);
            $table->string('status', 20)->default('pending')->index();
            $table->string('transaction_id')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('occasion')->nullable();
            $table->string('image_path')->nullable();
            $table->string('discount_type')->nullable();
            $table->decimal('discount_value', 10, 2)->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('scheme_enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheme_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('exchange_enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('metal', 20);
            $table->decimal('estimated_weight', 10, 3)->nullable();
            $table->string('purity')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('staff_remarks')->nullable();
            $table->decimal('final_valuation', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('exchange_enquiries');
        Schema::dropIfExists('scheme_enquiries');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('scheme_installments');
        Schema::dropIfExists('customer_schemes');
        Schema::dropIfExists('schemes');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address', 'date_of_birth', 'marital_status', 'anniversary_date', 'role', 'is_active']);
        });
    }
};
