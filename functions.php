<?php
// Shared helpers: session, storage, validation.
session_start();

define('USERS_FILE', __DIR__ . '/../data/users.json');

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function clean(string $value): string {
    return trim(strip_tags($value));
}

function load_users(): array {
    if (!file_exists(USERS_FILE)) {
        return [];
    }
    $data = json_decode((string) file_get_contents(USERS_FILE), true);
    return is_array($data) ? $data : [];
}

function save_users(array $users): bool {
    return file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

function find_user_by_username(string $username): ?array {
    foreach (load_users() as $user) {
        if (strcasecmp($user['username'], $username) === 0) {
            return $user;
        }
    }
    return null;
}

function email_exists(string $email): bool {
    foreach (load_users() as $user) {
        if (strcasecmp($user['email'], $email) === 0) {
            return true;
        }
    }
    return false;
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function validate_registration(array $in): array {
    $errors = [];

    if ($in['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address, like name@gmail.com.';
    } elseif (!preg_match('/@gmail\.com$/i', $in['email'])) {
        $errors['email'] = 'Email must end with @gmail.com.';
    } elseif (email_exists($in['email'])) {
        $errors['email'] = 'This email is already registered.';
    }

    if ($in['username'] === '') {
        $errors['username'] = 'Username is required.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $in['username'])) {
        $errors['username'] = 'Use 3 to 20 letters, numbers, or underscores.';
    } elseif (find_user_by_username($in['username'])) {
        $errors['username'] = 'That username is taken. Try another one.';
    }

    if ($in['password'] === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($in['password']) < 8) {
        $errors['password'] = 'Password must be at least 8 characters long.';
    }

    if ($in['confirm'] === '') {
        $errors['confirm'] = 'Please confirm your password.';
    } elseif ($in['password'] !== $in['confirm']) {
        $errors['confirm'] = 'Passwords do not match.';
    }

    return $errors;
}
