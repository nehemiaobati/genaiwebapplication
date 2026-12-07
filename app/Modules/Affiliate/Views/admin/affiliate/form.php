<?php
$errors = session('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="mb-4">
            <h1 class="h4 fs-4 fw-bold mb-1"><?= esc($formTitle) ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="<?= url_to('admin.affiliate.index') ?>">Affiliate Links</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $link ? 'Edit' : 'New' ?></li>
                </ol>
            </nav>
        </div>

        <div class="card bg-body-tertiary border shadow-sm">
            <div class="card-body p-4">
                <form action="<?= esc($formAction, 'attr') ?>" method="post" id="affiliateForm" class="vstack gap-3" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-floating">
                        <input type="text" class="form-control focus-ring <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title" placeholder="Title" value="<?= esc(old('title', $link->title ?? '') ?? '', 'attr') ?>">
                        <label for="title">Title (Optional)</label>
                        <div class="invalid-feedback"><?= esc($errors['title'] ?? '') ?></div>
                        <div class="form-text">A descriptive title for internal reference</div>
                    </div>

                    <div class="form-floating">
                        <input type="url" class="form-control focus-ring <?= isset($errors['short_url']) ? 'is-invalid' : '' ?>" id="short_url" name="short_url" placeholder="Short URL" value="<?= esc(old('short_url', $link->short_url ?? '') ?? '', 'attr') ?>" required>
                        <label for="short_url">Amazon Short URL <span class="text-danger">*</span></label>
                        <div class="invalid-feedback"><?= esc($errors['short_url'] ?? 'Please enter a valid Amazon short URL.') ?></div>
                        <div class="form-text">Example: https://amzn.to/3NCQfcG</div>
                    </div>

                    <div class="form-floating">
                        <input type="text" class="form-control focus-ring <?= isset($errors['code']) ? 'is-invalid' : '' ?>" id="code" name="code" placeholder="Code" value="<?= esc(old('code', $link->code ?? '') ?? '', 'attr') ?>">
                        <label for="code">Extracted Code</label>
                        <div class="invalid-feedback"><?= esc($errors['code'] ?? '') ?></div>
                        <div class="form-text">Auto-extracted from the short URL, but can be manually overridden if needed.</div>
                    </div>

                    <div>
                        <label for="full_url" class="form-label fw-medium">Full Amazon Affiliate URL <span class="text-danger">*</span></label>
                        <textarea class="form-control focus-ring <?= isset($errors['full_url']) ? 'is-invalid' : '' ?>" id="full_url" name="full_url" rows="4" placeholder="Full URL" required><?= esc(old('full_url', $link->full_url ?? '') ?? '') ?></textarea>
                        <div class="invalid-feedback"><?= esc($errors['full_url'] ?? 'Please enter the full affiliate URL.') ?></div>
                        <div class="form-text">The complete Amazon affiliate link with tracking parameters</div>
                    </div>

                    <div>
                        <div class="hstack gap-2 align-items-stretch">
                            <div class="form-floating flex-grow-1">
                                <select class="form-select focus-ring <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="category_id" name="category_id">
                                    <option value="">No Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= esc((string) $cat->id, 'attr') ?>" <?= old('category_id', $link->category_id ?? '') == $cat->id ? 'selected' : '' ?>>
                                            <?= esc($cat->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="category_id">Category</label>
                                <div class="invalid-feedback"><?= esc($errors['category_id'] ?? '') ?></div>
                            </div>
                            <a href="<?= url_to('admin.affiliate.category.create') ?>" class="btn btn-outline-secondary d-flex align-items-center" target="_blank" rel="noopener noreferrer" aria-label="Add new category" data-bs-toggle="tooltip" data-bs-title="Add new category">
                                <i class="bi bi-plus" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="form-text">Optional: Organize your link with a category</div>
                    </div>

                    <div>
                        <span class="form-label d-block fw-medium mb-2">Status</span>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_active" value="active" <?= old('status', $link->status ?? 'active') === 'active' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="status_active">Active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_inactive" value="inactive" <?= old('status', $link->status ?? 'active') === 'inactive' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="status_inactive">Inactive</label>
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-end mt-2">
                        <a href="<?= url_to('admin.affiliate.index') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" id="save-link" class="btn btn-primary" data-loading-btn>Save Affiliate Link</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const shortUrlInput = document.getElementById('short_url');
        const codeInput = document.getElementById('code');
        const form = document.getElementById('affiliateForm');

        if (shortUrlInput instanceof HTMLInputElement && codeInput instanceof HTMLInputElement) {
            shortUrlInput.addEventListener('input', (e) => {
                const url = e.target.value;
                try {
                    const urlObj = new URL(url);
                    const path = urlObj.pathname.replace(/^\/+/, '');
                    if (path) {
                        const segments = path.split('/');
                        codeInput.value = segments[segments.length - 1];
                    } else {
                        codeInput.value = '';
                    }
                } catch {
                    codeInput.value = '';
                }
            });

            if (shortUrlInput.value && !codeInput.value) {
                shortUrlInput.dispatchEvent(new Event('input'));
            }
        }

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
