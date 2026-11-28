<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('fname')->nullable()->after('username');
            $table->string('lname')->nullable()->after('fname');
            $table->string('phone')->nullable()->after('lname');
            $table->string('currency')->nullable()->after('phone');
            $table->string('country')->nullable()->after('currency');
            $table->boolean('is_admin')->default(false)->after('country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'fname',
                'lname',
                'phone',
                'currency',
                'country',
                'is_admin',
            ]);
        });
    }
};
