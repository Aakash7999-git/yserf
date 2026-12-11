<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Security.php';

\Yserf\Security::startSession();

if (!empty($_SESSION['user'])) {
    header('Location: admin.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>YSERF Administration - Sign in</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="auth-page">
  <main class="auth-card" aria-labelledby="login-title">
    <div class="auth-brand">
      <div class="brand-mark" aria-hidden="true">YS</div>
      <div>
        <strong>YSERF</strong>
        <span>Administration Portal</span>
      </div>
    </div>
    <h1 id="login-title">Sign in</h1>
    <form id="login-form" class="auth-form" novalidate>
      <div class="form-field">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" autocomplete="email" required>
      </div>
      <div class="form-field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
      </div>
      <div id="login-error" class="alert alert-error" role="alert" hidden></div>
      <button class="button button-primary" type="submit">Sign in</button>
    </form>
  </main>
  <script src="assets/js/sidebar.js"></script>
  <script>
    (async function () {
      const form = document.getElementById('login-form');
      const error = document.getElementById('login-error');
      let csrfToken = '';

      try {
        const response = await fetch('api.php?action=csrf', { headers: { Accept: 'application/json' } });
        const payload = await response.json();
        if (payload.success) csrfToken = payload.csrfToken;
      } catch (_) {
        error.textContent = 'Unable to initialise the secure sign-in session.';
        error.hidden = false;
      }

      form.addEventListener('submit', async function (event) {
        event.preventDefault();
        error.hidden = true;

        const submitButton = form.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.textContent = 'Signing in…';

        try {
          const response = await fetch('api.php?action=login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
              csrfToken,
              email: document.getElementById('email').value.trim(),
              password: document.getElementById('password').value
            })
          });
          const payload = await response.json();
          if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Sign-in failed.');
          }
          window.location.href = 'admin.php';
        } catch (loginError) {
          error.textContent = loginError.message || 'Sign-in failed.';
          error.hidden = false;
        } finally {
          submitButton.disabled = false;
          submitButton.textContent = 'Sign in';
        }
      });
    }());
  </script>
</body>
</html>
