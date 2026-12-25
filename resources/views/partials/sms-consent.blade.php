@if(\App\Support\SmsConsent::previewEnabled())
<div class="dw-sms-consent" data-clarity-mask="true">
  <input type="hidden" name="sms_consent_presented" value="1" />
  <label class="dw-sms-consent__label">
    <input type="checkbox" name="sms_consent" value="1" autocomplete="off" />
    <span>{{ \App\Support\SmsConsent::DISCLOSURE }}</span>
  </label>
  <div class="dw-sms-consent__links">
    <a href="/privacy-policy?ringcentral=true" target="_blank" rel="noopener">Privacy Policy</a>
    <a href="/terms?ringcentral=true#sms" target="_blank" rel="noopener">SMS Terms and Conditions</a>
  </div>
</div>
@endif
