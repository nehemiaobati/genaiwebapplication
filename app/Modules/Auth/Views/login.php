<?php
/**
 * @var string $pageTitle
 * @var string $metaDescription
 * @var string $canonicalUrl
 * @var string $robotsTag
 */
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('styles') ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card bg-body-tertiary border shadow-sm overflow-hidden">
                    <div class="row g-0">
                        <div class="col-lg-6 d-none d-lg-flex bg-primary text-white p-5 align-items-center justify-content-center">
                            <div class="text-center vstack gap-3">
                                <i class="bi bi-box-arrow-in-right display-3" aria-hidden="true"></i>
                                <h2 class="h3 fw-bold mb-0">Let's Get Back to It!</h2>
                                <p class="mb-0 opacity-75">Access Premier AI Studio. Generate text, images, videos and audit data with blockchain certainty.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card-body p-4 p-md-5">
                                <h1 class="h3 text-center mb-4 fw-bold">Sign In</h1>

                                <form id="loginForm" action="<?= url_to('login.authenticate') ?>" method="post" class="vstack gap-3" novalidate>
                                    <?= csrf_field() ?>
                                    <div class="form-floating">
                                        <input type="email" class="form-control focus-ring <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" placeholder="name@example.com" value="<?= esc(old('email') ?? '', 'attr') ?>" autocomplete="email" required>
                                        <label for="email">Email address</label>
                                        <div class="invalid-feedback"><?= esc($errors['email'] ?? 'Please enter your email address.') ?></div>
                                    </div>
                                    <div class="form-floating">
                                        <input type="password" class="form-control focus-ring <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="Password" autocomplete="current-password" required>
                                        <label for="password">Password</label>
                                        <div class="invalid-feedback"><?= esc($errors['password'] ?? 'Please enter your password.') ?></div>
                                    </div>
                                    <div>
                                        <div class="g-recaptcha" data-sitekey="<?= esc(service('recaptchaService')->getSiteKey(), 'attr') ?>"></div>
                                    </div>
                                    <div class="hstack gap-2 justify-content-end mt-2">
                                        <a href="<?= url_to('auth.forgot_password') ?>" class="btn btn-link text-decoration-none text-body me-auto px-0">Forgot Password?</a>
                                        <button type="submit" id="loginSubmit" class="btn btn-primary px-4" data-loading-btn>Login</button>
                                    </div>
                                    <p class="mt-3 mb-0 text-center small text-body-secondary">Don't have an account? <a href="<?= url_to('register') ?>" class="fw-semibold text-decoration-none">Register here</a></p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        const loginForm = document.getElementById('loginForm');
        if (loginForm instanceof HTMLFormElement) {
            loginForm.addEventListener('submit', (e) => {
                if (!loginForm.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                loginForm.classList.add('was-validated');
            });
        }
    });
</script>
<?= $this->endSection() ?>
