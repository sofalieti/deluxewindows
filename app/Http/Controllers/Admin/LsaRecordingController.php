<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Ads\GoogleLsaInbox;
use Illuminate\Http\Response;
use Throwable;

class LsaRecordingController extends Controller
{
    public function show(
        string $customer,
        string $lead,
        string $conversation,
        GoogleLsaInbox $inbox,
    ): Response {
        abort_unless(auth()->user()?->hasAnyAccess('platform.leads'), 403);

        try {
            $url = $inbox->recordingUrl($customer, $lead, $conversation);
        } catch (Throwable $exception) {
            report($exception);
            abort(502, 'Could not load the Local Services recording.');
        }

        abort_if($url === null, 404, 'No recording for this call.');

        try {
            $upstream = $inbox->downloadRecording($url);
        } catch (Throwable $exception) {
            report($exception);
            abort(502, 'Could not load the Local Services recording.');
        }

        if (! $upstream->successful()) {
            abort($upstream->status() === 404 ? 404 : 502, 'Local Services recording unavailable.');
        }

        $contentType = (string) ($upstream->header('Content-Type') ?: 'audio/mpeg');
        if (! str_starts_with(strtolower($contentType), 'audio/')) {
            $contentType = 'audio/mpeg';
        }

        return response($upstream->body(), 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="lsa-'.$lead.'-'.$conversation.'.mp3"',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }
}
