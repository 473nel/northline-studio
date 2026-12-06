<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';

logout();
flash('info', 'You have been signed out.');
redirect('login.php');
