<?php

declare(strict_types=1);

namespace App\Orchid\Screens\Lsa;

use App\Services\Ads\GoogleLsaClient;
use App\Services\Ads\GoogleLsaInbox;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Throwable;

class LsaLeadListScreen extends Screen
{
    public function query(GoogleLsaInbox $inbox, GoogleLsaClient $lsa): iterable
    {
        $days = (int) request()->query('days', 30);
        if (! in_array($days, [7, 30, 90], true)) {
            $days = 30;
        }

        $type = (string) request()->query('type', '');
        if (! in_array($type, ['PHONE_CALL', 'MESSAGE'], true)) {
            $type = '';
        }

        $error = $inbox->unavailableReason();
        $result = ['leads' => [], 'warnings' => []];
        if ($error === null) {
            try {
                $result = $inbox->leadList($days, $type !== '' ? $type : null);
            } catch (Throwable $exception) {
                $error = $exception->getMessage();
            }
        }

        return [
            'leads' => $result['leads'],
            'warnings' => $result['warnings'],
            'error' => $error,
            'days' => $days,
            'type' => $type,
            'connectUrl' => $lsa->hasClient() ? $lsa->authorizeUrl() : null,
        ];
    }

    public function name(): ?string
    {
        return 'LSA';
    }

    public function description(): ?string
    {
        return 'Local Services calls and messages. Listen to a call, keep or dispute the charge, and answer a message.';
    }

    public function permission(): ?iterable
    {
        return ['platform.leads'];
    }

    public function layout(): iterable
    {
        return [
            Layout::view('admin.lsa.list'),
        ];
    }
}
