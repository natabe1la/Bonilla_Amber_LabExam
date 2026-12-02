<?php
require __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$username = '';
$flash = get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {
        $errors['username'] = 'Username is required.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    if (!$errors) {
        $user = find_user_by_username($username);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user['username'];
            set_flash('success', 'Login successful. Welcome back, ' . $user['username'] . '!');
            header('Location: dashboard.php');
            exit;
        }
        $errors['general'] = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="card">
    <section class="panel panel-dark">
      <div class="panel-text">
        <h1>Login and Registration</h1>
        <p>Welcome back! Log in to access your account and continue where you left off or<br>join us today! Create an account and get started with ease</p>
      </div>
    </section>

    <section class="panel panel-light">
      <div class="avatar avatar-dark"><?php include __DIR__ . '/includes/avatar.php'; ?></div>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
      <?php endif; ?>
      <?php if (isset($errors['general'])): ?>
        <div class="alert alert-error" role="alert"><?= e($errors['general']) ?></div>
      <?php endif; ?>

      <form method="post" action="index.php" novalidate data-validate="login">
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username"
                 class="<?= isset($errors['username']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['username'] ?? '') ?></small>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password"
                 class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['password'] ?? '') ?></small>
        </div>

        <button type="submit" class="btn">Log in</button>
      </form>

      <p class="switch">No Account Yet?<br><a href="register.php">Register here</a></p>
    </section>
  </main>
  <script src="assets/js/script.js"></script>
</body>
</html>
