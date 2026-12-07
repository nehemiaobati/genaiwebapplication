<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <article class="card bg-body-tertiary border shadow-sm p-4 p-md-5">
                    <div class="text-center mb-5">
                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill mb-3 px-3 py-2">Technical Specification</span>
                        <h1 class="display-5 fw-bold mb-2">AGI Documentation &amp; Architecture</h1>
                        <p class="lead fs-6 text-body-secondary mb-0">Comprehensive guide to generative AI models, memory orchestration, vector search, and multimodal pipelines.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">1. Overview of AGI Services</h2>
                        <p class="text-body-secondary mb-0">The platform integrates advanced Large Language Models, vision engines, and embedding generators via a unified service abstraction layer. This allows seamless failover and multi-provider orchestration across Gemini, OpenRouter, and local Ollama instances.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">2. Hybrid Memory System</h2>
                        <p class="text-body-secondary mb-0">Our memory architecture combines vector-based semantic retrieval with keyword-based full-text indexing. This ensures that context windows remain precise, highly relevant, and resistant to hallucination during prolonged multi-turn sessions.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">3. Multimodal &amp; Audio Processing</h2>
                        <p class="text-body-secondary mb-0">Built-in FFMpeg and document processing pipelines convert raw audio, PDF, and image inputs into standardized tensor embeddings or structured JSON payloads suitable for frontier model consumption.</p>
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
