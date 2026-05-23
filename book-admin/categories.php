<?php

require_once __DIR__ . '/bootstrap.php';
require_login();

$errors   = [];
$editId   = 0;
$formName = '';
$formDesc = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);

        $bookCount = category_book_count($id);

        if ($bookCount > 0) {
            set_flash('error', "Bu kategoriye bağlı $bookCount kitap olduğu için silinemez. Önce kitapların kategorisini değiştirin veya silin.");
        } else {
            try {
                category_delete($id);
                set_flash('success', 'Kategori silindi.');
            } catch (PDOException $e) {
                set_flash('error', 'Kategori silinemedi. İlişkili kayıtlar bulunuyor olabilir.');
            }
        }
        redirect(url('/categories.php'));
    }

    if ($action === 'create' || $action === 'update') {
        $id       = (int) ($_POST['id'] ?? 0);
        $formName = trim($_POST['name'] ?? '');
        $formDesc = trim($_POST['description'] ?? '');

        if ($formName === '') {
            $errors[] = 'Kategori adı boş olamaz.';
        } elseif (mb_strlen($formName) > 150) {
            $errors[] = 'Kategori adı en fazla 150 karakter olabilir.';
        }

        if (empty($errors)) {
            $exceptId = ($action === 'update') ? $id : 0;
            if (category_name_exists($formName, $exceptId)) {
                $errors[] = 'Bu isimde bir kategori zaten var.';
            }
        }

        if (empty($errors)) {
            $desc = $formDesc !== '' ? $formDesc : null;
            if ($action === 'create') {
                category_create($formName, $desc);
                set_flash('success', 'Kategori eklendi.');
            } else {
                category_update($id, $formName, $desc);
                set_flash('success', 'Kategori güncellendi.');
            }
            redirect(url('/categories.php'));
        }

        $editId = ($action === 'update') ? $id : 0;
    }
}

if ($editId === 0 && isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $row = category_find($editId);
    if ($row) {
        $formName = $row['name'];
        $formDesc = (string) $row['description'];
    } else {
        $editId = 0;
    }
}

$categories = category_all_with_book_count();
$isEditing  = $editId > 0;

view('categories/index', [
    'pageTitle'  => 'Kategoriler',
    'errors'     => $errors,
    'categories' => $categories,
    'isEditing'  => $isEditing,
    'editId'     => $editId,
    'formName'   => $formName,
    'formDesc'   => $formDesc,
]);
