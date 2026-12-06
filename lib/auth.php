<?php
declare(strict_types=1);

/** @return array<string, mixed>|null */
function current_user(): ?array
{
    static $user = null;

    if ($user !== null) {
        return $user;
    }

    $id = $_SESSION['user_id'] ?? null;

    if (!is_int($id) && !ctype_digit((string) $id)) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = :id');
    $stmt->execute([':id' => (int) $id]);
    $row = $stmt->fetch();

    if ($row === false) {
        unset($_SESSION['user_id']);

        return null;
    }

    $user = $row;

    return $user;
}

/** The whole site sits behind the login page, as the brief requires. */
function require_login(): void
{
    if (current_user() !== null) {
        return;
    }

    $target = basename($_SERVER['PHP_SELF'] ?? 'index.php');
    $_SESSION['after_login'] = $target;
    flash('info', 'Please sign in to continue.');
    redirect('login.php');
}

/** @return array{0: bool, 1: string} success flag and message */
function attempt_login(string $email, string $password): array
{
    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch();

    // Constant-ish behaviour: always run a hash check so a missing account
    // is not distinguishable by response time.
    $hash = $row['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
    $ok = password_verify($password, $hash);

    if ($row === false || !$ok) {
        return [false, 'Email or password is incorrect.'];
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $row['id'];

    return [true, 'Signed in.'];
}

function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
