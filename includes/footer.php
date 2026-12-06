</main>

<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-5">
                <p class="footer-brand mb-2">Northline Studio</p>
                <p class="text-secondary mb-0">
                    A two-person design studio in Halifax, Nova Scotia. We build sites that load quickly,
                    read clearly and stay maintainable after we hand them over.
                </p>
            </div>
            <div class="col-6 col-md-3">
                <p class="footer-heading">Site</p>
                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="work.php">Work</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <p class="footer-heading">Elsewhere</p>
                <ul class="list-unstyled">
                    <li><a href="https://github.com/473nel" rel="noopener noreferrer" target="_blank">GitHub</a></li>
                    <li><a href="https://www.w3.org/WAI/WCAG22/quickref/" rel="noopener noreferrer" target="_blank">WCAG 2.2 quick reference</a></li>
                    <li><a href="mailto:hello@northline.studio">hello@northline.studio</a></li>
                </ul>
            </div>
        </div>
        <hr>
        <p class="small text-secondary mb-0">
            &copy; <?= date('Y') ?> Northline Studio. Built with PHP, MySQL and Bootstrap for the Web Design final project.
        </p>
    </div>
</footer>

<script src="<?= e(asset('vendor/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
