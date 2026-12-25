<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Employee SMS alerts | Deluxe Windows</title>
  <style>
    body { margin: 0; background: #f3f6fa; color: #172635; font: 1rem/1.5 system-ui, sans-serif; }
    main { max-width: 39rem; margin: 2rem auto; padding: 1.5rem; border-radius: .75rem; background: #fff; }
    h1 { line-height: 1.2; }
    a { color: #075398; }
    label { display: block; }
    .field { margin-block: 1rem; }
    .field input { box-sizing: border-box; display: block; width: 100%; margin-top: .25rem; padding: .6rem; font: inherit; border: 1px solid #637385; border-radius: .3rem; }
    .checkbox { display: flex; gap: .6rem; align-items: flex-start; }
    .checkbox input { flex: 0 0 auto; margin: .35rem 0 0; }
    button { font: inherit; padding: .55rem .85rem; border: 1px solid #075398; border-radius: .3rem; color: #fff; background: #075398; cursor: pointer; }
    button.secondary { color: #075398; background: #fff; }
    .feedback { border-left: .25rem solid #075398; padding: .6rem .8rem; background: #edf5fd; }
    .error { color: #9c201b; }
  </style>
</head>
<body>
<main>
  @if(empty($publicForm))
    <a href="{{ route('platform.index') }}">Back to the dashboard</a>
  @endif
  <h1>Employee SMS alerts</h1>
  <p>Deluxe Windows, Inc. employee program. SMS alerts are not currently being sent. Signing up is optional.</p>

  @if(session('status'))
    <p class="feedback" role="status">{{ session('status') }}</p>
  @endif
  @if(isset($confirmation))
    <p>{{ $lastFour === null ? 'Withdraw your consent for employee SMS alerts?' : 'Save your consent for the mobile number ending in '.$lastFour.'?' }}</p>
    <form method="post" action="{{ route('employee-sms.apply', ['token' => $confirmation]) }}">
      @csrf
      <button type="submit">{{ $lastFour === null ? 'Confirm withdrawal' : 'Confirm SMS consent' }}</button>
    </form>
  @else
  @if($consent)
    <p>Consent on file for the mobile number ending in <strong>{{ substr($consent->phone, -4) }}</strong>, recorded on {{ $consent->consented_at->toFormattedDateString() }}.</p>
    <form method="post" action="{{ route('platform.employee-sms.destroy') }}">
      @csrf
      @method('DELETE')
      <button class="secondary" type="submit">Withdraw SMS consent</button>
    </form>
    <h2>Sign up with a different number</h2>
    <p>Submitting this form with a new number withdraws consent for your previous number.</p>
  @elseif(empty($publicForm))
    <p>No SMS consent is on file for your account.</p>
  @else
    <p>No sign-in is required. After submitting, confirm using the link sent to the email address on your employee account. Confirming a new number replaces your previous consent.</p>
  @endif

  <form method="post" action="{{ route(!empty($publicForm) ? 'employee-sms.request' : 'platform.employee-sms.store') }}">
    @csrf
    @if(!empty($publicForm))
      <input type="hidden" name="intent" value="subscribe">
      <label class="field" for="email">
        Employee account email
        <input id="email" name="email" type="email" autocomplete="email" maxlength="254" value="{{ old('intent') === 'subscribe' ? old('email') : '' }}" required>
      </label>
      @if(old('intent') === 'subscribe')
        @error('email') <p class="error" role="alert">{{ $message }}</p> @enderror
      @endif
    @endif
    <label class="field" for="phone">
      Your US or Canadian mobile number
      <input id="phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="32" required>
    </label>
    @error('phone') <p class="error" role="alert">{{ $message }}</p> @enderror
    <label class="field" for="signed_name">
      Your full name (electronic signature)
      <input id="signed_name" name="signed_name" type="text" autocomplete="name" value="{{ old('signed_name') }}" maxlength="120" required>
    </label>
    @error('signed_name') <p class="error" role="alert">{{ $message }}</p> @enderror
    <label class="checkbox" for="consent">
      <input id="consent" name="consent" type="checkbox" value="1" autocomplete="off" aria-describedby="sms-policies">
      <span>{{ $disclosure }}</span>
    </label>
    @error('consent') <p class="error" role="alert">{{ $message }}</p> @enderror
    <p id="sms-policies">
      <a href="{{ url('/privacy-policy') }}#employee-sms-privacy" target="_blank" rel="noopener">Privacy Policy</a>
      and <a href="{{ url('/terms') }}#employee-sms-terms" target="_blank" rel="noopener">Employee SMS Terms</a>
    </p>
    <button type="submit">{{ !empty($publicForm) ? 'Send confirmation email' : 'Save SMS consent' }}</button>
  </form>
  @if(!empty($publicForm))
    <h2>Withdraw SMS consent</h2>
    <p>Use your employee account email to receive a secure withdrawal link.</p>
    <form method="post" action="{{ route('employee-sms.request') }}">
      @csrf
      <input type="hidden" name="intent" value="withdraw">
      <label class="field" for="withdraw-email">
        Employee account email
        <input id="withdraw-email" name="email" type="email" autocomplete="email" maxlength="254" value="{{ old('intent') === 'withdraw' ? old('email') : '' }}" required>
      </label>
      @if(old('intent') === 'withdraw')
        @error('email') <p class="error" role="alert">{{ $message }}</p> @enderror
      @endif
      <button class="secondary" type="submit">Send withdrawal email</button>
    </form>
  @else
    <p><a href="{{ route('employee-sms.show') }}">Open the form that does not require sign-in</a></p>
  @endif
  @endif
</main>
</body>
</html>
