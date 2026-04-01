<!-- Custom Success Toast -->
<div id="successToast" class="custom-toast">
  <div class="toast-accent"></div>
  <div class="toast-icon-wrap">
    <svg class="toast-checkmark" viewBox="0 0 52 52">
      <circle class="toast-checkmark-circle" cx="26" cy="26" r="24" fill="none"/>
      <path class="toast-checkmark-check" fill="none" d="M14 27l7 7 16-16"/>
    </svg>
  </div>
  <div class="toast-body-custom">
    <p class="toast-title">Success!</p>
    <p class="toast-msg">Your action has been completed successfully.</p>
  </div>
  <button class="toast-close" onclick="hideCustomToast()">
    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1l12 12M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
  </button>
  <div class="toast-progress"><div class="toast-progress-bar"></div></div>
</div>
