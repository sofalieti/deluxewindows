<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="color-scheme" content="light">
  <meta name="supported-color-schemes" content="light">
  <title>{{ $letter['subject'] }}</title>
  <!--[if mso]>
  <noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
  <![endif]-->
  <style>
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
    a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; }
    @media only screen and (max-width: 620px) {
      .dw-container { width: 100% !important; }
      .dw-pad { padding-left: 22px !important; padding-right: 22px !important; }
      .dw-h1 { font-size: 24px !important; line-height: 1.25 !important; }
      .dw-btn a { display: block !important; }
      .dw-stack { display: block !important; width: 100% !important; }
      .dw-logo { width: 132px !important; }
      .dw-header-phone { font-size: 15px !important; }
    }
  </style>
</head>
<body style="margin:0; padding:0; background-color:#eef2f6;">
  {{-- Preheader: the grey preview line next to the subject in the inbox. --}}
  <div style="display:none; font-size:1px; line-height:1px; max-height:0; max-width:0; opacity:0; overflow:hidden; mso-hide:all;">
    {{ $letter['preheader'] }}{!! str_repeat('&#847;&zwnj;&nbsp;', 60) !!}
  </div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef2f6;">
    <tr>
      <td align="center" style="padding:24px 10px;">
        <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
        <table role="presentation" class="dw-container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; background-color:#ffffff; border-radius:16px; overflow:hidden;">
          <tr>
            <td bgcolor="#ffffff" style="background-color:#ffffff; padding:18px 32px 12px; border-bottom:1px solid #e3e9ef;" class="dw-pad">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td valign="middle" align="left">
                    <a href="{{ $link('/', 'logo') }}" target="_blank" style="text-decoration:none;">
                      <img class="dw-logo" src="{{ $img('logo.png') }}" width="180" alt="Deluxe Windows" style="display:block; width:180px; height:auto; color:#0b4a75; font-family:Arial, sans-serif; font-size:18px; font-weight:bold;">
                    </a>
                  </td>
                  <td class="dw-header-phone" valign="middle" align="right" style="font-family:Arial, Helvetica, sans-serif; font-size:16px; line-height:1.3; white-space:nowrap;">
                    <a href="tel:{{ $phoneTel }}" style="color:#0b4a75; font-weight:bold; text-decoration:none;">{{ $phoneDisplay }}</a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          @yield('content')

          <tr>
            <td style="padding:28px 32px 8px; border-top:1px solid #e3e9ef; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.5; color:#33475b;" class="dw-pad">
              Questions? Call or text <a href="tel:{{ $phoneTel }}" style="color:#0b4a75; font-weight:bold; text-decoration:none;">{{ $phoneDisplay }}</a> or just reply to this email — a real person reads every reply.
            </td>
          </tr>

          @yield('after_contact')

          <tr>
            <td style="padding:16px 32px 28px; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:1.6; color:#7b8a97;" class="dw-pad">
              {{ $letter['reason'] }}<br>
              Deluxe Windows · {{ $address }} · CA Lic. #{{ $license }}<br>
              <a href="{{ $unsubscribeUrl }}" target="_blank" style="color:#7b8a97; text-decoration:underline;">Unsubscribe</a> from these emails at any time.
            </td>
          </tr>
        </table>
        <!--[if mso]></td></tr></table><![endif]-->
      </td>
    </tr>
  </table>
</body>
</html>
