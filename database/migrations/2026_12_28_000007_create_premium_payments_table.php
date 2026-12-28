<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('premium_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('policy_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount_due',12,2);
            $table->date('due_date');
            $table->decimal('paid_amount',12,2)->default(0);
            $table->dateTime('paid_at')->nullable();
            $table->string('status',20)->default('due');
            $table->string('reference',120)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['agency_id','due_date','status']);
            $table->index(['policy_id','due_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('premium_payments'); }
};