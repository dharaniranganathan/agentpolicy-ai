<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cashbook_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('entry_type', 12);
            $table->string('category', 80);
            $table->string('description', 255);
            $table->decimal('amount', 12, 2);
            $table->date('entry_date');
            $table->string('payment_method', 30)->default('cash');
            $table->string('reference', 120)->nullable();
            $table->timestamps();
            $table->index(['agency_id', 'entry_type', 'entry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashbook_entries');
    }
};
