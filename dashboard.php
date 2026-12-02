<?php
require __DIR__ . '/includes/functions.php';

if (empty($_SESSION['user'])) {
    set_flash('error', 'Please log in first.');
    header('Location: index.php');
    exit;
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="card">
    <section class="panel panel-dark">
      <div class="avatar avatar-light"><?php include __DIR__ . '/includes/avatar.php'; ?></div>
      <h2>You are logged in</h2>
    </section>
    <section class="panel panel-light panel-center">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
      <?php endif; ?>
      <h1 class="welcome">Hello, <?= e($_SESSION['user']) ?>!</h1>
      <a href="logout.php" class="btn btn-link">Log out</a>
    </section>
  </main>
</body>
</html>
