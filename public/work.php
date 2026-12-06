<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_login();

$title  = 'Work';
$active = 'work';

try {
    $items = projects();
} catch (Throwable $e) {
    render_error($e);
}

$years = array_values(array_unique(array_map(static fn (array $p): int => (int) $p['year'], $items)));
rsort($years);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <p class="eyebrow">Work</p>
                <h1 class="display-5 fw-semibold">Projects, with the reasoning left in</h1>
                <p class="lead text-secondary mt-3">
                    Three recent builds. Each one started with a content problem, not a visual one.
                </p>
            </div>
        </div>

        <div class="filter-bar mt-4" role="group" aria-label="Filter projects by year">
            <button class="btn btn-sm btn-outline-dark filter-btn active" data-year="all" aria-pressed="true">All years</button>
            <?php foreach ($years as $year): ?>
                <button class="btn btn-sm btn-outline-dark filter-btn" data-year="<?= $year ?>" aria-pressed="false"><?= $year ?></button>
            <?php endforeach; ?>
        </div>
        <p class="small text-secondary mt-2" id="filter-count" aria-live="polite">
            Showing all <?= count($items) ?> projects.
        </p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="row g-4" id="work-grid">
            <?php foreach ($items as $project): ?>
                <div class="col-md-6 col-xl-4 work-item" data-year="<?= (int) $project['year'] ?>">
                    <article class="card h-100 work-card reveal">
                        <img src="<?= e(asset($project['image'])) ?>"
                             alt="Abstract cover artwork for the <?= e($project['title']) ?> project"
                             class="card-img-top" width="640" height="400" loading="lazy">
                        <div class="card-body">
                            <p class="work-meta mb-1"><?= e($project['client']) ?> &middot; <?= (int) $project['year'] ?></p>
                            <h2 class="h5 mb-2"><?= e($project['title']) ?></h2>
                            <p class="text-secondary small"><?= e($project['summary']) ?></p>
                            <button class="btn btn-sm btn-link px-0" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#detail-<?= (int) $project['id'] ?>"
                                    aria-expanded="false"
                                    aria-controls="detail-<?= (int) $project['id'] ?>">
                                What changed
                            </button>
                            <div class="collapse" id="detail-<?= (int) $project['id'] ?>">
                                <p class="small text-secondary border-start ps-3 mt-2 mb-0">
                                    Rebuilt around a single task per page, with the enquiry form reduced from
                                    eleven fields to four. Load time on a mid-range phone dropped by roughly half.
                                </p>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="text-secondary mt-4 mb-0" id="work-empty" hidden>No projects match that year.</p>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="h3 mb-2">References available on request</h2>
                <p class="mb-0 text-secondary">Every project above is still live, and every client agreed to be named.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a class="btn btn-primary" href="contact.php">Talk to us</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
