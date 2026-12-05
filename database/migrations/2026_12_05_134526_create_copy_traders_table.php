<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('copy_traders', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('handle')->nullable();
            $table->string('image')->nullable();
            $table->string('return_rate', 20)->default('0%');
            $table->string('accuracy', 20)->default('0%');
            $table->unsignedInteger('followers')->default(0);
            $table->unsignedInteger('copiers')->default(0);
            $table->string('trading_style')->nullable();
            $table->string('markets')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('copy_traders');
    }
};
