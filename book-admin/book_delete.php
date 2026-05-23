<?php

require_once __DIR__ . '/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(url('/books.php'));
}

require_csrf();

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    $cover   = book_cover_image($id);
    $deleted = book_delete_record($id);

    if ($deleted > 0) {
        if ($cover) {
            delete_cover($cover);
        }
        set_flash('success', 'Kitap silindi.');
    } else {
        set_flash('error', 'Kitap bulunamadı.');
    }
} else {
    set_flash('error', 'Geçersiz istek.');
}

redirect(url('/books.php'));
