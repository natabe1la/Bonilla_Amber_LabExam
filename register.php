<?php
require __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$old = ['email' => '', 'username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [
        'email'    => clean($_POST['email'] ?? ''),
        'username' => clean($_POST['username'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm'  => $_POST['confirm'] ?? '',
    ];
    $old = ['email' => $input['email'], 'username' => $input['username']];
    $errors = validate_registration($input);

    if (!$errors) {
        $users = load_users();
        $users[] = [
            'email'      => strtolower($input['email']),
            'username'   => $input['username'],
            'password'   => password_hash($input['password'], PASSWORD_DEFAULT),
            'created_at' => date('c'),
        ];
        if (save_users($users)) {
            set_flash('success', 'Registration successful! You can now log in.');
            header('Location: index.php');
            exit;
        }
        $errors['general'] = 'Could not save your account. Check that the data folder is writable.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="card card-register">
    <section class="panel panel-dark">
      <div class="avatar avatar-light"><?php include __DIR__ . '/includes/avatar.php'; ?></div>
      <h2>Fill up all the fields to register and create an account</h2>
    </section>

    <section class="panel panel-light">
      <?php if (isset($errors['general'])): ?>
        <div class="alert alert-error" role="alert"><?= e($errors['general']) ?></div>
      <?php endif; ?>

      <form method="post" action="register.php" novalidate data-validate="register">
        <div class="field">
          <label for="email">Email (should end with @gmail.com)</label>
          <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email"
                 class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['email'] ?? '') ?></small>
        </div>

        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" autocomplete="username"
                 class="<?= isset($errors['username']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['username'] ?? '') ?></small>
        </div>

        <div class="field">
          <label for="password">Password (Your password must be at least 8 characters long)</label>
          <input type="password" id="password" name="password" autocomplete="new-password"
                 class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['password'] ?? '') ?></small>
        </div>

        <div class="field">
          <label for="confirm">Confirm Password</label>
          <input type="password" id="confirm" name="confirm" autocomplete="new-password"
                 class="<?= isset($errors['confirm']) ? 'invalid' : '' ?>">
          <small class="error"><?= e($errors['confirm'] ?? '') ?></small>
        </div>

        <button type="submit" class="btn btn-left">Register</button>
      </form>

      <p class="switch switch-left">Already have an account? <a href="index.php">Log in here</a></p>
    </section>
  </main>
  <script src="assets/js/script.js"></script>
</body>
</html>
