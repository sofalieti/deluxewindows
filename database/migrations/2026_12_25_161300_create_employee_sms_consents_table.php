<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_sms_consents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('phone');
            $table->text('signed_name');
            $table->string('disclosure_version', 32);
            $table->text('disclosure');
            $table->timestamp('consented_at');
            $table->timestamp('revoked_at')->nullable();
            $table->index(['user_id', 'revoked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_sms_consents');
    }
};
