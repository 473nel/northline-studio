<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_login();

$title  = 'Contact';
$active = 'contact';
$user   = current_user();

$errors = [];
$values = [
    'name'    => (string) $user['name'],
    'email'   => (string) $user['email'],
    'subject' => '',
    'body'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $values = [
        'name'    => post_string('name', 80),
        'email'   => post_string('email', 120),
        'subject' => post_string('subject', 140),
        'body'    => post_string('body', 2000),
    ];

    if ($values['name'] === '') {
        $errors[] = 'Name is required.';
    }
    if (!is_valid_email($values['email'])) {
        $errors[] = 'A valid email address is required.';
    }
    if ($values['subject'] === '') {
        $errors[] = 'Subject is required.';
    }
    if (mb_strlen($values['body']) < 20) {
        $errors[] = 'Message must be at least 20 characters.';
    }

    if ($errors === []) {
        try {
            $stmt = db()->prepare(
                'INSERT INTO messages (user_id, name, email, subject, body) VALUES (:user_id, :name, :email, :subject, :body)'
            );
            $stmt->execute([
                ':user_id' => (int) $user['id'],
                ':name'    => $values['name'],
                ':email'   => $values['email'],
                ':subject' => $values['subject'],
                ':body'    => $values['body'],
            ]);

            flash('success', 'Message sent. It is now in the studio inbox.');
            redirect('contact.php');
        } catch (Throwable $e) {
            render_error($e);
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <p class="eyebrow">Contact</p>
                <h1 class="h2 fw-semibold">Tell us about the site</h1>
                <p class="text-secondary mt-3">
                    Two sentences about who the site is for is enough to start. Messages arrive in the
                    studio inbox and we reply within two working days.
                </p>

                <dl class="contact-list mt-4">
                    <dt>Email</dt>
                    <dd><a href="mailto:hello@northline.studio">hello@northline.studio</a></dd>
                    <dt>Studio</dt>
                    <dd>1488 Queen Street, Halifax NS</dd>
                    <dt>Hours</dt>
                    <dd>Monday to Thursday, 09:00&ndash;17:00</dd>
                </dl>

                <div class="alert alert-light border mt-4 small" role="note">
                    This form writes to the <code>messages</code> table in MySQL. Signed-in staff can read
                    it from the <a href="inbox.php">inbox</a>.
                </div>
            </div>

            <div class="col-lg-7">
                <?php if ($errors !== []): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="card card-body shadow-sm" method="post" action="contact.php" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input class="form-control" id="name" name="name" type="text" maxlength="80" required
                                   value="<?= e($values['name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input class="form-control" id="email" name="email" type="email" maxlength="120" required
                                   value="<?= e($values['email']) ?>">
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label">Subject</label>
                            <input class="form-control" id="subject" name="subject" type="text" maxlength="140" required
                                   value="<?= e($values['subject']) ?>">
                        </div>
                        <div class="col-12">
                            <label for="body" class="form-label">Message</label>
                            <textarea class="form-control" id="body" name="body" rows="6" maxlength="2000" required
                                      data-counter="#body-count"><?= e($values['body']) ?></textarea>
                            <div class="form-text d-flex justify-content-between">
                                <span>At least 20 characters.</span>
                                <span id="body-count">0 / 2000</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mt-4">
                        <button class="btn btn-primary" type="submit">Send message</button>
                        <a class="link-secondary" href="index.php">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
