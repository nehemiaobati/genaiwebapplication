<?php
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-credit-card-2-front-fill text-primary fs-1" aria-hidden="true"></i>
                            <h1 class="h3 fw-bold mt-3 mb-2">Securely Top Up Your Account</h1>
                            <p class="small text-body-secondary mb-0">Payments are processed by Paystack. Supports <strong class="text-body">M-Pesa</strong>, <strong class="text-body">Airtel</strong>, and all major cards.</p>
                        </div>

                        <form id="paymentForm" action="<?= url_to('payment.initiate') ?>" method="post" class="vstack gap-3" novalidate>
                            <?= csrf_field() ?>
                            <div class="form-floating">
                                <input type="email" class="form-control focus-ring <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" placeholder="Your Email" value="<?= esc(old('email', $email ?? ''), 'attr') ?>" autocomplete="email" required>
                                <label for="email">Email Address</label>
                                <div class="invalid-feedback"><?= esc($errors['email'] ?? 'Please enter a valid email address.') ?></div>
                            </div>
                            <div class="form-floating">
                                <input type="number" class="form-control focus-ring <?= isset($errors['amount']) ? 'is-invalid' : '' ?>" id="amount" name="amount" placeholder="Amount (in KES)" value="<?= esc(old('amount') ?? '', 'attr') ?>" min="100" required>
                                <label for="amount">Amount to Add (in KES)</label>
                                <div class="invalid-feedback"><?= esc($errors['amount'] ?? 'Minimum top-up amount is KES 100.') ?></div>
                            </div>
                            <div class="hstack gap-2 justify-content-end mt-2">
                                <a href="<?= url_to('account.index') ?>" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" id="paymentSubmitBtn" class="btn btn-primary" data-loading-btn>Proceed to Secure Payment</button>
                            </div>
                            <p class="text-center mt-2 mb-0 small text-body-secondary">
                                <i class="bi bi-lock-fill me-1" aria-hidden="true"></i> Your financial details are never stored on our servers.
                            </p>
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
        const paymentForm = document.getElementById('paymentForm');
        const submitBtn = document.getElementById('paymentSubmitBtn');

        if (paymentForm instanceof HTMLFormElement) {
            paymentForm.addEventListener('submit', (e) => {
                if (!paymentForm.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                paymentForm.classList.add('was-validated');
            });
        }

        window.addEventListener('pageshow', () => {
            if (submitBtn instanceof HTMLButtonElement && submitBtn.disabled) {
                submitBtn.disabled = false;
                submitBtn.textContent = submitBtn.dataset.originalLabel || 'Proceed to Secure Payment';
            }
        });
    });
</script>
<?= $this->endSection() ?>
