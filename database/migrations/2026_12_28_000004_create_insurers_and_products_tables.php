<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('insurers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->timestamps();
            $table->unique(['agency_id','name']);
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('insurer_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category', 60)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['agency_id','insurer_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
        Schema::dropIfExists('insurers');
    }
};