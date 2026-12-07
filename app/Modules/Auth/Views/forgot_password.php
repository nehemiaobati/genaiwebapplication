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

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-key-fill text-primary fs-1" aria-hidden="true"></i>
                            <h1 class="h3 fw-bold mt-3 mb-2">Forgot Your Password?</h1>
                            <p class="small text-body-secondary mb-0">No problem. Enter your email, and we'll send a secure link to reset it.</p>
                        </div>

                        <form id="forgotPasswordForm" action="<?= url_to('auth.send_reset_link') ?>" method="post" class="vstack gap-3" novalidate>
                            <?= csrf_field() ?>
                            <div class="form-floating">
                                <input type="email" class="form-control focus-ring <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" placeholder="name@example.com" value="<?= esc(old('email') ?? '', 'attr') ?>" autocomplete="email" required>
                                <label for="email">Email Address</label>
                                <div class="invalid-feedback"><?= esc($errors['email'] ?? 'Please enter a valid email address.') ?></div>
                            </div>
                            <div class="hstack gap-2 justify-content-end mt-2">
                                <a href="<?= url_to('login') ?>" class="btn btn-outline-secondary">Sign In</a>
                                <button type="submit" id="forgotPasswordSubmit" class="btn btn-primary" data-loading-btn>Send Reset Link</button>
                            </div>
                        </form>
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
        const form = document.getElementById('forgotPasswordForm');
        if (form instanceof HTMLFormElement) {
            form.addEventListener('submit', (e) => {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            });
        }
    });
</script>
<?= $this->endSection() ?>
