<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('avatar_path')->nullable()->after('email');
            $table->string('city')->nullable()->after('country');
            $table->string('state')->nullable()->after('city');
            $table->string('zip_code')->nullable()->after('state');
            $table->string('kyc_status')->default('unverified')->after('is_suspended');
            $table->string('kyc_legal_name')->nullable()->after('kyc_status');
            $table->date('kyc_date_of_birth')->nullable()->after('kyc_legal_name');
            $table->string('kyc_nationality')->nullable()->after('kyc_date_of_birth');
            $table->string('kyc_occupation')->nullable()->after('kyc_nationality');
            $table->string('kyc_source_of_funds')->nullable()->after('kyc_occupation');
            $table->text('kyc_address')->nullable()->after('kyc_source_of_funds');
            $table->string('kyc_document_type')->nullable()->after('kyc_address');
            $table->string('kyc_document_number')->nullable()->after('kyc_document_type');
            $table->string('kyc_document_front_path')->nullable()->after('kyc_document_number');
            $table->string('kyc_document_back_path')->nullable()->after('kyc_document_front_path');
            $table->string('kyc_selfie_path')->nullable()->after('kyc_document_back_path');
            $table->date('kyc_document_expiry')->nullable()->after('kyc_selfie_path');
            $table->timestamp('kyc_submitted_at')->nullable()->after('kyc_document_expiry');
            $table->timestamp('kyc_approved_at')->nullable()->after('kyc_submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'avatar_path',
                'city',
                'state',
                'zip_code',
                'kyc_status',
                'kyc_legal_name',
                'kyc_date_of_birth',
                'kyc_nationality',
                'kyc_occupation',
                'kyc_source_of_funds',
                'kyc_address',
                'kyc_document_type',
                'kyc_document_number',
                'kyc_document_front_path',
                'kyc_document_back_path',
                'kyc_selfie_path',
                'kyc_document_expiry',
                'kyc_submitted_at',
                'kyc_approved_at',
            ]);
        });
    }
};
