<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_login();

$title  = 'About';
$active = 'about';

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <p class="eyebrow">About</p>
                <h1 class="display-5 fw-semibold">Two people, one long table</h1>
                <p class="lead text-secondary mt-3">
                    Northline started in 2019 as a favour for a bookshop on Quinpool Road. It has stayed
                    small on purpose: two people, four projects at a time, no account managers.
                </p>
                <p>
                    We take work where the organisation already knows what it does and needs the website
                    to catch up. That usually means a rebuild rather than a new brand, and it almost always
                    starts with reading the emails the staff actually send.
                </p>
                <p class="mb-0">
                    The studio is deliberately unglamorous about tooling: plain PHP, MySQL and Bootstrap,
                    versioned in Git, deployed to a small server we can explain to you line by line.
                </p>
            </div>
            <div class="col-lg-5">
                <figure class="about-figure">
                    <img src="<?= e(asset('img/studio.svg')) ?>" alt="Illustration of two desks facing each other with monitors and a shared lamp" class="img-fluid" width="480" height="400">
                    <figcaption class="small text-secondary mt-2">The whole studio, drawn to scale.</figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="h3">What we hold to</h2>
                <p class="text-secondary mb-0">
                    Three rules that decide most of the arguments before they happen.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="value-list">
                    <div class="value-item reveal">
                        <h3 class="h6 mb-1">The page has one job</h3>
                        <p class="text-secondary mb-0">If we cannot name the job in a sentence, the page is not ready to design.</p>
                    </div>
                    <div class="value-item reveal">
                        <h3 class="h6 mb-1">No dependency without a reason</h3>
                        <p class="text-secondary mb-0">Every library we add is one more thing that will break in three years without us.</p>
                    </div>
                    <div class="value-item reveal">
                        <h3 class="h6 mb-1">Write it down</h3>
                        <p class="text-secondary mb-0">Decisions, credentials and quirks go in the handover document while we still remember them.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="team-card">
                    <p class="team-initials">JM</p>
                    <h2 class="h5 mb-1">Johnel Murray</h2>
                    <p class="text-secondary small mb-2">Design and front-end</p>
                    <p class="small mb-0">Layout, typography and the accessibility pass. Keeps the component list short.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="team-card">
                    <p class="team-initials">AC</p>
                    <h2 class="h5 mb-1">Ada Chen</h2>
                    <p class="text-secondary small mb-2">Back-end and deployment</p>
                    <p class="small mb-0">PHP, MySQL and the server. Writes the handover documents nobody reads until they need them.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="team-card">
                    <p class="team-initials">+</p>
                    <h2 class="h5 mb-1">Regular partners</h2>
                    <p class="text-secondary small mb-2">Photography and copy</p>
                    <p class="small mb-0">A photographer and an editor we bring in when the content needs more than an edit.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
