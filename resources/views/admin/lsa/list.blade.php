<div class="bg-white rounded shadow-sm p-4 mb-3">
  <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
    @foreach(['' => 'All', 'PHONE_CALL' => 'Calls', 'MESSAGE' => 'Messages'] as $value => $label)
      <a
        href="{{ route('platform.lsa', array_filter(['days' => $days, 'type' => $value])) }}"
        class="btn btn-sm {{ $type === $value ? 'btn-primary' : 'btn-light' }}"
      >{{ $label }}</a>
    @endforeach
    <span class="mx-2 text-muted">·</span>
    @foreach([7 => '7 days', 30 => '30 days', 90 => '90 days'] as $value => $label)
      <a
        href="{{ route('platform.lsa', array_filter(['days' => $value, 'type' => $type])) }}"
        class="btn btn-sm {{ (int) $days === $value ? 'btn-outline-primary' : 'btn-light' }}"
      >{{ $label }}</a>
    @endforeach
    @if($connectUrl)
      <a href="{{ $connectUrl }}" class="btn btn-sm btn-outline-secondary ms-auto">Reconnect Google Ads</a>
    @endif
  </div>

  @if($error)
    <div class="alert alert-warning mb-0">
      <div>{{ $error }}</div>
      @if($connectUrl)
        <a href="{{ $connectUrl }}" class="btn btn-sm btn-primary mt-2">Connect the Google account that has Ads access</a>
      @endif
    </div>
  @else
    @foreach($warnings as $warning)
      <div class="alert alert-warning">{{ $warning }}</div>
    @endforeach
    @if($warnings !== [] && $connectUrl)
      <a href="{{ $connectUrl }}" class="btn btn-sm btn-primary mb-3">Connect the Google account that has Ads access</a>
    @endif
  @endif

  @if(!$error && $warnings === [] && $leads === [])
    <p class="text-muted mb-0">No Local Services leads in this range.</p>
  @endif

  @if($leads !== [])
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>When</th>
            <th>Type</th>
            <th>Customer</th>
            <th>LSA account</th>
            <th>Phone</th>
            <th>Charge</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($leads as $lead)
            <tr>
              <td>{{ $lead['created_at'] }}</td>
              <td>{{ $lead['type'] === 'PHONE_CALL' ? 'Call' : ($lead['type'] === 'MESSAGE' ? 'Message' : str_replace('_', ' ', strtolower($lead['type']))) }}</td>
              <td>{{ $lead['name'] !== '' ? $lead['name'] : 'Unknown name' }}</td>
              <td>{{ $lead['account_label'] }}</td>
              <td>
                {{ $lead['phone'] }}
                @if($lead['extension'] !== '')
                  <span class="text-muted">x{{ $lead['extension'] }}</span>
                @endif
              </td>
              <td>
                {{ $lead['charged'] ? 'Charged' : 'Not charged' }}
                @if($lead['credit_state'] === 'CREDITED')
                  <span class="text-muted">· credited</span>
                @endif
                @if($lead['feedback_submitted'])
                  <div class="text-muted small">Feedback sent</div>
                @endif
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-primary" href="{{ route('platform.lsa.lead', ['customer' => $lead['customer_id'], 'lead' => $lead['id']]) }}">Open</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
