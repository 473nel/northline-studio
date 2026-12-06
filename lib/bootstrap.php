<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

/** @return list<array<string, mixed>> */
function projects(): array
{
    return db()->query('SELECT id, title, client, summary, year, url, image FROM projects ORDER BY year DESC, id ASC')->fetchAll();
}

/** @return array<string, mixed>|null */
function project_by_slug(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, title, client, summary, year, url, image FROM projects WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

/** @return list<array<string, mixed>> */
function messages(): array
{
    return db()->query('SELECT id, name, email, subject, body, is_read, created_at FROM messages ORDER BY created_at DESC, id DESC')->fetchAll();
}

function unread_count(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
}

function render_error(Throwable $error): void
{
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Database error</title>';
    echo '<link rel="stylesheet" href="../assets/css/style.css"></head><body class="p-5">';
    echo '<h1>Database error</h1><p class="alert alert-danger">' . e($error->getMessage()) . '</p>';
    echo '<p><a href="login.php">Back to sign in</a></p></body></html>';
    exit;
}
