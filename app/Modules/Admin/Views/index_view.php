<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h1 class="h4 fs-4 fw-bold mb-0">Admin Dashboard</h1>
            <div class="hstack gap-2 flex-wrap">
                <a href="<?= url_to('admin.logs') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-journal-text me-1" aria-hidden="true"></i> View Logs
                </a>
                <form action="<?= url_to('admin.users.search') ?>" method="GET" class="hstack gap-2">
                    <input type="text" id="userSearchInput" name="q" class="form-control form-control-sm focus-ring" placeholder="Search users..." value="<?= esc($search_query ?? '', 'attr') ?>" aria-label="Search users">
                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                </form>
            </div>
        </div>

        <!-- Stats & Actions Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <article class="card bg-body-tertiary border shadow-sm h-100">
                    <div class="card-body p-4 hstack gap-3 align-items-center">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-3 fs-4">
                            <i class="bi bi-wallet2" aria-hidden="true"></i>
                        </div>
                        <div class="vstack gap-1">
                            <h2 class="h6 text-body-secondary mb-0">Total User Balance</h2>
                            <div class="h4 fw-bold text-primary mb-0">Ksh. <?= number_format((float) $total_balance, 2) ?></div>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card bg-body-tertiary border shadow-sm h-100">
                    <div class="card-body p-4 hstack gap-3 align-items-center">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-3 fs-4">
                            <i class="bi bi-people-fill" aria-hidden="true"></i>
                        </div>
                        <div class="vstack gap-1">
                            <h2 class="h6 text-body-secondary mb-0">Total Users</h2>
                            <div class="h4 fw-bold mb-0"><?= esc((string) $total_users) ?></div>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card bg-body-tertiary border shadow-sm h-100">
                    <div class="card-body p-4 hstack gap-3 align-items-center">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-3 fs-4">
                            <i class="bi bi-envelope-paper-heart" aria-hidden="true"></i>
                        </div>
                        <div class="vstack gap-1">
                            <h2 class="h6 text-body-secondary mb-0">Engage Users</h2>
                            <a href="<?= url_to('admin.campaign.create') ?>" class="h5 fw-bold text-decoration-none stretched-link mb-0">Send Campaign</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <!-- User Management Table -->
        <h2 class="h5 fw-bold mb-3">User Management</h2>
        <div class="card bg-body-tertiary border shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="fw-semibold">Username</th>
                            <th class="fw-semibold">Email</th>
                            <th class="fw-semibold">Verified</th>
                            <th class="fw-semibold">Balance</th>
                            <th class="fw-semibold text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            <?= $pager->links() ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
