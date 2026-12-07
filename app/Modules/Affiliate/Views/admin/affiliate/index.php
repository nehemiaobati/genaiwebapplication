<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h1 class="h4 fs-4 fw-bold mb-0"><?= esc($pageTitle) ?></h1>
            <div class="hstack gap-2">
                <a href="<?= url_to('admin.affiliate.categories') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-folder me-1" aria-hidden="true"></i> Manage Categories
                </a>
                <a href="<?= url_to('admin.affiliate.create') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Add New Link
                </a>
            </div>
        </div>

        <div class="card bg-body-tertiary border shadow-sm">
            <div class="card-body p-4">
                <!-- Search and Filter Form -->
                <form method="get" action="<?= url_to('admin.affiliate.index') ?>" class="mb-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control focus-ring" placeholder="Search by title or code..." value="<?= esc($filters['search'] ?? '', 'attr') ?>" aria-label="Search by title or code">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select focus-ring" aria-label="Filter by status">
                                <option value="">All Statuses</option>
                                <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select focus-ring" aria-label="Filter by category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= esc((string) $cat->id, 'attr') ?>" <?= ($filters['category'] ?? '') == $cat->id ? 'selected' : '' ?>>
                                        <?= esc($cat->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" id="filter-submit" class="btn btn-primary w-100">
                                <i class="bi bi-search me-1" aria-hidden="true"></i> Filter
                            </button>
                        </div>
                    </div>
                    <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['category'])): ?>
                        <div class="mt-2">
                            <a href="<?= url_to('admin.affiliate.index') ?>" class="btn btn-sm btn-link text-decoration-none px-0">
                                <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Clear Filters
                            </a>
                        </div>
                    <?php endif; ?>
                </form>

                <?php if (empty($links)): ?>
                    <p class="text-body-secondary text-center py-4 mb-0">No affiliate links found. Create your first one to get started.</p>
                <?php else: ?>
                    <form id="bulkActionForm" method="post" action="<?= url_to('admin.affiliate.bulk') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" id="bulkAction">
                        <div id="bulkActionInputs"></div>
                    </form>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div id="bulkActionsBar" class="d-none hstack gap-2 align-items-center">
                            <span class="small fw-semibold"><span id="selectedCount">0</span> selected</span>
                            <button type="button" id="bulk-activate" class="btn btn-sm btn-outline-secondary" data-bulk-action="activate">
                                <i class="bi bi-check-circle me-1" aria-hidden="true"></i> Activate
                            </button>
                            <button type="button" id="bulk-deactivate" class="btn btn-sm btn-outline-secondary" data-bulk-action="deactivate">
                                <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Deactivate
                            </button>
                            <button type="button" id="bulk-delete" class="btn btn-sm btn-outline-danger" data-bulk-action="delete">
                                <i class="bi bi-trash me-1" aria-hidden="true"></i> Delete
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" class="form-check-input" aria-label="Select all links">
                                    </th>
                                    <th class="fw-semibold">Title</th>
                                    <th class="fw-semibold">Code</th>
                                    <th class="fw-semibold">Category</th>
                                    <th class="fw-semibold">Clean URL</th>
                                    <th class="text-center fw-semibold">Clicks</th>
                                    <th class="text-center fw-semibold">Status</th>
                                    <th class="text-end fw-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($links as $link): ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="<?= esc((string) $link->id, 'attr') ?>" class="form-check-input link-checkbox" aria-label="Select link">
                                        </td>
                                        <td class="fw-medium">
                                            <?= $link->title ? esc($link->title) : '<em class="text-body-secondary">No title</em>' ?>
                                        </td>
                                        <td><code><?= esc($link->code) ?></code></td>
                                        <td>
                                            <?php if ($link->category_id): ?>
                                                <?php
                                                $linkCategory = array_filter($categories, static fn($c) => $c->id == $link->category_id);
                                                $linkCategory = reset($linkCategory);
                                                ?>
                                                <?php if ($linkCategory): ?>
                                                    <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle rounded-pill"><?= esc($linkCategory->name) ?></span>
                                                <?php else: ?>
                                                    <span class="text-body-secondary">-</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-body-secondary">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 align-items-center">
                                                <code class="text-truncate d-inline-block"><?= esc(base_url('amazon/' . $link->code)) ?></code>
                                                <button type="button" class="btn btn-outline-secondary btn-sm flex-shrink-0" data-copy-text="<?= esc(base_url('amazon/' . $link->code), 'attr') ?>" aria-label="Copy link" data-bs-toggle="tooltip" data-bs-title="Copy link">
                                                    <i class="bi bi-clipboard" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <small class="text-body-secondary d-block mt-1">
                                                Original: <a href="<?= esc($link->short_url, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none"><?= esc($link->short_url) ?></a>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill"><?= esc((string) $link->click_count) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($link->status === 'active'): ?>
                                                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle rounded-pill">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="hstack gap-1 justify-content-end">
                                                <a href="<?= url_to('admin.affiliate.analytics', $link->id) ?>" class="btn btn-sm btn-outline-secondary" aria-label="View Analytics" data-bs-toggle="tooltip" data-bs-title="View Analytics">
                                                    <i class="bi bi-graph-up" aria-hidden="true"></i>
                                                </a>
                                                <a href="<?= url_to('admin.affiliate.edit', $link->id) ?>" class="btn btn-sm btn-outline-secondary" aria-label="Edit Link" data-bs-toggle="tooltip" data-bs-title="Edit Link">
                                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                                </a>
                                                <form action="<?= url_to('admin.affiliate.delete', $link->id) ?>" method="post" class="d-inline" data-confirm-message="Are you sure you want to delete this affiliate link?">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" id="delete-link-<?= esc((string) $link->id, 'attr') ?>" class="btn btn-sm btn-outline-danger" aria-label="Delete Link" data-bs-toggle="tooltip" data-bs-title="Delete Link">
                                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const selectAllCheckbox = document.getElementById('selectAll');
        const linkCheckboxes = document.querySelectorAll('.link-checkbox');
        const bulkActionsBar = document.getElementById('bulkActionsBar');
        const selectedCountSpan = document.getElementById('selectedCount');

        const updateSelectedCount = () => {
            const count = document.querySelectorAll('.link-checkbox:checked').length;
            if (selectedCountSpan) selectedCountSpan.textContent = String(count);
            if (bulkActionsBar) bulkActionsBar.classList.toggle('d-none', count === 0);
        };

        if (selectAllCheckbox instanceof HTMLInputElement) {
            selectAllCheckbox.addEventListener('change', function() {
                linkCheckboxes.forEach((checkbox) => {
                    if (checkbox instanceof HTMLInputElement) checkbox.checked = this.checked;
                });
                updateSelectedCount();
            });
        }

        linkCheckboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', updateSelectedCount);
        });

        document.querySelectorAll('[data-bulk-action]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-bulk-action');
                const checked = document.querySelectorAll('.link-checkbox:checked');
                if (checked.length === 0) {
                    window.showFeedbackToast('Please select at least one link.');
                    return;
                }

                const confirmModalEl = document.getElementById('confirmActionModal');
                const confirmMsgEl = document.getElementById('confirmActionModalMessage');
                const confirmBtnEl = document.getElementById('confirmActionModalBtn');
                if (!(confirmModalEl instanceof HTMLElement) || !(confirmMsgEl instanceof HTMLElement) || !(confirmBtnEl instanceof HTMLButtonElement)) {
                    return;
                }

                confirmMsgEl.textContent = `Are you sure you want to ${action} ${checked.length} link(s)?`;
                const modal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
                confirmBtnEl.addEventListener('click', () => {
                    modal.hide();
                    const form = document.getElementById('bulkActionForm');
                    const inputsDiv = document.getElementById('bulkActionInputs');
                    const actionInput = document.getElementById('bulkAction');
                    if (form instanceof HTMLFormElement && inputsDiv instanceof HTMLElement && actionInput instanceof HTMLInputElement) {
                        inputsDiv.replaceChildren();
                        checked.forEach((cb) => {
                            if (cb instanceof HTMLInputElement) {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'ids[]';
                                input.value = cb.value;
                                inputsDiv.appendChild(input);
                            }
                        });
                        actionInput.value = action || '';
                        form.submit();
                    }
                }, { once: true });
                modal.show();
            });
        });
    });
</script>
<?= $this->endSection() ?>
