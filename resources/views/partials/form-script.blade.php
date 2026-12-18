{{-- Submits contact / enquiry forms with fetch: saves to the database, then opens WhatsApp (if enabled in Settings). --}}
<script>
document.querySelectorAll('form[data-ajax-enquiry]').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = form.querySelector('[type=submit]');
    var alertBox = form.querySelector('.form-alert');
    var openWa = form.dataset.whatsapp === '1';
    // Open the tab now (inside the click) so pop-up blockers allow it; we point it at WhatsApp after saving.
    var waWindow = openWa ? window.open('', '_blank') : null;

    btn.disabled = true;
    alertBox.className = 'form-alert d-none';
    form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });

    fetch(form.action, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: new FormData(form)
    })
    .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
    .then(function (r) {
      btn.disabled = false;
      if (!r.ok) {
        if (waWindow) waWindow.close();
        var errors = r.data.errors || {};
        Object.keys(errors).forEach(function (k) {
          var el = form.querySelector('[name="' + k + '"]');
          if (el) el.classList.add('is-invalid');
        });
        var first = Object.values(errors)[0];
        alertBox.textContent = (first && first[0]) || r.data.message || 'Please check the form and try again.';
        alertBox.className = 'form-alert alert alert-danger small py-2 mt-3 mb-0';
        return;
      }
      if (r.data.whatsapp_url && waWindow) {
        waWindow.location.href = r.data.whatsapp_url;
      } else if (waWindow) {
        waWindow.close();
      }
      alertBox.textContent = r.data.message;
      alertBox.className = 'form-alert alert alert-success small py-2 mt-3 mb-0';
      form.reset();
      form.dispatchEvent(new Event('enquiry:reset'));
    })
    .catch(function () {
      btn.disabled = false;
      if (waWindow) waWindow.close();
      alertBox.textContent = 'Something went wrong. Please call us directly.';
      alertBox.className = 'form-alert alert alert-danger small py-2 mt-3 mb-0';
    });
  });
});
</script>
