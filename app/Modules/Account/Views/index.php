<?php
/**
 * @var \App\Entities\User $user
 * @var array<int, \App\Modules\Payments\Entities\Payment> $transactions
 * @var \CodeIgniter\Pager\Pager $pager
 * @var array<int, string> $display_references
 * @var string $pageTitle
 * @var string $metaDescription
 * @var string $canonicalUrl
 * @var string $robotsTag
 */
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="mb-4">
            <h1 class="h4 fs-4 fw-bold mb-1">My Account</h1>
            <p class="text-body-secondary small mb-0">Manage your profile details and view your transaction history.</p>
        </div>

        <div class="row g-4">
            <!-- Profile Entity Card (Section 5.3) -->
            <div class="col-lg-4">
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
                            <span class="ms-auto fw-bold text-primary">Ksh. <?= esc(number_format((float) $user->balance, 2)) ?></span>
                        </div>

                        <div class="border-start ps-3 vstack gap-2 small">
                            <div class="text-body">Account Status: Active</div>
                            <div class="text-body-secondary">Currency: Kenyan Shilling (KES)</div>
                        </div>

                        <div class="hstack gap-2 justify-content-end mt-auto pt-2">
                            <a href="<?= url_to('home') ?>" class="btn btn-outline-secondary btn-sm">Dashboard</a>
                            <a href="<?= url_to('payment.index') ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Add Funds
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Transaction History Column -->
            <div class="col-lg-8">
                <article class="card bg-body-tertiary border shadow-sm d-flex flex-column h-100">
                    <div class="card-body p-4 flex-grow-1">
                        <h2 class="h5 fw-bold mb-3">Transaction History</h2>
                        <?php if (!empty($transactions)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="fw-semibold">Date</th>
                                            <th class="fw-semibold">Amount (KES)</th>
                                            <th class="fw-semibold">Status</th>
                                            <th class="fw-semibold">Reference</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($transactions as $index => $transaction): ?>
                                            <tr>
                                                <td class="small text-body-secondary"><?= esc(date('M d, Y H:i', strtotime($transaction->created_at))) ?></td>
                                                <td class="fw-semibold"><?= esc(number_format((float) $transaction->amount, 2)) ?></td>
                                                <td>
                                                    <?php
                                                    $status = strtolower((string) $transaction->status);
                                                    $variant = 'secondary';
                                                    if ($status === 'success') {
                                                        $variant = 'success';
                                                    } elseif ($status === 'pending') {
                                                        $variant = 'warning';
                                                    } elseif ($status === 'failed') {
                                                        $variant = 'danger';
                                                    }
                                                    ?>
                                                    <span class="badge bg-<?= $variant ?>-subtle text-<?= $variant ?>-emphasis border border-<?= $variant ?>-subtle rounded-pill"><?= esc(ucfirst($status)) ?></span>
                                                </td>
                                                <td class="small text-body-secondary"><?= esc($display_references[$transaction->id] ?? $display_references[$index] ?? 'N/A') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-body-secondary py-5">
                                <i class="bi bi-receipt fs-1 d-block mb-2" aria-hidden="true"></i>
                                <p class="small mb-0">No transactions found yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
                        <div class="card-footer bg-transparent border-top d-flex justify-content-center py-3">
                            <?= $pager->links() ?>
                        </div>
                    <?php endif; ?>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
