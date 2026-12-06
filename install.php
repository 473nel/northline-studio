<?php
declare(strict_types=1);

/**
 * Creates the database, tables, a demo account and three portfolio records.
 * Safe to re-run: it only seeds tables that are empty.
 *
 * Browser: http://localhost/web-design-final/install.php
 * CLI:     php install.php
 */

require __DIR__ . '/lib/helpers.php';

$config = require __DIR__ . '/config.php';
$c = $config['db'];
$log = [];
$failed = false;

try {
    $root = new PDO(
        sprintf('mysql:host=%s;port=%d;charset=%s', $c['host'], $c['port'], $c['charset']),
        $c['user'],
        $c['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $root->exec(
        'CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', $c['name'])
        . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    $root->exec('USE `' . str_replace('`', '', $c['name']) . '`');

    $sql = file_get_contents(__DIR__ . '/db/schema.sql');
    if ($sql === false) {
        throw new RuntimeException('db/schema.sql is missing.');
    }

    // Strip whole-line comments before splitting, otherwise the leading comment
    // block would swallow the first statement.
    $sql = preg_replace('/^[ \t]*--.*$/m', '', $sql) ?? $sql;

    foreach (preg_split('/;\s*\n/', $sql) as $statement) {
        $statement = trim($statement);
        if ($statement === '') {
            continue;
        }
        $root->exec($statement);
    }
    $log[] = 'Database "' . $c['name'] . '" and all three tables are ready.';

    $users = (int) $root->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($users === 0) {
        $stmt = $root->prepare(
            'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            'Demo Editor',
            'demo@northline.studio',
            password_hash('Demo1234!', PASSWORD_DEFAULT),
            'admin',
        ]);
        $log[] = 'Demo account created: demo@northline.studio / Demo1234!';
    } else {
        $log[] = 'Users table already has ' . $users . ' account(s); nothing seeded.';
    }

    $projects = (int) $root->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    if ($projects === 0) {
        $rows = [
            ['Harbour Health', 'Harbour Health Clinic', 'Appointment booking and a plain-language service directory for a community clinic.', 2026, 'img/work-harbour.svg'],
            ['Tidewater Books', 'Tidewater Books', 'A small bookshop catalogue with reading lists and an events calendar.', 2025, 'img/work-tidewater.svg'],
            ['North End Archive', 'North End Historical Society', 'A searchable archive of photographs and oral histories, built to stay usable on old devices.', 2025, 'img/work-archive.svg'],
        ];
        $stmt = $root->prepare(
            'INSERT INTO projects (title, client, summary, year, image) VALUES (?, ?, ?, ?, ?)'
        );
        foreach ($rows as $row) {
            $stmt->execute($row);
        }
        $log[] = 'Seeded ' . count($rows) . ' portfolio projects.';
    } else {
        $log[] = 'Projects table already has ' . $projects . ' record(s); nothing seeded.';
    }
} catch (Throwable $e) {
    $failed = true;
    $log[] = 'Install failed: ' . $e->getMessage();
}

if (PHP_SAPI === 'cli') {
    foreach ($log as $line) {
        fwrite($failed ? STDERR : STDOUT, $line . PHP_EOL);
    }
    exit($failed ? 1 : 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Install &middot; Northline Studio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="p-5">
<main class="container" style="max-width:720px">
    <h1>Installer</h1>
    <?php foreach ($log as $line): ?>
        <p class="alert <?= $failed ? 'alert-danger' : 'alert-success' ?>"><?= e($line) ?></p>
    <?php endforeach; ?>
    <?php if (!$failed): ?>
        <p><a class="btn btn-primary" href="public/login.php">Open the site</a></p>
    <?php endif; ?>
</main>
</body>
</html>
