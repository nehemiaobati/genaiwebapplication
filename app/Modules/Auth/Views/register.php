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
                        <div class="col-lg-6">
                            <div class="card-body p-4 p-md-5">
                                <h1 class="h3 text-center mb-4 fw-bold">Start Your Growth</h1>

                                <form id="registerForm" action="<?= url_to('register.store') ?>" method="post" class="vstack gap-3" novalidate>
                                    <?= csrf_field() ?>
                                    <div class="form-floating">
                                        <input type="text" class="form-control focus-ring <?= isset($errors['username']) ? 'is-invalid' : '' ?>" id="username" name="username" placeholder="johndoe" value="<?= esc(old('username') ?? '', 'attr') ?>" autocomplete="username" required>
                                        <label for="username">Username</label>
                                        <div class="invalid-feedback"><?= esc($errors['username'] ?? 'Please choose a username.') ?></div>
                                    </div>
                                    <div class="form-floating">
                                        <input type="email" class="form-control focus-ring <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" placeholder="name@example.com" value="<?= esc(old('email') ?? '', 'attr') ?>" autocomplete="email" required>
                                        <label for="email">Email address</label>
                                        <div class="invalid-feedback"><?= esc($errors['email'] ?? 'Please enter a valid email address.') ?></div>
                                    </div>
                                    <div class="form-floating">
                                        <input type="password" class="form-control focus-ring <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="Password" autocomplete="new-password" required>
                                        <label for="password">Password</label>
                                        <div class="invalid-feedback"><?= esc($errors['password'] ?? 'Please enter a password.') ?></div>
                                    </div>
                                    <div class="form-floating">
                                        <input type="password" class="form-control focus-ring <?= isset($errors['confirmpassword']) ? 'is-invalid' : '' ?>" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password" autocomplete="new-password" required>
                                        <label for="confirmpassword">Confirm Password</label>
                                        <div class="invalid-feedback"><?= esc($errors['confirmpassword'] ?? 'Please confirm your password.') ?></div>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="marketing" name="marketing" value="1" <?= old('marketing') ? 'checked' : '' ?>>
                                        <label class="form-check-label small" for="marketing">I want to receive product updates and marketing campaigns</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input <?= isset($errors['terms']) ? 'is-invalid' : '' ?>" id="terms" name="terms" required>
                                        <label class="form-check-label small" for="terms">I agree to the <a href="<?= url_to('terms') ?>" target="_blank" rel="noopener noreferrer">Terms and Conditions</a></label>
                                        <div class="invalid-feedback"><?= esc($errors['terms'] ?? 'You must accept the terms and conditions.') ?></div>
                                    </div>
                                    <div>
                                        <div class="g-recaptcha" data-sitekey="<?= esc(service('recaptchaService')->getSiteKey(), 'attr') ?>"></div>
                                    </div>
                                    <div class="hstack gap-2 justify-content-end mt-2">
                                        <a href="<?= url_to('login') ?>" class="btn btn-outline-secondary">Sign In</a>
                                        <button type="submit" id="registerSubmit" class="btn btn-primary px-4" data-loading-btn>Register</button>
                                    </div>
                                    <p class="mt-3 mb-0 text-center small text-body-secondary">Already have an account? <a href="<?= url_to('login') ?>" class="fw-semibold text-decoration-none">Login here</a></p>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-6 d-none d-lg-flex bg-primary text-white p-5 align-items-center justify-content-center">
                            <div class="text-center vstack gap-3">
                                <i class="bi bi-gift-fill display-3" aria-hidden="true"></i>
                                <h2 class="h3 fw-bold mb-0">Join the Future</h2>
                                <p class="mb-0 opacity-75">Get <strong>Ksh. 30</strong> in bonus credits for your first deposit. Try Premier AI Studio and Blockchain Audit tools today.</p>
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
        const registerForm = document.getElementById('registerForm');
        if (registerForm instanceof HTMLFormElement) {
            registerForm.addEventListener('submit', (e) => {
                if (!registerForm.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                registerForm.classList.add('was-validated');
            });
        }
    });
</script>
<?= $this->endSection() ?>
