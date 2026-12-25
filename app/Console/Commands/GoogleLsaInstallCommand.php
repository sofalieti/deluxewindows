<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Ads\GoogleLsaClient;
use Illuminate\Console\Command;
use Throwable;

class GoogleLsaInstallCommand extends Command
{
    protected $signature = 'ads:lsa-install';

    protected $description = 'Copy Google LSA credentials from the process environment into .env';

    public function handle(GoogleLsaClient $lsa): int
    {
        $path = $lsa->envPath();
        $pairs = [];

        foreach ([
            'GOOGLE_LSA_CLIENT_ID',
            'GOOGLE_LSA_CLIENT_SECRET',
            'GOOGLE_LSA_REFRESH_TOKEN',
            'GOOGLE_LSA_MANAGER_CUSTOMER_ID',
            'GOOGLE_LSA_OAUTH_STATE',
        ] as $key) {
            $value = getenv($key);
            if (! is_string($value) || trim($value) === '') {
                continue;
            }

            $value = trim($value);
            if ($key === 'GOOGLE_LSA_REFRESH_TOKEN' && GoogleLsaClient::readEnvValue($path, $key) !== '') {
                $this->line('GOOGLE_LSA_REFRESH_TOKEN already on the server; left in place.');

                continue;
            }

            $pairs[$key] = $value;
        }

        if ($pairs === []) {
            $this->info('No Google LSA environment values to store.');

            return self::SUCCESS;
        }

        try {
            GoogleLsaClient::upsertEnvFile($path, $pairs);
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        foreach (array_keys($pairs) as $key) {
            $this->line($key.' stored');
        }

        return self::SUCCESS;
    }
}
