<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_login();

$title  = 'Home';
$active = 'home';

try {
    $featured = array_slice(projects(), 0, 3);
} catch (Throwable $e) {
    render_error($e);
}

require __DIR__ . '/../includes/header.php';
?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <p class="eyebrow">Halifax, Nova Scotia</p>
                <h1 class="display-4 fw-semibold">Websites that say the thing plainly.</h1>
                <p class="lead text-secondary mt-3">
                    Northline is a two-person studio. We design and build small, careful websites for
                    clinics, bookshops, archives and the other organisations that hold a place together.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-primary btn-lg" href="work.php">See the work</a>
                    <a class="btn btn-outline-dark btn-lg" href="contact.php">Start a project</a>
                </div>
                <p class="small text-secondary mt-4 mb-0">
                    Currently booking projects for <strong>spring 2027</strong>.
                </p>
            </div>
            <div class="col-lg-5">
                <figure class="hero-figure">
                    <img src="<?= e(asset('img/hero.svg')) ?>" alt="Abstract illustration of a layout grid with three columns and a highlighted card" class="img-fluid" width="520" height="420">
                    <figcaption class="small text-secondary mt-2">Every layout starts as a grid, not a picture.</figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <article class="card h-100 feature-card reveal">
                    <div class="card-body">
                        <p class="feature-index">01</p>
                        <h2 class="h5">Design that explains</h2>
                        <p class="text-secondary mb-0">
                            Structure first. We write the page order before we draw anything, so a visitor
                            knows what the organisation does within one screen.
                        </p>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card h-100 feature-card reveal">
                    <div class="card-body">
                        <p class="feature-index">02</p>
                        <h2 class="h5">Built to be handed over</h2>
                        <p class="text-secondary mb-0">
                            Plain PHP and MySQL, commented, with a short handbook. Your next developer
                            should not need us to change a sentence.
                        </p>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card h-100 feature-card reveal">
                    <div class="card-body">
                        <p class="feature-index">03</p>
                        <h2 class="h5">Accessible by default</h2>
                        <p class="text-secondary mb-0">
                            Keyboard paths, contrast checks and real alt text. Accessibility is part of the
                            build, not a pass at the end.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <p class="eyebrow mb-1">Selected work</p>
                <h2 class="h3 mb-0">Three recent projects</h2>
            </div>
            <a class="link-arrow" href="work.php">All work &rarr;</a>
        </div>

        <div class="row g-4">
            <?php foreach ($featured as $project): ?>
                <div class="col-md-4">
                    <article class="card h-100 work-card reveal">
                        <img src="<?= e(asset($project['image'])) ?>"
                             alt="Abstract cover artwork for the <?= e($project['title']) ?> project"
                             class="card-img-top" width="640" height="400" loading="lazy">
                        <div class="card-body">
                            <p class="work-meta mb-1"><?= e($project['client']) ?> &middot; <?= (int) $project['year'] ?></p>
                            <h3 class="h5 mb-2"><?= e($project['title']) ?></h3>
                            <p class="text-secondary small mb-0"><?= e($project['summary']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="h3 mb-2">Have a site that has stopped explaining itself?</h2>
                    <p class="mb-0 text-secondary">
                        Send us the address and two sentences about who it is for. We reply within two working days.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-primary btn-lg" href="contact.php">Get in touch</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
