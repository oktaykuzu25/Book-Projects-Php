<?php

function user_find_by_username(string $username): ?array
{
    $stmt = db()->prepare('SELECT id, name, password_hash FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);

    $user = $stmt->fetch();

    return $user !== false ? $user : null;
}
