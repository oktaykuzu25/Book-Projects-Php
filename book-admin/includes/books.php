<?php

const BOOKS_SORTABLE = [
    'title'      => 'b.title',
    'author'     => 'b.author',
    'price'      => 'b.price',
    'stock'      => 'b.stock',
    'created_at' => 'b.created_at',
];

function book_count(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM books')->fetchColumn();
}

function book_total_stock(): int
{
    return (int) db()->query('SELECT COALESCE(SUM(stock), 0) FROM books')->fetchColumn();
}

function book_recent(int $limit = 5): array
{
    $stmt = db()->prepare(
        'SELECT b.id, b.title, b.author, b.created_at, c.name AS category_name
         FROM books b
         LEFT JOIN categories c ON c.id = b.category_id
         ORDER BY b.created_at DESC, b.id DESC
         LIMIT :limit'
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function book_count_filtered(string $q, int $categoryId): int
{
    [$whereSql, $params] = book_filter_clause($q, $categoryId);

    $stmt = db()->prepare("SELECT COUNT(*) FROM books b $whereSql");
    $stmt->execute($params);

    return (int) $stmt->fetchColumn();
}

function book_paginate(string $q, int $categoryId, string $sort, string $dir, int $perPage, int $offset): array
{
    [$whereSql, $params] = book_filter_clause($q, $categoryId);

    $column    = BOOKS_SORTABLE[$sort] ?? BOOKS_SORTABLE['created_at'];
    $direction = strtolower($dir) === 'asc' ? 'ASC' : 'DESC';

    $sql = "SELECT b.id, b.title, b.author, b.isbn, b.price, b.stock, b.cover_image, b.created_at,
                   c.name AS category_name
            FROM books b
            LEFT JOIN categories c ON c.id = b.category_id
            $whereSql
            ORDER BY $column $direction
            LIMIT :limit OFFSET :offset";

    $stmt = db()->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function book_find(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);

    $row = $stmt->fetch();

    return $row !== false ? $row : null;
}

function book_cover_image(int $id): ?string
{
    $stmt = db()->prepare('SELECT cover_image FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);

    $cover = $stmt->fetchColumn();

    return ($cover !== false && $cover !== null) ? (string) $cover : null;
}

function book_create(array $data): void
{
    $stmt = db()->prepare(
        'INSERT INTO books (title, author, isbn, category_id, description, price, stock, cover_image)
         VALUES (:title, :author, :isbn, :cat, :desc, :price, :stock, :cover)'
    );
    $stmt->execute(book_bind_params($data));
}

function book_update(int $id, array $data): void
{
    $stmt = db()->prepare(
        'UPDATE books
         SET title = :title, author = :author, isbn = :isbn, category_id = :cat,
             description = :desc, price = :price, stock = :stock, cover_image = :cover
         WHERE id = :id'
    );
    $stmt->execute(book_bind_params($data) + [':id' => $id]);
}

function book_delete_record(int $id): int
{
    $stmt = db()->prepare('DELETE FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->rowCount();
}

function book_bind_params(array $data): array
{
    return [
        ':title'  => $data['title'],
        ':author' => $data['author'],
        ':isbn'   => $data['isbn'],
        ':cat'    => $data['category_id'],
        ':desc'   => $data['description'],
        ':price'  => $data['price'],
        ':stock'  => $data['stock'],
        ':cover'  => $data['cover_image'],
    ];
}

function book_filter_clause(string $q, int $categoryId): array
{
    $where  = [];
    $params = [];

    if ($q !== '') {
        $where[]             = '(b.title LIKE :q_title OR b.author LIKE :q_author)';
        $like                = '%' . $q . '%';
        $params[':q_title']  = $like;
        $params[':q_author'] = $like;
    }
    if ($categoryId > 0) {
        $where[]        = 'b.category_id = :cat';
        $params[':cat'] = $categoryId;
    }

    $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

    return [$whereSql, $params];
}
