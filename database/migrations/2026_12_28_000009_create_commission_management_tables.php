<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('commission_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('insurer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 120);
            $table->decimal('rate_percent', 7, 4);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['agency_id', 'is_active']);
        });

        Schema::create('commission_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('policy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('commission_rule_id')->nullable()->constrained('commission_rules')->nullOnDelete();
            $table->decimal('premium_basis', 12, 2);
            $table->decimal('rate_percent', 7, 4);
            $table->decimal('expected_amount', 12, 2);
            $table->decimal('received_amount', 12, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->date('received_at')->nullable();
            $table->string('reference', 120)->nullable();
            $table->timestamps();
            $table->unique('policy_id');
            $table->index(['agency_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_entries');
        Schema::dropIfExists('commission_rules');
    }
};
