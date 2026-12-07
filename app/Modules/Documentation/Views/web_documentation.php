<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <article class="card bg-body-tertiary border shadow-sm p-4 p-md-5">
                    <div class="text-center mb-5">
                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill mb-3 px-3 py-2">Technical Specification</span>
                        <h1 class="display-5 fw-bold mb-2">Web Application Architecture</h1>
                        <p class="lead fs-6 text-body-secondary mb-0">Comprehensive guide to the Modular MVC-S pattern, routing, security filters, and Bootstrap 5.3+ UI standard.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">1. Modular MVC-S Structure</h2>
                        <p class="text-body-secondary mb-0">The application is organized into self-contained modules located under <code>app/Modules/</code>. Each module encapsulates its own Controllers, Models, Entities, Config, Routes, Views, and Services, ensuring clean separation of concerns and high maintainability.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">2. Routing &amp; Security Filters</h2>
                        <p class="text-body-secondary mb-0">CodeIgniter 4 routing maps clean RESTful endpoints to module controllers. Security is enforced via robust global and route-specific filters including CSRF protection, rate limiting, and role-based access control (RBAC).</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">3. Frontend Bootstrap 5.3+ Standard</h2>
                        <p class="text-body-secondary mb-0">Views adhere strictly to the native Bootstrap 5.3+ design system, utilizing accessible semantic landmarks, dual-theme parity, standardized spacing scales, and XSS-safe DOM updates.</p>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="<?= url_to('documentation') ?>" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-2" aria-hidden="true"></i> Back to Documentation Hub
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
