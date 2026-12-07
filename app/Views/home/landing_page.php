<?php
/**
 * Public landing page view.
 *
 * @var string                           $pageTitle
 * @var string                           $metaDescription
 * @var string                           $metaKeywords
 * @var string                           $heroTitle
 * @var string                           $heroSubtitle
 * @var string                           $pageIdentifier
 * @var string                           $canonicalUrl
 * @var string                           $robotsTag
 * @var string                           $metaImage
 * @var array<string, mixed>|string|null $schemaJson
 */
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>

<!-- Hero Section (4-Zone Pattern) -->
<section class="py-5 border-bottom">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-12 col-lg-6">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill mb-3">Generative AI Studio</span>
                <h1 class="display-5 fw-bold lh-1 mb-2">Build Faster with Generative AI</h1>
                <p class="lead fs-6 text-body-secondary mb-0">Create videos, images, and reports with Gemini, OpenRouter, and local Ollama models.</p>
                <div class="hstack gap-2 mt-4">
                    <a href="<?= url_to('register') ?>" class="btn btn-primary px-4 py-2" aria-label="Create your free account">Start Creating Free</a>
                    <a href="<?= url_to('openrouter.index') ?>" class="btn btn-outline-secondary px-4 py-2" aria-label="Explore Free Models">Explore Free Models</a>
                </div>
                <div class="row g-3 mt-5 pt-4 border-top">
                    <div class="col-4">
                        <div class="small fw-semibold text-body">100+ Models</div>
                        <div class="small text-body-secondary">Gemini &amp; OpenRouter</div>
                    </div>
                    <div class="col-4 border-start">
                        <div class="small fw-semibold text-body">Private Mode</div>
                        <div class="small text-body-secondary">Local Ollama LLM</div>
                    </div>
                    <div class="col-4 border-start">
                        <div class="small fw-semibold text-body">Pay-As-You-Go</div>
                        <div class="small text-body-secondary">M-Pesa &amp; Airtel</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="card overflow-hidden border shadow-sm bg-body-tertiary">
                    <div class="ratio ratio-16x9 bg-body-secondary d-flex align-items-center justify-content-center">
                        <div class="d-flex flex-column align-items-center justify-content-center text-center p-4">
                            <i class="bi bi-cpu display-3 text-primary mb-2" aria-hidden="true"></i>
                            <span class="small fw-semibold text-body-secondary">Unified Multimodal Workspace</span>
                        </div>
                    </div>
                    <div class="card-img-overlay d-flex flex-column p-0">
                        <div class="mt-auto p-3 p-md-4 bg-dark bg-opacity-75 text-white rounded-bottom">
                            <div class="fw-semibold text-truncate">AFRIKENKID AI &amp; Blockchain Suite</div>
                            <div class="small opacity-75 text-truncate">Text, image, video, and on-chain verification in one workspace.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill mb-3 px-3 py-2">Core Platform</span>
            <h2 class="h2 fw-bold mb-2">Built for Creators &amp; Enterprises</h2>
            <p class="text-body-secondary mb-0">Everything you need to run multimodal AI and blockchain workflows.</p>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-2">
                        <div class="fs-2 text-primary"><i class="bi bi-stars" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold mb-0">Enterprise AI</h3>
                        <p class="text-body-secondary small mb-0">Powered by Gemini. Generate high-fidelity videos, images, and strategic reports.</p>
                        <div class="mt-auto pt-2">
                            <a href="<?= url_to('gemini.index') ?>" class="btn btn-outline-secondary btn-sm">Learn More</a>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-2">
                        <div class="fs-2 text-primary"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold mb-0">Multi-Model Hub</h3>
                        <p class="text-body-secondary small mb-0">Access 100+ frontier and open-source models through OpenRouter. Includes free models.</p>
                        <div class="mt-auto pt-2">
                            <a href="<?= url_to('openrouter.index') ?>" class="btn btn-outline-secondary btn-sm">Explore Models</a>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-2">
                        <div class="fs-2 text-primary"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold mb-0">Private Workspace</h3>
                        <p class="text-body-secondary small mb-0">Local inference via Ollama. Absolute data privacy and low latency.</p>
                        <div class="mt-auto pt-2">
                            <a href="<?= url_to('ollama.index') ?>" class="btn btn-outline-secondary btn-sm">Go Private</a>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-6">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 hstack gap-3 align-items-start">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4 flex-shrink-0">
                            <i class="bi bi-shield-check" aria-hidden="true"></i>
                        </div>
                        <div class="vstack gap-2">
                            <h3 class="h5 fw-bold mb-0">Blockchain Audit</h3>
                            <p class="text-body-secondary small mb-0">Audit on-chain Bitcoin and Litecoin transactions and verify wallet balances in real time.</p>
                            <div>
                                <a href="<?= url_to('crypto.index') ?>" class="text-decoration-none fw-semibold small">Explore Blockchain</a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-6">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 hstack gap-3 align-items-start">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4 flex-shrink-0">
                            <i class="bi bi-wallet2" aria-hidden="true"></i>
                        </div>
                        <div class="vstack gap-2">
                            <h3 class="h5 fw-bold mb-0">Pay-As-You-Go</h3>
                            <p class="text-body-secondary small mb-0">Top up via <strong class="text-body">M-Pesa</strong> or <strong class="text-body">Airtel</strong>. No recurring subscriptions.</p>
                            <div>
                                <a href="<?= url_to('payment.index') ?>" class="text-decoration-none fw-semibold small">View Top Up</a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- Bespoke Development Section -->
