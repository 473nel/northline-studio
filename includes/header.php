<?php
/** Shared page head and navigation. Expects $title and $active before inclusion. */
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> &middot; Northline Studio</title>
    <meta name="description" content="Northline Studio designs clear, accessible websites for small organisations in Atlantic Canada.">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="<?= e(asset('img/logo.svg')) ?>" alt="Northline Studio logo" width="32" height="32">
            <span>Northline Studio</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="<?= e(nav_class($active, 'home')) ?>" href="index.php">Home</a></li>
                <li class="nav-item"><a class="<?= e(nav_class($active, 'services')) ?>" href="services.php">Services</a></li>
                <li class="nav-item"><a class="<?= e(nav_class($active, 'work')) ?>" href="work.php">Work</a></li>
                <li class="nav-item"><a class="<?= e(nav_class($active, 'about')) ?>" href="about.php">About</a></li>
                <li class="nav-item"><a class="<?= e(nav_class($active, 'contact')) ?>" href="contact.php">Contact</a></li>
                <li class="nav-item">
                    <a class="<?= e(nav_class($active, 'inbox')) ?>" href="inbox.php">
                        Inbox<?php if (($count = unread_count()) > 0): ?><span class="badge rounded-pill bg-warning text-dark ms-1"><?= $count ?></span><?php endif; ?>
                    </a>
                </li>
                <li class="nav-item dropdown ms-lg-3">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= e($user['name'] ?? 'Account') ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted"><?= e($user['email'] ?? '') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main id="main">
    <div class="container pt-4">
        <?php foreach (take_flashes() as $flash): ?>
            <div class="alert alert-<?= e($flash['type'] === 'error' ? 'danger' : $flash['type']) ?> alert-dismissible fade show" role="status">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach; ?>
    </div>
