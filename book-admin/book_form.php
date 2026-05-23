<?php

require_once __DIR__ . '/bootstrap.php';
require_login();

$errors = [];

$bookId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $bookId > 0;

$form = [
    'title'       => '',
    'author'      => '',
    'isbn'        => '',
    'category_id' => '',
    'description' => '',
    'price'       => '0.00',
    'stock'       => '0',
];
$currentCover = null;

$allCategories = category_all();

if ($isEdit && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $row = book_find($bookId);
    if (!$row) {
        set_flash('error', 'Kitap bulunamadı.');
        redirect(url('/books.php'));
    }
    $form = [
        'title'       => $row['title'],
        'author'      => $row['author'],
        'isbn'        => (string) $row['isbn'],
        'category_id' => (string) $row['category_id'],
        'description' => (string) $row['description'],
        'price'       => number_format((float) $row['price'], 2, '.', ''),
        'stock'       => (string) $row['stock'],
    ];
    $currentCover = $row['cover_image'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    if ($isEdit) {
        $bookId = (int) ($_POST['id'] ?? $bookId);
    }

    $form['title']       = trim($_POST['title'] ?? '');
    $form['author']      = trim($_POST['author'] ?? '');
    $form['isbn']        = trim($_POST['isbn'] ?? '');
    $form['category_id'] = trim($_POST['category_id'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['price']       = trim($_POST['price'] ?? '0');
    $form['stock']       = trim($_POST['stock'] ?? '0');

    $currentCover = $_POST['current_cover'] ?? null;

    if ($form['title'] === '') {
        $errors[] = 'Başlık zorunludur.';
    } elseif (mb_strlen($form['title']) > 255) {
        $errors[] = 'Başlık en fazla 255 karakter olabilir.';
    }

    if ($form['author'] === '') {
        $errors[] = 'Yazar zorunludur.';
    } elseif (mb_strlen($form['author']) > 255) {
        $errors[] = 'Yazar adı en fazla 255 karakter olabilir.';
    }

    $catId = (int) $form['category_id'];
    if ($catId <= 0) {
        $errors[] = 'Lütfen bir kategori seçin.';
    } elseif (!category_exists($catId)) {
        $errors[] = 'Seçilen kategori geçerli değil.';
    }

    if ($form['isbn'] !== '' && !is_valid_isbn($form['isbn'])) {
        $errors[] = 'ISBN biçimi geçersiz. (10 veya 13 haneli olmalıdır.)';
    }

    $priceNormalized = str_replace(',', '.', $form['price']);
    if (!is_numeric($priceNormalized) || (float) $priceNormalized < 0) {
        $errors[] = 'Fiyat 0 veya daha büyük geçerli bir sayı olmalıdır.';
    }

    if (!ctype_digit($form['stock'])) {
        $errors[] = 'Stok 0 veya daha büyük bir tam sayı olmalıdır.';
    }

    $uploadError  = null;
    $newCoverName = handle_cover_upload('cover_image', $uploadError);
    if ($uploadError) {
        $errors[] = $uploadError;
    }

    if (empty($errors)) {
        $coverToSave = $currentCover;
        if ($newCoverName) {
            $coverToSave = $newCoverName;
        }
        if (!empty($_POST['remove_cover']) && !$newCoverName) {
            $coverToSave = null;
        }

        $data = [
            'title'       => $form['title'],
            'author'      => $form['author'],
            'isbn'        => $form['isbn'] !== '' ? $form['isbn'] : null,
            'category_id' => $catId,
            'description' => $form['description'] !== '' ? $form['description'] : null,
            'price'       => (float) $priceNormalized,
            'stock'       => (int) $form['stock'],
            'cover_image' => $coverToSave,
        ];

        if ($isEdit) {
            if (($newCoverName || !empty($_POST['remove_cover'])) && $currentCover && $currentCover !== $coverToSave) {
                delete_cover($currentCover);
            }
            book_update($bookId, $data);
            set_flash('success', 'Kitap güncellendi.');
        } else {
            book_create($data);
            set_flash('success', 'Kitap eklendi.');
        }
        redirect(url('/books.php'));
    }
}

$pageTitle = $isEdit ? 'Kitabı Düzenle' : 'Yeni Kitap';
$coverUrl  = $currentCover
    ? url('/uploads/' . rawurlencode($currentCover))
    : url('/assets/placeholder.svg');

view('books/form', [
    'pageTitle'     => $pageTitle,
    'errors'        => $errors,
    'form'          => $form,
    'currentCover'  => $currentCover,
    'isEdit'        => $isEdit,
    'bookId'        => $bookId,
    'allCategories' => $allCategories,
    'coverUrl'      => $coverUrl,
]);
