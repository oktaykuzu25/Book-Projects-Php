<?php

function category_all(): array
{
    return db()->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
}

function category_count(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
}

function category_all_with_book_count(): array
{
    return db()->query(
        'SELECT c.id, c.name, c.description, c.created_at,
                (SELECT COUNT(*) FROM books b WHERE b.category_id = c.id) AS book_count
         FROM categories c
         ORDER BY c.name ASC'
    )->fetchAll();
}

function category_find(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, name, description FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);

    $row = $stmt->fetch();

    return $row !== false ? $row : null;
}

function category_exists(int $id): bool
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return (int) $stmt->fetchColumn() > 0;
}

function category_name_exists(string $name, int $exceptId = 0): bool
{
    $sql    = 'SELECT COUNT(*) FROM categories WHERE name = :name';
    $params = [':name' => $name];

    if ($exceptId > 0) {
        $sql           .= ' AND id <> :id';
        $params[':id']  = $exceptId;
    }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return (int) $stmt->fetchColumn() > 0;
}

function category_book_count(int $id): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM books WHERE category_id = :id');
    $stmt->execute([':id' => $id]);

    return (int) $stmt->fetchColumn();
}

function category_create(string $name, ?string $description): void
{
    $stmt = db()->prepare('INSERT INTO categories (name, description) VALUES (:name, :desc)');
    $stmt->execute([':name' => $name, ':desc' => $description]);
}

function category_update(int $id, string $name, ?string $description): void
{
    $stmt = db()->prepare('UPDATE categories SET name = :name, description = :desc WHERE id = :id');
    $stmt->execute([':name' => $name, ':desc' => $description, ':id' => $id]);
}

function category_delete(int $id): void
{
    $stmt = db()->prepare('DELETE FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);
}
