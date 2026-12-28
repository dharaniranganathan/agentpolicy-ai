<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('assigned_agent_id')->nullable()->after('agency_id')->constrained('users')->nullOnDelete();
            $table->index(['agency_id', 'assigned_agent_id']);
        });

        Schema::table('policies', function (Blueprint $table) {
            $table->foreignId('assigned_agent_id')->nullable()->after('agency_id')->constrained('users')->nullOnDelete();
            $table->index(['agency_id', 'assigned_agent_id']);
        });
    }

    public function down(): void
    {
        Schema::table('policies', function (Blueprint $table) {
            $table->dropIndex(['agency_id', 'assigned_agent_id']);
            $table->dropConstrainedForeignId('assigned_agent_id');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['agency_id', 'assigned_agent_id']);
            $table->dropConstrainedForeignId('assigned_agent_id');
        });
    }
};
