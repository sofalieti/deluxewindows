      <footer class="footer-wrapper">
        <div class="footer-top-cards-wrapper---pd"></div>
        <div class="footer-card">
          <div class="w-layout-blockcontainer container-default w-container">
            <div class="footer-v1-content-wrapper">
              <div class="inner-container _420px _100-tablet">
                <div class="inner-container _400px---tablet _100-mbp">
                  <div class="text-light">
                    <div class="display-7 mid">Need Help? <br />Call Us Now</div>
                  </div>
                  <div class="mg-top-small">
                    <div class="text-neutral-light"><p class="paragraph-15"><a href="tel:{{ site_phone_tel() }}" class="footer-item-link footer-phone-link w-inline-block"><span>{{ site_phone_display() }}</span></a></p></div>
                  </div>
                </div>
              </div>
              <div
                id="w-node-_080cd6ed-2ec3-ab0f-3fec-cc4bec09a642-ec09a603"
                class="footer-v1---right-content"
              >
                <div>
                  <div class="w-layout-grid footer-main-pages">
                    <ul role="list" class="footer-column-links">
                      <li class="footer-column-item">
                        <a href="/about" class="footer-item-link w-inline-block"
                          ><div>About Us</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="/windows" class="footer-item-link w-inline-block"
                          ><div>Windows</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="/#" class="footer-item-link w-inline-block"
                          ><div>Doors</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="/brands" class="footer-item-link w-inline-block"
                          ><div>Brands</div></a
                        >
                      </li>
                    </ul>
                    <ul role="list" class="footer-column-links">
                      <li class="footer-column-item">
                        <a href="/glossary" class="footer-item-link w-inline-block"
                          ><div>Glossary</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="/contacts" class="footer-item-link w-inline-block"
                          ><div>Contact Us</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="/testimonials" class="footer-item-link w-inline-block"
                          ><div>Testimonials</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="/financing" class="footer-item-link w-inline-block"
                          ><div>Financing</div></a
                        >
                      </li>
                    </ul>
                    <ul
                      id="w-node-_1ce59c11-5720-7953-47f7-4dd54673de6a-ec09a603"
                      role="list"
                      class="footer-column-links"
                    >
                      <li class="footer-column-item">
                        <a href="/faq" class="footer-item-link w-inline-block"
                          ><div>FAQs</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="{{ \App\Support\SmsConsent::previewEnabled() ? '/privacy-policy?ringcentral=true' : '/privacy-policy' }}" class="footer-item-link w-inline-block"
                          ><div>Privacy Policy</div></a
                        >
                      </li>
                      <li class="footer-column-item">
                        <a href="{{ \App\Support\SmsConsent::previewEnabled() ? '/terms?ringcentral=true' : '/terms' }}" class="footer-item-link w-inline-block"
                          ><div>Terms of Use</div></a
                        >
                      </li>
                      @if(\App\Support\SmsConsent::previewEnabled())
                      <li class="footer-column-item">
                        <a href="/terms?ringcentral=true#sms" class="footer-item-link w-inline-block"
                          ><div>SMS Terms and Conditions</div></a
                        >
                      </li>
                      @endif
                    </ul>
                  </div>
                </div>
                <p id="w-node-_49f8c755-3225-d40d-f9ab-cc9f4b368c44-ec09a603" class="paragraph">
                  ©2026 Deluxe Windows, Inc. <br />
                  CA Lic. #695262<br />
                  All rights reserved.<br />
                </p>
              </div>
              <div
                id="w-node-_080cd6ed-2ec3-ab0f-3fec-cc4bec09a6ef-ec09a603"
                class="inner-container _380px _100-tablet"
              >
                <div class="inner-container _450px---mbl">
                  <div class="center-content---tablet">
                    <div class="logo-wrapper v1">
                      <a
                        href="/"
                        aria-current="page"
                        class="logo-link w-inline-block w--current"
                        ><x-img
                          src="/webflow-assets/images/686ad2b4b668ce59a9c25b0e_White.avif"
                          preset="footer_logo"
                          alt="Deluxe Windows"
                      /></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </footer>
      @include('partials.attribution-tracking')
      @include('partials.visit-tracking')
      @include('partials.behavior-tracker')
      @include('partials.service-area-personalization')
      @include('partials.bing-phone-choice-modal')
      @include('partials.lead-form-scripts')
      @include('partials.phone-click-scripts')

