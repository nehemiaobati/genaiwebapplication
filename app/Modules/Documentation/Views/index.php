<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill mb-3 px-3 py-2">Knowledge Base</span>
            <h1 class="display-5 fw-bold mb-2">Application Documentation</h1>
            <p class="lead fs-6 text-body-secondary col-lg-8 mx-auto mb-0">Explore comprehensive guides, API references, and architectural overviews.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-5">
                <article class="card h-100 bg-body-tertiary border shadow-sm p-4 text-center">
                    <div class="card-body vstack gap-3">
                        <div class="fs-1 text-primary"><i class="bi bi-window-sidebar" aria-hidden="true"></i></div>
                        <h2 class="h4 fw-bold mb-0">Web Documentation</h2>
                        <p class="text-body-secondary small mb-0">Learn about the web application architecture, user flows, frontend components, and routing.</p>
                        <div class="mt-auto pt-2">
                            <a href="<?= url_to('documentation.web') ?>" class="btn btn-primary px-4">View Web Docs</a>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-md-6 col-lg-5">
                <article class="card h-100 bg-body-tertiary border shadow-sm p-4 text-center">
                    <div class="card-body vstack gap-3">
                        <div class="fs-1 text-primary"><i class="bi bi-cpu" aria-hidden="true"></i></div>
                        <h2 class="h4 fw-bold mb-0">AGI Documentation</h2>
                        <p class="text-body-secondary small mb-0">Explore our advanced generative AI services, hybrid memory systems, multimodal pipelines, and local LLM integrations.</p>
                        <div class="mt-auto pt-2">
                            <a href="<?= url_to('documentation.agi') ?>" class="btn btn-outline-secondary px-4">View AGI Docs</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
