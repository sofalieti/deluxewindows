@php($secondary = ($variant ?? 'primary') === 'secondary')
<table role="presentation" cellpadding="0" cellspacing="0" border="0" class="dw-btn" style="margin:{{ $margin ?? '8px 0 0' }};">
  <tr>
    <td align="center" bgcolor="{{ $secondary ? '#ffffff' : '#e8771f' }}" style="border-radius:999px; background-color:{{ $secondary ? '#ffffff' : '#e8771f' }};{{ $secondary ? ' border:2px solid #0b4a75;' : '' }}">
      <a href="{{ $href }}" target="_blank" style="display:inline-block; padding:{{ $secondary ? '12px 26px' : '15px 30px' }}; font-family:Arial, Helvetica, sans-serif; font-size:16px; font-weight:bold; line-height:1.2; color:{{ $secondary ? '#0b4a75' : '#ffffff' }}; text-decoration:none; border-radius:999px;">{{ $label }}</a>
    </td>
  </tr>
</table>
