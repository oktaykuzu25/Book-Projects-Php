<?php

require_once __DIR__ . '/bootstrap.php';
require_login();

view('dashboard', [
    'pageTitle'       => 'Dashboard',
    'totalBooks'      => book_count(),
    'totalCategories' => category_count(),
    'totalStock'      => book_total_stock(),
    'recentBooks'     => book_recent(5),
]);
