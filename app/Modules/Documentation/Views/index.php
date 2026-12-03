<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<main class="container my-5" style="min-height: 700px;">
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary mb-2 rounded-pill px-3 py-2">Knowledge Base</span>
        <h1 class="display-4 fw-bold">Application Documentation</h1>
        <p class="lead text-body-secondary col-lg-8 mx-auto">Explore comprehensive guides, API references, and architectural overviews.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card h-100 border-0 shadow-sm blueprint-card p-4 text-center">
                <div class="card-body">
                    <div class="fs-1 text-primary mb-3"><i class="bi bi-window-sidebar"></i></div>
                    <h2 class="h4 fw-bold mb-3">Web Documentation</h2>
                    <p class="text-body-secondary mb-4">Learn about the web application architecture, user flows, frontend components, and routing.</p>
                    <a href="<?= url_to('documentation.web') ?>" class="btn btn-outline-primary rounded-pill px-4">View Web Docs</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-5">
            <div class="card h-100 border-0 shadow-sm blueprint-card p-4 text-center">
                <div class="card-body">
                    <div class="fs-1 text-success mb-3"><i class="bi bi-cpu"></i></div>
                    <h2 class="h4 fw-bold mb-3">AGI Documentation</h2>
                    <p class="text-body-secondary mb-4">Explore our advanced generative AI services, hybrid memory systems, multimodal pipelines, and local LLM integrations.</p>
                    <a href="<?= url_to('documentation.agi') ?>" class="btn btn-outline-success rounded-pill px-4">View AGI Docs</a>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
