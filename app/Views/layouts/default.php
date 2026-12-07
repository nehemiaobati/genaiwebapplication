<?php
/**
 * Master layout template.
 *
 * @var string                           $pageTitle
 * @var string                           $metaDescription
 * @var string                           $metaKeywords
 * @var string                           $canonicalUrl
 * @var string                           $robotsTag
 * @var string                           $metaImage
 * @var string                           $pageIdentifier
 * @var array<string, mixed>|string|null $schemaJson
 * @var bool|null                        $minimalChrome
 */
$minimalChrome = ! empty($minimalChrome) || trim($this->renderSection('minimal_chrome')) === '1';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, interactive-widget=resizes-content">
    <meta name="csrf-token" content="<?= esc(csrf_hash(), 'attr') ?>">
    <meta name="csrf-header" content="<?= esc(csrf_header(), 'attr') ?>">
    <meta name="csrf-name" content="<?= esc(csrf_token(), 'attr') ?>">

    <!-- SEO Meta Tags -->
    <title><?= esc($pageTitle ?? '') ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? '') ?>">
    <meta name="keywords" content="<?= esc($metaKeywords ?? '') ?>">

    <!-- Geo-targeting -->
    <meta name="geo.region" content="KE">
    <meta name="geo.placename" content="Nairobi">

    <!-- Canonical & Robots -->
    <link rel="canonical" href="<?= esc($canonicalUrl ?? '') ?>">
    <meta name="robots" content="<?= esc($robotsTag ?? 'index, follow') ?>">
    <link rel="icon" href="<?= base_url('favicon.ico') ?>" type="image/x-icon">

    <!-- Social Media Meta (Open Graph for Facebook/LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= esc($canonicalUrl ?? '') ?>">
    <meta property="og:title" content="<?= esc($pageTitle ?? '') ?>">
    <meta property="og:description" content="<?= esc($metaDescription ?? '') ?>">
    <meta property="og:image" content="<?= esc($metaImage ?? '') ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@afrikenkid">
    <meta name="twitter:title" content="<?= esc($pageTitle ?? '') ?>">
    <meta name="twitter:description" content="<?= esc($metaDescription ?? '') ?>">
    <meta name="twitter:image" content="<?= esc($metaImage ?? '') ?>">
    <meta name="twitter:image:alt" content="<?= esc($pageTitle ?? '') ?>">

    <!-- Structured Data -->
    <?php if (! empty($schemaJson)): ?>
    <script type="application/ld+json">
        <?= is_array($schemaJson) ? json_encode($schemaJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : $schemaJson ?>
    </script>
    <?php endif; ?>

    <!-- Theme Detection (Prevents FOUC deterministically before first paint) -->
    <script>
        (function() {
            const stored = localStorage.getItem('theme');
            const theme = stored || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <!-- Stylesheets -->
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/font/bootstrap-icons.css') ?>">

    <style>
        :root,
        [data-bs-theme="light"] {
            --bs-primary: #0057ff;
            --bs-primary-rgb: 0, 87, 255;
            --bs-primary-bg-subtle: #ebf1ff;
            --bs-primary-border-subtle: #b8d0ff;
            --bs-primary-text-emphasis: #003399;

            --bs-body-bg: #ffffff;
            --bs-body-bg-rgb: 255, 255, 255;
            --bs-body-color: #0a0a0d;
            --bs-body-color-rgb: 10, 10, 13;

            --bs-secondary-bg: #f8f9fa;
            --bs-tertiary-bg: #f1f3f5;
            --bs-secondary-color: rgba(10, 10, 13, 0.62);
            --bs-border-color: rgba(10, 10, 13, 0.1);

            --bs-link-color: #0057ff;
            --bs-link-hover-color: #0041c2;
            --bs-focus-ring-color: rgba(0, 87, 255, 0.28);

            --bs-box-shadow-sm: 0 2px 8px rgba(10, 10, 13, 0.04);
            --bs-box-shadow: 0 8px 24px rgba(10, 10, 13, 0.07);
            --bs-box-shadow-lg: 0 16px 40px rgba(10, 10, 13, 0.12);
        }

        [data-bs-theme="dark"] {
            --bs-primary: #3b82f6;
            --bs-primary-rgb: 59, 130, 246;
            --bs-primary-bg-subtle: rgba(59, 130, 246, 0.14);
            --bs-primary-border-subtle: rgba(59, 130, 246, 0.3);
            --bs-primary-text-emphasis: #93c5fd;

            --bs-body-bg: #0a0a0d;
            --bs-body-bg-rgb: 10, 10, 13;
            --bs-body-color: #f8f9fa;
            --bs-body-color-rgb: 248, 249, 250;

            --bs-secondary-bg: #121217;
            --bs-tertiary-bg: #1a1a22;
            --bs-secondary-color: rgba(248, 249, 250, 0.62);
            --bs-border-color: rgba(248, 249, 250, 0.1);

            --bs-link-color: #60a5fa;
            --bs-link-hover-color: #93c5fd;
            --bs-focus-ring-color: rgba(59, 130, 246, 0.35);

            --bs-box-shadow-sm: none;
            --bs-box-shadow: 0 0 0 1px rgba(248, 249, 250, 0.08);
            --bs-box-shadow-lg: 0 16px 40px rgba(0, 0, 0, 0.55);
        }

        :root,
        [data-bs-theme="light"],
        [data-bs-theme="dark"] {
            --theme-bg-canvas: var(--bs-body-bg);
            --theme-card-bg: var(--bs-card-bg);
            --theme-text-primary: var(--bs-body-color);
            --theme-border-color: var(--bs-border-color);
            --theme-accent: var(--bs-primary);
        }

        :focus-visible {
            outline: 2px solid var(--theme-accent) !important;
            outline-offset: 3px !important;
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>

<body class="bg-body text-body min-vh-100 d-flex flex-column">
    <?php if (! $minimalChrome): ?>
        <?php
        $isLoggedIn = (bool) session()->get('isLoggedIn');
        $navLinks = [
            'loggedIn' => [
                ['id' => 'dashboard', 'url' => url_to('home'), 'title' => 'Dashboard'],
                ['id' => 'ai-studio', 'url' => url_to('gemini.index'), 'title' => 'Gemini AI'],
                ['id' => 'open-router', 'url' => url_to('openrouter.index'), 'title' => 'OpenRouter'],
                ['id' => 'ollama', 'url' => url_to('ollama.index'), 'title' => 'Ollama'],
                ['id' => 'crypto-query', 'url' => url_to('crypto.index'), 'title' => 'Blockchain'],
            ],
            'loggedOut' => [
                ['id' => 'home', 'url' => url_to('landing'), 'title' => 'Home'],
                ['id' => 'ai-studio', 'url' => url_to('gemini.index'), 'title' => 'Gemini AI'],
                ['id' => 'open-router', 'url' => url_to('openrouter.index'), 'title' => 'OpenRouter'],
                ['id' => 'ollama', 'url' => url_to('ollama.index'), 'title' => 'Ollama'],
                ['id' => 'crypto-query', 'url' => url_to('crypto.index'), 'title' => 'Blockchain'],
            ],
        ];
        $linksToShow = $isLoggedIn ? $navLinks['loggedIn'] : $navLinks['loggedOut'];
        $currentIdentifier = $pageIdentifier ?? 'home';
        ?>

        <header class="navbar navbar-expand-lg sticky-top bg-body border-bottom">
            <nav id="mainNavbar" class="container" aria-label="Primary navigation">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= url_to('landing') ?>">
                    <i class="bi bi-box text-primary" aria-hidden="true"></i>
                    <span>AFRIKENKID</span>
                </a>

                <div class="d-flex align-items-center gap-2 ms-auto order-lg-3">
                    <button id="themeToggle" type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center" data-theme-toggle aria-pressed="false" aria-label="Toggle color theme" data-bs-toggle="tooltip" data-bs-title="Toggle color theme">
                        <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                    </button>

                    <?php if ($isLoggedIn): ?>
                        <a href="<?= url_to('payment.index') ?>" class="btn btn-primary btn-sm px-3">Top Up</a>
                        <div class="dropdown d-none d-lg-block">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                                <span><?= esc(session()->get('username')) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg">
                                <?php if (session()->get('is_admin')): ?>
                                    <li><a class="dropdown-item" href="<?= url_to('admin.index') ?>">Admin Panel</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="<?= url_to('account.index') ?>">My Account</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= url_to('logout') ?>">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="btn btn-outline-secondary btn-sm px-3 d-none d-lg-inline-block" href="<?= url_to('login') ?>">Login</a>
                        <a class="btn btn-primary btn-sm px-3" href="<?= url_to('register') ?>">Register</a>
                    <?php endif; ?>

                    <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#primaryOffcanvas" aria-controls="primaryOffcanvas" aria-label="Open menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <div class="offcanvas offcanvas-end" tabindex="-1" id="primaryOffcanvas" aria-labelledby="primaryOffcanvasLabel">
                    <div class="offcanvas-header border-bottom">
                        <h2 class="h5 offcanvas-title fw-bold mb-0" id="primaryOffcanvasLabel">AFRIKENKID</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body d-flex flex-column">
                        <ul class="navbar-nav me-auto gap-lg-1">
                            <?php foreach ($linksToShow as $link): ?>
                                <?php $isActive = ($currentIdentifier === $link['id']); ?>
                                <li class="nav-item">
                                    <a class="nav-link fw-medium <?= $isActive ? 'active text-primary fw-semibold' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?> href="<?= $link['url'] ?>"><?= esc($link['title']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="d-lg-none mt-4 pt-3 border-top vstack gap-2">
                            <?php if ($isLoggedIn): ?>
                                <a class="btn btn-outline-secondary w-100" href="<?= url_to('account.index') ?>">My Account</a>
                                <?php if (session()->get('is_admin')): ?>
                                    <a class="btn btn-outline-secondary w-100" href="<?= url_to('admin.index') ?>">Admin Panel</a>
                                <?php endif; ?>
                                <a class="btn btn-outline-danger w-100" href="<?= url_to('logout') ?>">Logout</a>
                            <?php else: ?>
                                <a class="btn btn-primary w-100" href="<?= url_to('register') ?>">Get Started</a>
                                <a class="btn btn-outline-secondary w-100" href="<?= url_to('login') ?>">Login</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </nav>
        </header>
    <?php endif; ?>

    <main class="flex-grow-1">
        <?php if (! $minimalChrome): ?>
            <div class="container pt-4">
                <?= $this->include('partials/flash_messages') ?>
            </div>
        <?php endif; ?>
        <?= $this->renderSection('content') ?>
    </main>

    <?php if (! $minimalChrome): ?>
        <footer class="bg-body-secondary border-top py-5 mt-auto">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <h2 class="h6 fw-bold text-body mb-2">AFRIKENKID</h2>
                        <p class="small text-body-secondary mb-0">Generative AI Studio platform offering access to generative models, blockchain, and custom software solutions.</p>
                    </div>
                    <div class="col-lg-2 col-6">
                        <h2 class="h6 fw-semibold text-body mb-2">Services</h2>
                        <ul class="list-unstyled small vstack gap-2 mb-0">
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('gemini.index') ?>">Gemini AI</a></li>
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('openrouter.index') ?>">OpenRouter</a></li>
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('ollama.index') ?>">Ollama AI</a></li>
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('crypto.index') ?>">Blockchain</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-6">
                        <h2 class="h6 fw-semibold text-body mb-2">Support</h2>
                        <ul class="list-unstyled small vstack gap-2 mb-0">
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('blog.index') ?>">Blog</a></li>
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('contact.form') ?>">Contact Us</a></li>
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('documentation') ?>">Documentation</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-12">
                        <h2 class="h6 fw-semibold text-body mb-2">Legal</h2>
                        <ul class="list-unstyled small vstack gap-2 mb-0">
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('terms') ?>">Terms of Service</a></li>
                            <li><a class="text-decoration-none text-body-secondary" href="<?= url_to('privacy') ?>">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 border-top pt-4 mt-4 small text-body-secondary">
                    <span>&copy; <?= date('Y') ?> AFRIKENKID. All rights reserved.</span>
                    <?php if (ENVIRONMENT !== 'production') : ?>
                        <span>Page rendered in <strong>{elapsed_time}</strong>s</span>
                    <?php endif; ?>
                </div>
            </div>
        </footer>

        <?php
        $hasConsent = service('request')->getCookie('user_cookie_consent') === 'accepted';
        ?>
        <?php if (! $hasConsent): ?>
            <?= $this->include('partials/cookie_banner') ?>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Global Feedback Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="feedbackToast" class="toast shadow-lg border" role="status" aria-live="polite" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto text-body">AFRIKENKID</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div id="feedbackToastBody" class="toast-body"></div>
        </div>
    </div>

    <!-- Reusable Confirmation Modal -->
    <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-body border shadow-lg">
                <div class="modal-header border-bottom">
                    <h2 class="h5 modal-title fw-bold" id="confirmActionModalLabel">Confirm Action</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmActionModalMessage" class="mb-0 text-body-secondary"></p>
                </div>
                <div class="modal-footer border-top hstack gap-2 justify-content-end">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmActionModalBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>" defer></script>
    <script defer>
        'use strict';

        window.getCSRFToken = () => {
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (!(meta instanceof HTMLMetaElement)) {
                throw new Error('Required meta[name="csrf-token"] element is missing.');
            }
            return meta.content;
        };

        window.updateCSRFToken = (token) => {
            if (typeof token !== 'string' || token === '') {
                throw new Error('CSRF token update requires a non-empty string.');
            }
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta instanceof HTMLMetaElement) {
                meta.content = token;
            }
            const csrfNameMeta = document.querySelector('meta[name="csrf-name"]');
            const csrfName = csrfNameMeta instanceof HTMLMetaElement ? csrfNameMeta.content : 'csrf_token';
            document.querySelectorAll(`input[name="${csrfName}"], input[name="csrf_token"], input[name="csrf_test_name"]`).forEach((input) => {
                if (input instanceof HTMLInputElement) {
                    input.value = token;
                }
            });
        };

        window.showFeedbackToast = (message) => {
            const toastEl = document.getElementById('feedbackToast');
            const toastBody = document.getElementById('feedbackToastBody');
            if (!(toastEl instanceof HTMLElement) || !(toastBody instanceof HTMLElement)) {
                throw new Error('Required #feedbackToast elements are missing.');
            }
            toastBody.textContent = message;
            bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3000 }).show();
        };

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
                new bootstrap.Tooltip(el);
            });

            const updateThemeButtons = (theme) => {
                document.querySelectorAll('[data-theme-toggle], #themeToggle').forEach((btn) => {
                    if (!(btn instanceof HTMLButtonElement)) {
                        return;
                    }
                    btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
                    const icon = document.createElement('i');
                    icon.className = theme === 'dark' ? 'bi bi-brightness-high-fill' : 'bi bi-moon-stars-fill';
                    icon.setAttribute('aria-hidden', 'true');
                    btn.replaceChildren(icon);
                });
            };

            const initialTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            updateThemeButtons(initialTheme);

            document.querySelectorAll('[data-theme-toggle], #themeToggle').forEach((btn) => {
                if (!(btn instanceof HTMLButtonElement)) {
                    return;
                }
                btn.addEventListener('click', () => {
                    const root = document.documentElement;
                    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                    root.setAttribute('data-bs-theme', next);
                    localStorage.setItem('theme', next);
                    updateThemeButtons(next);
                });
            });

            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem('theme')) {
                    const next = e.matches ? 'dark' : 'light';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    updateThemeButtons(next);
                }
            });

            document.addEventListener('click', async (event) => {
                const target = event.target instanceof Element ? event.target.closest('[data-copy-text]') : null;
                if (!(target instanceof HTMLButtonElement)) {
                    return;
                }
                const value = target.getAttribute('data-copy-text');
                if (value === null || value === '') {
                    throw new Error('Missing non-empty data-copy-text attribute.');
                }

                const originalChildren = Array.from(target.childNodes).map((node) => node.cloneNode(true));
                try {
                    await navigator.clipboard.writeText(value);
                    target.classList.remove('btn-outline-secondary');
                    target.classList.add('btn-success');
                    target.textContent = 'Copied';
                    window.showFeedbackToast('Copied to clipboard.');
                } catch (err) {
                    target.classList.remove('btn-outline-secondary');
                    target.classList.add('btn-danger');
                    target.textContent = 'Copy Failed';
                    window.showFeedbackToast('Clipboard permission denied or unavailable.');
                    console.error('Clipboard operation failed:', err);
                } finally {
                    window.setTimeout(() => {
                        target.classList.remove('btn-success', 'btn-danger');
                        target.classList.add('btn-outline-secondary');
                        target.replaceChildren(...originalChildren);
                    }, 1800);
                }
            });

            document.querySelectorAll('[data-loading-btn]').forEach((btn) => {
                if (!(btn instanceof HTMLButtonElement)) {
                    return;
                }
                const form = btn.closest('form');
                const activateSpinner = () => {
                    if (btn.disabled) {
                        return;
                    }
                    const spinner = document.createElement('span');
                    spinner.className = 'spinner-border spinner-border-sm me-2';
                    spinner.setAttribute('role', 'status');
                    spinner.setAttribute('aria-hidden', 'true');
                    btn.dataset.originalLabel = btn.textContent ?? 'Submit';
                    btn.disabled = true;
                    btn.replaceChildren(spinner, document.createTextNode('Processing...'));
                };
                if (form instanceof HTMLFormElement) {
                    form.addEventListener('submit', (e) => {
                        if (!e.defaultPrevented && form.checkValidity()) {
                            activateSpinner();
                        }
                    });
                } else {
                    btn.addEventListener('click', activateSpinner);
                }
            });

            const confirmModalEl = document.getElementById('confirmActionModal');
            const confirmMsgEl = document.getElementById('confirmActionModalMessage');
            const confirmBtnEl = document.getElementById('confirmActionModalBtn');
            let pendingConfirmCallback = null;

            if (confirmModalEl instanceof HTMLElement && confirmMsgEl instanceof HTMLElement && confirmBtnEl instanceof HTMLButtonElement) {
                const confirmModal = new bootstrap.Modal(confirmModalEl);

                confirmBtnEl.addEventListener('click', () => {
                    confirmModal.hide();
                    if (typeof pendingConfirmCallback === 'function') {
                        const cb = pendingConfirmCallback;
                        pendingConfirmCallback = null;
                        cb();
                    }
                });

                document.addEventListener('submit', (event) => {
                    const form = event.target;
                    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-message') || form.dataset.confirmed === 'true') {
                        return;
                    }
                    event.preventDefault();
                    confirmMsgEl.textContent = form.getAttribute('data-confirm-message') || 'Are you sure you want to proceed?';
                    pendingConfirmCallback = () => {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    };
                    confirmModal.show();
                });

                document.addEventListener('click', (event) => {
                    const trigger = event.target instanceof Element ? event.target.closest('[data-confirm-url], [data-confirm-form]') : null;
                    if (!(trigger instanceof HTMLElement)) {
                        return;
                    }
                    event.preventDefault();
                    confirmMsgEl.textContent = trigger.getAttribute('data-confirm-message') || 'Are you sure you want to proceed?';
                    const targetUrl = trigger.getAttribute('data-confirm-url');
                    const targetFormSelector = trigger.getAttribute('data-confirm-form');
                    pendingConfirmCallback = () => {
                        if (targetFormSelector) {
                            const targetForm = document.querySelector(targetFormSelector);
                            if (targetForm instanceof HTMLFormElement) {
                                targetForm.dataset.confirmed = 'true';
                                targetForm.submit();
                            }
                        } else if (targetUrl) {
                            window.location.href = targetUrl;
                        }
                    };
                    confirmModal.show();
                });
            }
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>

</html>
