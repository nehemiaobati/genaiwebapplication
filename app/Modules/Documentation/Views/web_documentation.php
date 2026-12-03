<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<main class="container my-5 py-4" style="min-height: 700px;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm blueprint-card p-4 p-md-5">
                <div class="text-center mb-5">
                    <span class="badge bg-primary-subtle text-primary mb-2 rounded-pill px-3 py-2">Technical Specification</span>
                    <h1 class="display-5 fw-bold">Web Application Architecture</h1>
                    <p class="text-body-secondary lead">Comprehensive guide to the Modular MVC-S pattern, routing, security filters, and Bootstrap 5 blueprint styling.</p>
                </div>

                <div class="mb-4">
                    <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">1. Modular MVC-S Structure</h2>
                    <p>The application is organized into self-contained modules located under <code>app/Modules/</code>. Each module encapsulates its own Controllers, Models, Entities, Config, Routes, Views, and Services, ensuring clean separation of concerns and high maintainability.</p>
                </div>

                <div class="mb-4">
                    <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">2. Routing & Security Filters</h2>
                    <p>CodeIgniter 4 routing maps clean RESTful endpoints to module controllers. Security is enforced via robust global and route-specific filters including CSRF protection, rate limiting, and role-based access control (RBAC).</p>
                </div>

                <div class="mb-4">
                    <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">3. Frontend Blueprint Method</h2>
                    <p>Views adhere strictly to the Bootstrap 5 design system, utilizing glassmorphic navigation, accessible semantic landmarks, standardized spacing scales, and zero inline styles or scripts.</p>
                </div>

                <div class="mt-5 text-center">
                    <a href="<?= url_to('documentation.index') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-2"></i> Back to Documentation Hub
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
