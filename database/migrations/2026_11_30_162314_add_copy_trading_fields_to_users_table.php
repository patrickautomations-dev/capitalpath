<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->decimal('pending_copy', 15, 2)->default(0)->after('current_plan');
            $table->decimal('total_copy', 15, 2)->default(0)->after('pending_copy');
            $table->decimal('active_copy', 15, 2)->default(0)->after('total_copy');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['pending_copy', 'total_copy', 'active_copy']);
        });
    }
};