<section id="enterprise" class="py-5 bg-body-secondary border-top border-bottom">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-5">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill mb-3 px-3">Enterprise</span>
                <h2 class="h2 fw-bold mb-3">Need a Tailored Solution?</h2>
                <p class="text-body-secondary mb-4">We build bespoke web applications to solve your unique business challenges using PHP and modern web standards.</p>

                <ul class="list-unstyled vstack gap-2 mb-4">
                    <li class="hstack gap-2"><i class="bi bi-check-circle-fill text-primary" aria-hidden="true"></i><span>Custom Web Apps</span></li>
                    <li class="hstack gap-2"><i class="bi bi-check-circle-fill text-primary" aria-hidden="true"></i><span>API Integrations</span></li>
                    <li class="hstack gap-2"><i class="bi bi-check-circle-fill text-primary" aria-hidden="true"></i><span>Performance Tuning</span></li>
                </ul>
                <a href="<?= url_to('contact.form') ?>" class="btn btn-primary px-4 py-2">Book Consultation</a>
            </div>

            <div class="col-12 col-lg-7">
                <div class="row g-4">
                    <div class="col-12 col-md-4">
                        <article class="card h-100 bg-body-tertiary border shadow-sm">
                            <div class="card-body p-4 vstack gap-2">
                                <div class="text-primary fw-bold fs-4" aria-hidden="true">01</div>
                                <h3 class="h5 fw-bold mb-0">Consultation</h3>
                                <p class="text-body-secondary small mb-0">We listen to your vision and requirements in a free discovery meeting.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-md-4">
                        <article class="card h-100 bg-body-tertiary border shadow-sm">
                            <div class="card-body p-4 vstack gap-2">
                                <div class="text-primary fw-bold fs-4" aria-hidden="true">02</div>
                                <h3 class="h5 fw-bold mb-0">Planning</h3>
                                <p class="text-body-secondary small mb-0">You get a detailed roadmap, timeline, and transparent pricing.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-md-4">
                        <article class="card h-100 bg-body-tertiary border shadow-sm">
                            <div class="card-body p-4 vstack gap-2">
                                <div class="text-primary fw-bold fs-4" aria-hidden="true">03</div>
                                <h3 class="h5 fw-bold mb-0">Build &amp; Launch</h3>
                                <p class="text-body-secondary small mb-0">We develop with clean code and deploy to your secure server.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section id="cta" class="py-5 text-center">
    <div class="container">
        <div class="card bg-primary text-white border shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="h2 fw-bold mb-2">Ready to Start?</h2>
                        <p class="mb-4 opacity-75">Join thousands of users building efficiently with AFRIKENKID.</p>
                        <a href="<?= url_to('register') ?>" class="btn btn-light px-4 py-2 fw-semibold" aria-label="Create your free Afrikenkid account">Create Free Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
