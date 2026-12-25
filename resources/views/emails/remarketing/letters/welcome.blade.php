@extends('emails.remarketing.layout')

@section('content')
  <tr>
    <td class="dw-pad" style="padding:32px 32px 8px; font-family:Arial, Helvetica, sans-serif; font-size:16px; line-height:1.6; color:#33475b;">
      <h1 class="dw-h1" style="margin:0 0 12px; font-size:28px; line-height:1.2; color:#10202e; font-weight:bold;">Thanks for reaching out, {{ $greetingName }}</h1>
      <p style="margin:0 0 16px;">Call or text <a href="tel:{{ $phoneTel }}" style="color:#0b4a75; font-weight:bold; text-decoration:none;">{{ $phoneDisplay }}</a></p>
      <p style="margin:0 0 16px;">You asked us about new windows or doors — here’s exactly what happens next, so there are no surprises.</p>

      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:8px 0 20px;">
        @foreach ([
          ['1', 'We call to pick a time', 'Within one business day, for a visit when it suits you.'],
          ['2', 'A free in-home visit', 'We measure every opening, show real samples and answer every question. No pressure, no “today only” pricing.'],
          ['3', 'A written quote', 'Itemized by window, in writing within 24 hours. Take your time and compare.'],
        ] as [$num, $title, $text])
          <tr>
            <td valign="top" width="44" style="padding:0 0 14px;">
              <div style="width:32px; height:32px; border-radius:16px; background-color:#e8f0f7; color:#0b4a75; font-weight:bold; font-size:15px; line-height:32px; text-align:center;">{{ $num }}</div>
            </td>
            <td valign="top" style="padding:4px 0 14px; font-family:Arial, Helvetica, sans-serif; font-size:16px; line-height:1.5; color:#33475b;">
              <b style="color:#10202e;">{{ $title }}</b><br>{{ $text }}
            </td>
          </tr>
        @endforeach
      </table>

      <p style="margin:0 0 10px;"><b style="color:#10202e;">Three things that make the visit faster:</b></p>
      <ul style="margin:0 0 20px; padding-left:20px;">
        <li style="margin:0 0 6px;">Which rooms bother you most (drafts, noise, heat, foggy glass)</li>
        <li style="margin:0 0 6px;">Any HOA rules about frame colors or styles</li>
        <li style="margin:0 0 6px;">A rough budget range — we’ll show options inside it</li>
      </ul>

      <p style="margin:0 0 4px;">In the meantime, here’s what finished projects look like:</p>
      @include('emails.remarketing.partials.button', ['href' => $link('/gallery', 'button'), 'label' => 'See real Bay Area projects'])
      <p style="margin:24px 0 0;">Talk soon,<br><b style="color:#10202e;">The Deluxe Windows team</b></p>
    </td>
  </tr>
@endsection

@section('after_contact')
  @include('emails.remarketing.partials.hero', ['src' => $img('welcome.jpg'), 'alt' => 'Homeowners in front of their house with new black-frame windows', 'href' => $link('/gallery', 'hero')])
@endsection
