<?php

require_once __DIR__ . '/bootstrap.php';
require_login();

$q          = trim($_GET['q'] ?? '');
$categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : 0;

$sort = $_GET['sort'] ?? 'created_at';
if (!array_key_exists($sort, BOOKS_SORTABLE)) {
    $sort = 'created_at';
}
$dir = strtolower($_GET['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = ITEMS_PER_PAGE;

$totalRows  = book_count_filtered($q, $categoryId);
$totalPages = max(1, (int) ceil($totalRows / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$books         = book_paginate($q, $categoryId, $sort, $dir, $perPage, $offset);
$allCategories = category_all();

view('books/index', [
    'pageTitle'     => 'Kitaplar',
    'books'         => $books,
    'allCategories' => $allCategories,
    'q'             => $q,
    'categoryId'    => $categoryId,
    'sort'          => $sort,
    'dir'           => $dir,
    'page'          => $page,
    'totalPages'    => $totalPages,
    'totalRows'     => $totalRows,
]);
