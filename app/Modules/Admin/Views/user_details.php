<?php
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="hstack gap-3 align-items-center mb-4">
            <a href="<?= url_to('admin.index') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back
            </a>
            <h1 class="h4 fs-4 fw-bold mb-0">User Details</h1>
        </div>

        <div class="row g-4">
            <!-- Entity Card (Section 5.3) -->
            <div class="col-lg-5">
                <article class="card bg-body-tertiary border shadow-sm h-100">
                    <div class="card-body p-4 vstack gap-3">
                        <div class="hstack gap-3 align-items-center">
                            <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                                <i class="bi bi-person-fill" aria-hidden="true"></i>
                            </div>
                            <div class="vstack gap-1 overflow-hidden">
                                <h2 class="h6 fw-semibold mb-0 text-truncate"><?= esc($user->username) ?></h2>
                                <span class="small text-body-secondary text-truncate"><?= esc($user->email) ?></span>
                            </div>
                            <span class="ms-auto fw-bold text-primary">Ksh. <?= number_format((float) $user->balance, 2) ?></span>
                        </div>

                        <div class="border-start ps-3 vstack gap-2 small">
                            <div class="hstack gap-2">
                                <span class="text-body-secondary">Verification:</span>
                                <?php if ($user->is_verified): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill">Verified</span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Unverified</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-body-secondary">User ID: #<?= esc((string) $user->id) ?></div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Update Balance Form -->
            <div class="col-lg-7">
                <article class="card bg-body-tertiary border shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Update Balance</h2>
                        <form id="updateBalanceForm" action="<?= url_to('admin.users.update_balance', $user->id) ?>" method="post" class="vstack gap-3" novalidate>
                            <?= csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" name="amount" id="amount" class="form-control focus-ring <?= isset($errors['amount']) ? 'is-invalid' : '' ?>" placeholder="Amount" required>
                                        <label for="amount">Amount</label>
                                        <div class="invalid-feedback"><?= esc($errors['amount'] ?? 'Please enter a valid amount.') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="action" id="action" class="form-select focus-ring <?= isset($errors['action']) ? 'is-invalid' : '' ?>" required>
                                            <option value="deposit">Deposit</option>
                                            <option value="withdraw">Withdraw</option>
                                        </select>
                                        <label for="action">Action</label>
                                        <div class="invalid-feedback"><?= esc($errors['action'] ?? 'Please select an action.') ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="hstack gap-2 justify-content-end mt-2">
                                <a href="<?= url_to('admin.index') ?>" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" id="updateBalanceSubmit" class="btn btn-primary" data-loading-btn>Update Balance</button>
                            </div>
                        </form>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('updateBalanceForm');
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
