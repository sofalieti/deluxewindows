<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mailbox_settings', function (Blueprint $table): void {
            $table->text('google_send_refresh_token')->nullable()->after('google_connected_email');
            $table->text('google_send_access_token')->nullable()->after('google_send_refresh_token');
            $table->timestamp('google_send_token_expires_at')->nullable()->after('google_send_access_token');
            $table->string('google_send_connected_email')->nullable()->after('google_send_token_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('mailbox_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'google_send_refresh_token',
                'google_send_access_token',
                'google_send_token_expires_at',
                'google_send_connected_email',
            ]);
        });
    }
};
