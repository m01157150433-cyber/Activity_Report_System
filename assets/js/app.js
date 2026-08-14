/* Shared UI helpers */
(function () {
  document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.querySelector(btn.getAttribute('data-password-toggle'));
      if (!input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.innerHTML = show
        ? '<i class="bi bi-eye-slash"></i>'
        : '<i class="bi bi-eye"></i>';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  });

  document.querySelectorAll('.photo-tile input[type="file"]').forEach(function (input) {
    input.addEventListener('change', function () {
      var tile = input.closest('.photo-tile');
      var preview = tile ? tile.querySelector('.photo-preview') : null;
      if (!preview || !input.files || !input.files[0]) return;
      var reader = new FileReader();
      reader.onload = function (e) {
        preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
        tile.classList.add('has-file');
      };
      reader.readAsDataURL(input.files[0]);
    });
  });
})();
