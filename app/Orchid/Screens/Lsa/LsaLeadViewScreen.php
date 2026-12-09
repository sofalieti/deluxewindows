<?php

declare(strict_types=1);

namespace App\Orchid\Screens\Lsa;

use App\Models\LsaLeadComment;
use App\Services\Ads\GoogleLsaInbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Throwable;

class LsaLeadViewScreen extends Screen
{
    public function query(GoogleLsaInbox $inbox): iterable
    {
        [$customer, $leadId] = $this->ids();
        $error = $inbox->unavailableReason();
        $lead = null;
        $conversations = [];

        if ($error === null) {
            try {
                $lead = $inbox->lead($customer, $leadId);
                if ($lead !== null) {
                    $conversations = $inbox->conversations($customer, $leadId);
                }
            } catch (Throwable $exception) {
                $error = $exception->getMessage();
            }
        }

        if ($error === null && $lead === null) {
            abort(404);
        }

        foreach ($conversations as $index => $conversation) {
            unset($conversations[$index]['recording_url']);
        }

        $comments = collect();
        if (Schema::hasTable('lsa_lead_comments')) {
            $comments = LsaLeadComment::query()
                ->with('user')
                ->where('customer_id', $customer)
                ->where('google_lead_id', $leadId)
                ->orderBy('id')
                ->get();
        }

        return [
            'lead' => $lead,
            'conversations' => $conversations,
            'comments' => $comments,
            'error' => $error,
            'customer' => $customer,
            'leadId' => $leadId,
            'validReasons' => GoogleLsaInbox::VALID_REASONS,
            'disputeReasons' => GoogleLsaInbox::DISPUTE_REASONS,
            'commentsReady' => Schema::hasTable('lsa_lead_comments'),
        ];
    }

    public function name(): ?string
    {
        return 'LSA lead';
    }

    public function description(): ?string
    {
        return 'Listen, tell Google whether the lead was real, reply to a message, or leave a comment for the team.';
    }

    public function permission(): ?iterable
    {
        return ['platform.leads'];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('All LSA leads')
                ->icon('bs.arrow-left')
                ->route('platform.lsa'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::view('admin.lsa.lead'),
        ];
    }

    public function markValid(Request $request, GoogleLsaInbox $inbox): mixed
    {
        [$customer, $leadId] = $this->ids();
        $data = $request->validate([
            'reason' => ['required', Rule::in(array_keys(GoogleLsaInbox::VALID_REASONS))],
        ]);

        try {
            $inbox->markValid($customer, $leadId, $data['reason']);
        } catch (Throwable $exception) {
            Toast::error($exception->getMessage());

            return back();
        }

        Toast::success('Marked as a valid lead. Google keeps the charge.');

        return $this->backToLead($customer, $leadId);
    }

    public function dispute(Request $request, GoogleLsaInbox $inbox): mixed
    {
        [$customer, $leadId] = $this->ids();
        $data = $request->validate([
            'reason' => ['required', Rule::in(array_keys(GoogleLsaInbox::DISPUTE_REASONS))],
            'other_comment' => ['nullable', 'string', 'max:1000', 'required_if:reason,OTHER_DISSATISFIED_REASON'],
        ]);

        try {
            $decision = $inbox->dispute($customer, $leadId, $data['reason'], (string) ($data['other_comment'] ?? ''));
        } catch (Throwable $exception) {
            Toast::error($exception->getMessage());

            return back();
        }

        Toast::success(GoogleLsaInbox::creditDecisionText($decision));

        return $this->backToLead($customer, $leadId);
    }

    public function reply(Request $request, GoogleLsaInbox $inbox): mixed
    {
        [$customer, $leadId] = $this->ids();
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1500'],
        ]);

        try {
            $inbox->reply($customer, $leadId, $data['message']);
        } catch (Throwable $exception) {
            Toast::error($exception->getMessage());

            return back();
        }

        Toast::success('Reply sent to the customer.');

        return $this->backToLead($customer, $leadId);
    }

    public function addComment(Request $request): mixed
    {
        [$customer, $leadId] = $this->ids();
        abort_unless(Schema::hasTable('lsa_lead_comments'), 503, 'Run php artisan migrate before saving comments.');

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        LsaLeadComment::query()->create([
            'customer_id' => $customer,
            'google_lead_id' => $leadId,
            'user_id' => Auth::id(),
            'body' => trim($data['body']),
        ]);

        Toast::success('Comment saved. It stays in this admin and is not sent to the customer.');

        return $this->backToLead($customer, $leadId);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function ids(): array
    {
        $customer = (string) request()->route('customer');
        $leadId = (string) request()->route('lead');
        abort_unless(preg_match('/^\d{1,20}$/', $customer) === 1 && preg_match('/^\d{1,20}$/', $leadId) === 1, 404);

        return [$customer, $leadId];
    }

    private function backToLead(string $customer, string $leadId): mixed
    {
        return redirect()->route('platform.lsa.lead', [
            'customer' => $customer,
            'lead' => $leadId,
        ]);
    }
}
