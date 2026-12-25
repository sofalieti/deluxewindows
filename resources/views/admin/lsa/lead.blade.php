<div class="bg-white rounded shadow-sm p-4 mb-3">
  @if($error)
    <div class="alert alert-warning mb-0">{{ $error }}</div>
  @elseif($lead)
    <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">
      <div>
        <h2 class="h4 mb-1">{{ $lead['name'] !== '' ? $lead['name'] : 'Unknown name' }}</h2>
        <div class="text-muted">
          {{ $lead['type'] === 'PHONE_CALL' ? 'Call' : ($lead['type'] === 'MESSAGE' ? 'Message' : str_replace('_', ' ', strtolower($lead['type']))) }}
          · {{ $lead['created_at'] }}
          · {{ str_replace('_', ' ', strtolower($lead['status'])) }}
        </div>
        <div class="text-muted">LSA account: {{ $lead['account_label'] }}</div>
        @if($lead['phone'] !== '')
          <div class="mt-2">
            <a href="tel:{{ $lead['phone'] }}">{{ $lead['phone'] }}</a>
            @if($lead['extension'] !== '')
              <span class="text-muted">extension {{ $lead['extension'] }}</span>
            @endif
          </div>
        @endif
      </div>
      <div class="text-end">
        <div>{{ $lead['charged'] ? 'Charged' : 'Not charged' }}</div>
        @if($lead['credit_state'] !== '')
          <div class="text-muted">Credit: {{ str_replace('_', ' ', strtolower($lead['credit_state'])) }}</div>
        @endif
        @if($lead['feedback_submitted'])
          <div class="text-muted">Feedback already sent to Google</div>
        @endif
      </div>
    </div>

    @if($lead['note'] !== '')
      <div class="border rounded p-3 mb-4">
        <div class="text-muted small mb-1">Note stored in Google</div>
        <div>{{ $lead['note'] }}</div>
      </div>
    @endif

    @php
      $calls = array_values(array_filter($conversations, fn (array $item): bool => $item['channel'] === 'PHONE_CALL'));
      $messages = array_values(array_filter($conversations, fn (array $item): bool => $item['channel'] !== 'PHONE_CALL' || $item['text'] !== ''));
    @endphp

    @if($calls !== [])
      <h3 class="h5">Calls</h3>
      @foreach($calls as $call)
        <div class="border rounded p-3 mb-3">
          <div class="text-muted small mb-2">{{ $call['at'] }} @if($call['duration'] !== '') · {{ $call['duration'] }} @endif</div>
          @if($call['has_recording'])
            <audio controls preload="none" src="{{ route('platform.lsa.recording', ['customer' => $customer, 'lead' => $leadId, 'conversation' => $call['id']]) }}"></audio>
          @else
            <div class="text-muted">Google did not attach a recording to this call.</div>
          @endif
        </div>
      @endforeach
    @endif

    @if($lead['type'] === 'MESSAGE' || $messages !== [])
      <h3 class="h5 mt-4">Messages</h3>
      @forelse($messages as $message)
        <div class="border rounded p-3 mb-2">
          <div class="text-muted small mb-1">
            {{ $message['participant'] === 'ADVERTISER' ? 'Us' : 'Customer' }}
            · {{ str_replace('_', ' ', strtolower($message['channel'])) }}
            · {{ $message['at'] }}
          </div>
          <div>{{ $message['text'] !== '' ? $message['text'] : 'No text on this event.' }}</div>
        </div>
      @empty
        <p class="text-muted">No messages on this lead yet.</p>
      @endforelse

      @if($lead['type'] === 'MESSAGE')
        <form method="post" action="{{ route('platform.lsa.lead', ['customer' => $customer, 'lead' => $leadId, 'method' => 'reply']) }}" class="mt-3">
          @csrf
          <label class="form-label" for="lsa-reply">Reply to the customer</label>
          <textarea id="lsa-reply" name="message" class="form-control" rows="3" maxlength="1500" required>{{ old('message') }}</textarea>
          <button class="btn btn-primary mt-2" type="submit">Send reply</button>
        </form>
      @endif
    @endif

    <h3 class="h5 mt-4">Charge</h3>
    <p class="text-muted">A valid lead keeps the charge. A dispute asks Google to credit it.</p>
    <div class="d-flex flex-wrap gap-2 mb-3">
      @foreach($validReasons as $value => $label)
        <form method="post" action="{{ route('platform.lsa.lead', ['customer' => $customer, 'lead' => $leadId, 'method' => 'markValid']) }}">
          @csrf
          <input type="hidden" name="reason" value="{{ $value }}">
          <button class="btn {{ $value === 'SERVICE_RELATED' ? 'btn-success' : 'btn-outline-success' }}" type="submit">{{ $label }}</button>
        </form>
      @endforeach
    </div>
    <form method="post" action="{{ route('platform.lsa.lead', ['customer' => $customer, 'lead' => $leadId, 'method' => 'dispute']) }}">
      @csrf
      <div class="row g-2">
        <div class="col-md-4">
          <label class="form-label" for="lsa-reason">Dispute reason</label>
          <select id="lsa-reason" name="reason" class="form-select" required>
            @foreach($disputeReasons as $value => $label)
              <option value="{{ $value }}" @selected(old('reason') === $value)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label" for="lsa-other">Comment for Google</label>
          <input id="lsa-other" name="other_comment" value="{{ old('other_comment') }}" class="form-control" maxlength="1000" placeholder="Required when the reason is Other">
        </div>
      </div>
      <button class="btn btn-outline-danger mt-2" type="submit">Dispute this charge</button>
    </form>

    <h3 class="h5 mt-4">Team comments</h3>
    <p class="text-muted">These stay in this admin. They are not sent to the customer or to Google.</p>
    @forelse($comments as $comment)
      <div class="border rounded p-3 mb-2">
        <div class="text-muted small mb-1">{{ $comment->user?->name ?: 'Someone' }} · {{ $comment->created_at?->timezone(config('app.timezone'))->format('M j, Y g:i a') }}</div>
        <div>{{ $comment->body }}</div>
      </div>
    @empty
      <p class="text-muted">No comments yet.</p>
    @endforelse

    @if($commentsReady)
      <form method="post" action="{{ route('platform.lsa.lead', ['customer' => $customer, 'lead' => $leadId, 'method' => 'addComment']) }}" class="mt-3">
        @csrf
        <label class="form-label" for="lsa-comment">Add a comment</label>
        <textarea id="lsa-comment" name="body" class="form-control" rows="3" maxlength="2000" required></textarea>
        <button class="btn btn-light mt-2" type="submit">Save comment</button>
      </form>
    @endif
  @endif
</div>
