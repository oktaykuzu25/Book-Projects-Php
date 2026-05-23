<?php

require_once __DIR__ . '/bootstrap.php';

start_session();

if (is_logged_in()) {
    redirect(url('/index.php'));
}

$errors   = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {
        $errors[] = 'Kullanıcı adı zorunludur.';
    }
    if ($password === '') {
        $errors[] = 'Parola zorunludur.';
    }

    if (empty($errors)) {
        $user = user_find_by_username($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            set_flash('success', 'Hoş geldiniz, ' . $user['name'] . '!');
            redirect(url('/index.php'));
        }

        $errors[] = 'Kullanıcı adı veya parola hatalı.';
    }
}

view('auth/login', [
    'errors'   => $errors,
    'username' => $username,
]);
