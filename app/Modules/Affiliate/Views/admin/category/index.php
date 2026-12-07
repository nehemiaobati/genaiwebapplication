<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h1 class="h4 fs-4 fw-bold mb-0"><?= esc($pageTitle) ?></h1>
            <div class="hstack gap-2">
                <a href="<?= url_to('admin.affiliate.index') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Links
                </a>
                <a href="<?= url_to('admin.affiliate.category.create') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Add New Category
                </a>
            </div>
        </div>

        <div class="card bg-body-tertiary border shadow-sm">
            <div class="card-body p-4">
                <?php if (empty($categories)): ?>
                    <p class="text-body-secondary text-center py-4 mb-0">No categories found. Create your first one to organize your affiliate links.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="fw-semibold">Name</th>
                                    <th class="fw-semibold">Slug</th>
                                    <th class="text-center fw-semibold">Links</th>
                                    <th class="fw-semibold">Description</th>
                                    <th class="text-end fw-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc($category->name) ?></td>
                                        <td><code><?= esc($category->slug) ?></code></td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill"><?= esc((string) ($category->link_count ?? 0)) ?></span>
                                        </td>
                                        <td class="small text-body-secondary">
                                            <?= $category->description ? esc($category->description) : '<em>No description</em>' ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="hstack gap-2 justify-content-end">
                                                <a href="<?= url_to('admin.affiliate.category.edit', $category->id) ?>" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-pencil me-1" aria-hidden="true"></i> Edit
                                                </a>
                                                <form action="<?= url_to('admin.affiliate.category.delete', $category->id) ?>" method="post" class="d-inline" data-confirm-message="Are you sure? Links in this category will be set to 'No Category'.">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" id="delete-category-<?= esc((string) $category->id, 'attr') ?>" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash me-1" aria-hidden="true"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
