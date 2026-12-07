<?php
/**
 * Authenticated user dashboard view.
 *
 * @var string                           $pageTitle
 * @var string                           $metaDescription
 * @var string                           $metaKeywords
 * @var string                           $pageIdentifier
 * @var string                           $username
 * @var string                           $email
 * @var string|null                      $member_since
 * @var string                           $balance
 * @var string                           $canonicalUrl
 * @var string                           $robotsTag
 * @var string                           $metaImage
 * @var array<string, mixed>|string|null $schemaJson
 */
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <?php if (isset($balance) && (float) $balance < 50): ?>
            <div class="alert alert-warning d-flex align-items-start gap-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0" aria-hidden="true"></i>
                <div>
                    <h2 class="h6 alert-heading fw-bold mb-1">Your Balance is Low</h2>
                    <p class="small mb-0">Don't let your creative flow be interrupted. Top up your account to continue using our services.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="mb-4">
            <h1 class="h4 fs-4 fw-bold mb-1">Welcome back, <span class="text-primary"><?= esc($username) ?></span>!</h1>
            <p class="text-body-secondary small mb-0">Your digital toolkit is ready. What will you create today?</p>
        </div>

        <div class="row g-4">
            <!-- AI Studio (Gemini) -->
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-3">
                        <div class="hstack gap-3 align-items-center">
                            <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                                <i class="bi bi-stars" aria-hidden="true"></i>
                            </div>
                            <div class="vstack gap-1 overflow-hidden">
                                <h2 class="h5 fw-bold mb-0 text-truncate">Gemini AI Studio</h2>
                                <span class="small text-body-secondary">Multimodal Studio</span>
                            </div>
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle ms-auto">Enterprise</span>
                        </div>
                        <p class="text-body-secondary small mb-0">Your creative co-pilot for writing, <strong>image generation</strong>, <strong>video generation</strong>, and multimodal document analysis.</p>

                        <div class="p-3 bg-body rounded-3 border hstack gap-2 align-items-start">
                            <div class="flex-grow-1 overflow-hidden">
                                <span class="d-block text-body-secondary small fw-medium mb-1">Try this prompt:</span>
                                <p class="mb-0 small fst-italic text-truncate" id="promptText">"Write a short marketing email for a new coffee shop in Nairobi."</p>
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-shrink-0" data-copy-text="Write a short marketing email for a new coffee shop in Nairobi." aria-label="Copy sample prompt" data-bs-toggle="tooltip" data-bs-title="Copy prompt">
                                <i class="bi bi-clipboard" aria-hidden="true"></i>
                            </button>
                        </div>

                        <div class="hstack gap-2 justify-content-end mt-auto pt-2">
                            <a href="<?= url_to('gemini.index') ?>" class="btn btn-primary btn-sm px-3">Launch Studio</a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Multi-Model Hub (OpenRouter) -->
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-3">
                        <div class="hstack gap-3 align-items-center">
                            <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                                <i class="bi bi-diagram-3-fill" aria-hidden="true"></i>
                            </div>
                            <div class="vstack gap-1 overflow-hidden">
                                <h2 class="h5 fw-bold mb-0 text-truncate">OpenRouter Hub</h2>
                                <span class="small text-body-secondary">Model Aggregator</span>
                            </div>
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle ms-auto">100+ Models</span>
                        </div>
                        <p class="text-body-secondary small mb-0">Access over 100 frontier and open-source models through OpenRouter. Includes free models.</p>
                        <div class="hstack gap-2 justify-content-end mt-auto pt-2">
                            <a href="<?= url_to('openrouter.index') ?>" class="btn btn-primary btn-sm px-3">Explore Models</a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Private Workspace (Ollama) -->
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-3">
                        <div class="hstack gap-3 align-items-center">
                            <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                                <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
                            </div>
                            <div class="vstack gap-1 overflow-hidden">
                                <h2 class="h5 fw-bold mb-0 text-truncate">Ollama Private LLM</h2>
                                <span class="small text-body-secondary">Local Inference</span>
                            </div>
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle ms-auto">Private</span>
                        </div>
                        <p class="text-body-secondary small mb-0">Local inference with absolute data privacy and low latency.</p>
                        <div class="hstack gap-2 justify-content-end mt-auto pt-2">
                            <a href="<?= url_to('ollama.index') ?>" class="btn btn-primary btn-sm px-3">Launch Ollama</a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Blockchain Explorer -->
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-3">
                        <div class="hstack gap-3 align-items-center">
                            <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                                <i class="bi bi-shield-check" aria-hidden="true"></i>
                            </div>
                            <div class="vstack gap-1 overflow-hidden">
                                <h2 class="h5 fw-bold mb-0 text-truncate">Blockchain Explorer</h2>
                                <span class="small text-body-secondary">BTC &amp; LTC Audit</span>
                            </div>
                        </div>
                        <p class="text-body-secondary small mb-0">Get instant, real-time balance and transaction verification for public Bitcoin and Litecoin addresses.</p>
                        <div class="hstack gap-2 justify-content-end mt-auto pt-2">
                            <a href="<?= url_to('crypto.index') ?>" class="btn btn-outline-secondary btn-sm px-3">Run Query</a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Quick Actions & Balance -->
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card h-100 bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 vstack gap-3">
                        <div class="hstack gap-3 align-items-center">
                            <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                                <i class="bi bi-wallet2" aria-hidden="true"></i>
                            </div>
                            <div class="vstack gap-1 overflow-hidden">
                                <h2 class="h5 fw-bold mb-0 text-truncate">Account &amp; Balance</h2>
                                <span class="small text-body-secondary">Available Credits</span>
                            </div>
                            <span class="ms-auto fw-bold text-primary">Ksh. <?= esc(number_format((float) ($balance ?? 0), 2)) ?></span>
                        </div>
                        <p class="text-body-secondary small mb-0">Manage your credit balance and inspect your full Paystack payment history.</p>
                        <div class="hstack gap-2 justify-content-end mt-auto pt-2">
                            <a href="<?= url_to('account.index') ?>" class="btn btn-outline-secondary btn-sm">History</a>
                            <a href="<?= url_to('payment.index') ?>" class="btn btn-primary btn-sm">Top Up</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
