<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_login();

$title  = 'Services';
$active = 'services';

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <p class="eyebrow">Services</p>
                <h1 class="display-5 fw-semibold">Four ways we usually help</h1>
                <p class="lead text-secondary mt-3">
                    Most of our work is a rebuild: a site that grew sideways over ten years and now
                    needs to be understood by someone new. We quote in fixed blocks so the scope cannot drift.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <article class="card h-100 service-card reveal">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h2 class="h4">Site design and build</h2>
                            <span class="badge text-bg-light" data-bs-toggle="tooltip"
                                  title="Typical range: four to eight weeks, depending on how much content exists.">Timeline</span>
                        </div>
                        <p class="text-secondary mt-3">
                            Information architecture, page design and a PHP build with a database behind it.
                            You get the source, a walkthrough recording and a short handover document.
                        </p>
                        <ul class="small text-secondary mb-0">
                            <li>Content planning and page structure</li>
                            <li>Responsive layouts with Bootstrap and custom CSS</li>
                            <li>Contact forms, search and small admin screens</li>
                        </ul>
                    </div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="card h-100 service-card reveal">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h2 class="h4">Accessibility review</h2>
                            <span class="badge text-bg-light" data-bs-toggle="tooltip"
                                  title="We test with a keyboard, a screen reader and automated contrast checks.">Method</span>
                        </div>
                        <p class="text-secondary mt-3">
                            A page-by-page review against WCAG 2.2 AA, written as a prioritised list your
                            developer can work through, with the code fix beside each issue.
                        </p>
                        <ul class="small text-secondary mb-0">
                            <li>Keyboard and focus order walkthrough</li>
                            <li>Contrast, labels, alt text and heading structure</li>
                            <li>Re-test after the fixes land</li>
                        </ul>
                    </div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="card h-100 service-card reveal">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h2 class="h4">Rescue and maintenance</h2>
                            <span class="badge text-bg-light" data-bs-toggle="tooltip"
                                  title="We take on a limited number of maintenance retainers each quarter.">Availability</span>
                        </div>
                        <p class="text-secondary mt-3">
                            For sites where the original developer has moved on. We document what exists,
                            fix the highest-risk problems first and keep a changelog from day one.
                        </p>
                        <ul class="small text-secondary mb-0">
                            <li>Inventory of pages, plugins and dependencies</li>
                            <li>Backups and a staging copy before any change</li>
                            <li>Monthly patching with a written summary</li>
                        </ul>
                    </div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="card h-100 service-card reveal">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h2 class="h4">Content and photography</h2>
                            <span class="badge text-bg-light" data-bs-toggle="tooltip"
                                  title="We work with a Halifax photographer and a copy editor we have used for years.">Partners</span>
                        </div>
                        <p class="text-secondary mt-3">
                            The words and pictures carry more of the site than the layout does. We edit both,
                            or brief the people who make them, and we keep the alt text accurate.
                        </p>
                        <ul class="small text-secondary mb-0">
                            <li>Plain-language rewrites of existing pages</li>
                            <li>A small photo set with proper descriptions</li>
                            <li>Image compression before anything ships</li>
                        </ul>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section section--muted">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <h2 class="h3">How a project runs</h2>
                <p class="text-secondary">
                    Four stages, each with something you can look at before the next one starts.
                </p>
                <a class="btn btn-outline-dark mt-2" href="contact.php">Ask about a project</a>
            </div>
            <div class="col-lg-7">
                <ol class="process-list">
                    <li class="reveal"><strong>Week 1 &mdash; Reading.</strong> We read the current site, its analytics and the emails you actually receive.</li>
                    <li class="reveal"><strong>Week 2 &mdash; Structure.</strong> Page list, navigation and the one sentence each page must land.</li>
                    <li class="reveal"><strong>Weeks 3&ndash;5 &mdash; Build.</strong> Design and code together, with a staging link you can open at any time.</li>
                    <li class="reveal"><strong>Week 6 &mdash; Handover.</strong> Content entry, accessibility pass, documentation and a recorded walkthrough.</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
