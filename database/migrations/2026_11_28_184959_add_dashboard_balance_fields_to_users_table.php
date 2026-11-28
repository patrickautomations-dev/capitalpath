<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->decimal('main_balance', 15, 2)->default(0)->after('country');
            $table->decimal('profit_balance', 15, 2)->default(0)->after('main_balance');
            $table->decimal('total_investment', 15, 2)->default(0)->after('profit_balance');
            $table->decimal('current_investment', 15, 2)->default(0)->after('total_investment');
            $table->decimal('pending_investment', 15, 2)->default(0)->after('current_investment');
            $table->decimal('total_withdrawals', 15, 2)->default(0)->after('pending_investment');
            $table->decimal('pending_withdraw', 15, 2)->default(0)->after('total_withdrawals');
            $table->decimal('referral_earn', 15, 2)->default(0)->after('pending_withdraw');
            $table->string('current_plan')->nullable()->after('referral_earn');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'main_balance',
                'profit_balance',
                'total_investment',
                'current_investment',
                'pending_investment',
                'total_withdrawals',
                'pending_withdraw',
                'referral_earn',
                'current_plan',
            ]);
        });
    }
};
