<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h1 class="h4 fs-4 fw-bold mb-0">Manage Blog Posts</h1>
            <a href="<?= url_to('admin.blog.create') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> New Post
            </a>
        </div>

        <div class="card bg-body-tertiary border shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="fw-semibold">Title</th>
                            <th class="fw-semibold">Status</th>
                            <th class="fw-semibold">Published Date</th>
                            <th class="fw-semibold text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($posts)): ?>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($post->title) ?></td>
                                    <td>
                                        <?php $variant = $post->status === 'published' ? 'success' : 'secondary'; ?>
                                        <span class="badge bg-<?= $variant ?>-subtle text-<?= $variant ?>-emphasis border border-<?= $variant ?>-subtle rounded-pill">
                                            <?= esc(ucfirst($post->status)) ?>
                                        </span>
                                    </td>
                                    <td class="small text-body-secondary"><?= $post->published_at ? esc($post->published_at->toFormattedDateString()) : 'Not Set' ?></td>
                                    <td class="text-end">
                                        <div class="hstack gap-1 justify-content-end">
                                            <a href="<?= url_to('blog.show', $post->slug) ?>" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener noreferrer" aria-label="View Post" data-bs-toggle="tooltip" data-bs-title="View Post">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </a>
                                            <a href="<?= url_to('admin.blog.edit', $post->id) ?>" class="btn btn-sm btn-outline-secondary" aria-label="Edit Post" data-bs-toggle="tooltip" data-bs-title="Edit Post">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </a>
                                            <form action="<?= url_to('admin.blog.delete', $post->id) ?>" method="post" class="d-inline" data-confirm-message="Are you sure you want to delete this post?">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Delete Post" data-bs-toggle="tooltip" data-bs-title="Delete Post">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-body-secondary">
                                    No posts found. <a href="<?= url_to('admin.blog.create') ?>">Create one now</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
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
