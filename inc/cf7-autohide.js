// Reset visibility before CF7 writes the response, so re-submissions always show
document.addEventListener('wpcf7beforesubmit', function (event) {
  const container = event.target.closest('.wpcf7');
  const output = container?.querySelector('.wpcf7-response-output');
  if (output) {
    output.style.transition = '';
    output.style.opacity    = '';
    output.style.display    = '';
  }
}, false);

document.addEventListener('wpcf7mailsent', function (event) {
  const container = event.target.closest('.wpcf7');
  const output = container?.querySelector('.wpcf7-response-output');

  // Reset all file inputs and their custom labels
  container?.querySelectorAll('input[type="file"]').forEach(function (fileInput) {
    fileInput.value = '';
    // parentElement is the wrapper div; .closest() would match the input itself
    // because CF7 adds the same class to the <input> via class: shortcode option
    // CF7 wraps input in <span class="wpcf7-form-control-wrap">, so go up to the group
    const wrapper = fileInput.closest('.c_form-field__group');
    const label = wrapper?.querySelector('.file-name-display');
    if (label) {
      label.textContent = 'Choose file to upload';
    }
  });

  if (output) {
    // Auto-hide after 5 seconds
    setTimeout(function () {
      output.style.transition = 'opacity 0.5s ease';
      output.style.opacity    = '0';

      setTimeout(function () {
        output.style.display = 'none';
      }, 500);
    }, 5000); // ← change this value to adjust delay (milliseconds)
  }

}, false);






