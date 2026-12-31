<?php
/* ===============================================================
   REUSABLE LEAD FORM COMPONENT (Single Place — Zero Duplicates)
   Preserves 100% of original form fields, hidden tracking inputs,
   honeypot, consent toggle & RSLeadSubmit handler.
   Cookies, attribution & CRM submission stay in formMeta.js + form-integration.js.
=============================================================== */

function renderLeadForm(
    string $formId,
    string $formName,
    string $consentId,
    string $submitLabel = 'Submit Now'
): void {
?>
<form
  id="<?= e($formId) ?>"
  class="rs-lead-form space-y-3.5 mt-4"
  method="POST"
  action="/submit-lead"
  data-endpoint="/submit-lead"
  novalidate
  onsubmit="return window.RSLeadSubmit ? RSLeadSubmit(this, event) : true;"
>
  <!-- Preserved original hidden tracking & backend inputs -->
  <input type="hidden" name="form_name" value="<?= e($formName) ?>" />
  <input type="hidden" name="recaptcha_token" class="recaptcha_token" />
  <input type="hidden" name="country" value="india" />
  <input type="hidden" name="country_code" value="+91" />
  <input type="hidden" name="utm_source" />
  <input type="hidden" name="utm_medium" />
  <input type="hidden" name="utm_campaign" />
  <input type="hidden" name="utm_term" />
  <input type="hidden" name="utm_content" />
  <input type="hidden" name="gclid" />
  <input type="hidden" name="gbraid" />
  <input type="hidden" name="wbraid" />
  <input type="hidden" name="fbclid" />
  <input type="hidden" name="device" />
  <input type="hidden" name="referrer" />
  <input type="hidden" name="Ipaddress" />
  <input type="hidden" name="landing_page" />
  <input type="hidden" name="projectId" value="<?= e(PROJECT_ID) ?>" />
  <input type="hidden" name="city" value="<?= e(CITY_DISPLAY) ?>" />
  <input type="hidden" name="sheet_name" value="<?= e(SHEET_NAME) ?>" />
  <input type="hidden" name="secret" value="<?= e(SECRET_KEY) ?>" />
  <input type="hidden" name="projectName" value="<?= e(PROJECT_NAME) ?>" />

  <!-- Honeypot -->
  <div aria-hidden="true" style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;">
    <label>Do not fill this field</label>
    <input type="text" name="website" tabindex="-1" autocomplete="off" />
  </div>

  <div>
    <label for="<?= e($formId) ?>-fullname" class="sr-only">Full Name</label>
    <input
      id="<?= e($formId) ?>-fullname"
      name="fullname"
      type="text"
      required
      pattern="^[A-Za-z\s]+$"
      autocomplete="name"
      placeholder="Enter Name"
      class="field"
    />
  </div>

  <div>
    <label for="<?= e($formId) ?>-email" class="sr-only">Email Address</label>
    <input
      id="<?= e($formId) ?>-email"
      name="email"
      type="email"
      autocomplete="email"
      placeholder="Enter Email (optional)"
      class="field"
    />
  </div>

  <div>
    <label for="<?= e($formId) ?>-phone" class="sr-only">Mobile number</label>
    <input
      id="<?= e($formId) ?>-phone"
      name="phone"
      type="tel"
      required
      pattern="[6-9][0-9]{9}"
      maxlength="10"
      inputmode="numeric"
      autocomplete="tel-national"
      placeholder="Phone Number"
      class="field"
    />
  </div>

  <div data-form-message class="text-center font-semibold" style="font-size: 13px;"></div>

  <div>
    <div class="consent-row-inline">
      <input type="checkbox" id="<?= e($consentId) ?>" class="consent-check" required checked />
      <label for="<?= e($consentId) ?>" style="cursor: pointer; flex: 1;">
        I agree to be contacted by Call, SMS, Email or WhatsApp.
      </label>
      <button type="button" class="consent-toggle-btn is-collapsed" aria-label="Toggle consent details" onclick="toggleConsentDetails(this)">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
      </button>
    </div>
    <div class="consent-details-box">
      I consent to the processing of the data provided according to the <a href="privacy-policy.php">Privacy Policy</a> | Terms &amp; Conditions, and I authorize the authorised marketing partner of this project and its representatives to Call, SMS, Email or WhatsApp me about its products and offers. I can withdraw my consent at any time.
    </div>
  </div>

  <button type="submit" class="btn w-full btn-primary disabled:opacity-70"><?= e($submitLabel) ?></button>
</form>
<?php
}
