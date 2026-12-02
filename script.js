// Client-side validation for instant feedback. PHP still re-validates everything on the server.
(function () {
  var form = document.querySelector('form[data-validate]');
  if (!form) return;
  var type = form.getAttribute('data-validate');

  function setError(input, message) {
    var msg = input.parentElement.querySelector('.error');
    msg.textContent = message;
    input.classList.toggle('invalid', message !== '');
  }

  function check(input) {
    var v = input.value.trim();
    var id = input.id;
    var message = '';

    if (id === 'username') {
      if (!v) message = 'Username is required.';
      else if (type === 'register' && !/^[A-Za-z0-9_]{3,20}$/.test(v)) message = 'Use 3 to 20 letters, numbers, or underscores.';
    } else if (id === 'password') {
      if (!input.value) message = 'Password is required.';
      else if (type === 'register' && input.value.length < 8) message = 'Password must be at least 8 characters long.';
    } else if (id === 'email') {
      if (!v) message = 'Email is required.';
      else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) message = 'Enter a valid email address, like name@gmail.com.';
      else if (!/@gmail\.com$/i.test(v)) message = 'Email must end with @gmail.com.';
    } else if (id === 'confirm') {
      if (!input.value) message = 'Please confirm your password.';
      else if (input.value !== form.querySelector('#password').value) message = 'Passwords do not match.';
    }
    setError(input, message);
    return message === '';
  }

  var inputs = form.querySelectorAll('input');
  inputs.forEach(function (input) {
    input.addEventListener('blur', function () { check(input); });
    input.addEventListener('input', function () { if (input.classList.contains('invalid')) check(input); });
  });

  form.addEventListener('submit', function (e) {
    var ok = true;
    inputs.forEach(function (input) { if (!check(input)) ok = false; });
    if (!ok) e.preventDefault();
  });
})();
