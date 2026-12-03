<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<main class="container my-5 py-4" style="min-height: 700px;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm blueprint-card p-4 p-md-5">
                <div class="text-center mb-5">
                    <span class="badge bg-success-subtle text-success mb-2 rounded-pill px-3 py-2">Technical Specification</span>
                    <h1 class="display-5 fw-bold">AGI Documentation & Architecture</h1>
                    <p class="text-body-secondary lead">Comprehensive guide to generative AI models, memory orchestration, vector search, and multimodal pipelines.</p>
                </div>

                <div class="mb-4">
                    <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">1. Overview of AGI Services</h2>
                    <p>The platform integrates advanced Large Language Models, vision engines, and embedding generators via a unified service abstraction layer. This allows seamless failover and multi-provider orchestration across Gemini, OpenRouter, and local Ollama instances.</p>
                </div>

                <div class="mb-4">
                    <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">2. Hybrid Memory System</h2>
                    <p>Our memory architecture combines vector-based semantic retrieval with keyword-based full-text indexing. This ensures that context windows remain precise, highly relevant, and resistant to hallucination during prolonged multi-turn sessions.</p>
                </div>

                <div class="mb-4">
                    <h2 class="h4 fw-bold text-primary border-bottom pb-2 mb-3">3. Multimodal & Audio Processing</h2>
                    <p>Built-in FFMpeg and document processing pipelines convert raw audio, PDF, and image inputs into standardized tensor embeddings or structured JSON payloads suitable for frontier model consumption.</p>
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
