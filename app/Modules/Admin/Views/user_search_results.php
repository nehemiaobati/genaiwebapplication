<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h1 class="h4 fs-4 fw-bold mb-0">Search Results for: "<?= esc($search_query) ?>"</h1>
            <a href="<?= url_to('admin.index') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Dashboard
            </a>
        </div>

        <h2 class="h5 fw-bold mb-3">Users Found</h2>
        <div class="card bg-body-tertiary border shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="fw-semibold">Username</th>
                            <th scope="col" class="fw-semibold">Email</th>
                            <th scope="col" class="fw-semibold">Verified</th>
                            <th scope="col" class="fw-semibold">Balance</th>
                            <th scope="col" class="fw-semibold text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($user->username) ?></td>
                                    <td class="small text-body-secondary"><?= esc($user->email) ?></td>
                                    <td>
                                        <?php if ($user->is_verified): ?>
                                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill">Verified</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Unverified</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-medium">Ksh. <?= number_format((float) $user->balance, 2) ?></td>
                                    <td class="text-end">
                                        <div class="hstack gap-2 justify-content-end">
                                            <a href="<?= url_to('admin.users.show', $user->id) ?>" class="btn btn-sm btn-outline-secondary">Details</a>
                                            <form action="<?= url_to('admin.users.delete', $user->id) ?>" method="post" class="d-inline" data-confirm-message="Are you sure you want to delete this user? This action cannot be undone.">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-body-secondary py-4">No users found matching your search criteria.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
            <div class="d-flex justify-content-center mt-4">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
