<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('insurer_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('policy_number', 100);
            $table->decimal('premium_amount', 12, 2);
            $table->string('frequency', 20)->default('annual');
            $table->date('start_date')->nullable();
            $table->date('renewal_date')->index();
            $table->string('status', 20)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['agency_id','policy_number']);
            $table->index(['agency_id','renewal_date','status']);
            $table->index(['agency_id','customer_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('policies'); }
};