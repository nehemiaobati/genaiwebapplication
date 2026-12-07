<?php
/**
 * @var string $pageTitle
 * @var string $metaDescription
 * @var string $canonicalUrl
 * @var string $robotsTag
 * @var string $token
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
                            <i class="bi bi-shield-lock-fill text-primary fs-1" aria-hidden="true"></i>
                            <h1 class="h3 fw-bold mt-3 mb-2">Set a New Password</h1>
                            <p class="small text-body-secondary mb-0">Please enter and confirm your new password below.</p>
                        </div>

                        <form id="resetPasswordForm" action="<?= url_to('auth.update_password') ?>" method="post" class="vstack gap-3" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" id="reset_token" name="token" value="<?= esc($token, 'attr') ?>">

                            <div class="form-floating">
                                <input type="password" class="form-control focus-ring <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="New Password" autocomplete="new-password" required>
                                <label for="password">New Password</label>
                                <div class="invalid-feedback"><?= esc($errors['password'] ?? 'Please enter a new password.') ?></div>
                            </div>
                            <div class="form-floating">
                                <input type="password" class="form-control focus-ring <?= isset($errors['confirmpassword']) ? 'is-invalid' : '' ?>" id="confirmpassword" name="confirmpassword" placeholder="Confirm New Password" autocomplete="new-password" required>
                                <label for="confirmpassword">Confirm New Password</label>
                                <div class="invalid-feedback"><?= esc($errors['confirmpassword'] ?? 'Please confirm your new password.') ?></div>
                            </div>
                            <div class="hstack gap-2 justify-content-end mt-2">
                                <a href="<?= url_to('login') ?>" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" id="resetPasswordSubmit" class="btn btn-primary" data-loading-btn>Reset Password</button>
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
        const form = document.getElementById('resetPasswordForm');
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
