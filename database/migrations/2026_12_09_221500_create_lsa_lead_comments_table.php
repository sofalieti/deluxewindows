<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lsa_lead_comments', function (Blueprint $table): void {
            $table->id();
            $table->string('customer_id', 20);
            $table->string('google_lead_id', 20);
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();

            $table->index(['customer_id', 'google_lead_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lsa_lead_comments');
    }
};
