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
                        <a href="<?= url_to('admin.affiliate.categories') ?>">Categories</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $category ? 'Edit' : 'New' ?></li>
                </ol>
            </nav>
        </div>

        <div class="card bg-body-tertiary border shadow-sm">
            <div class="card-body p-4">
                <form action="<?= esc($formAction, 'attr') ?>" method="post" id="categoryForm" class="vstack gap-3" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-floating">
                        <input type="text" class="form-control focus-ring <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" placeholder="Name" value="<?= esc(old('name', $category->name ?? '') ?? '', 'attr') ?>" required>
                        <label for="name">Category Name <span class="text-danger">*</span></label>
                        <div class="invalid-feedback"><?= esc($errors['name'] ?? 'Please enter a category name.') ?></div>
                        <div class="form-text">A descriptive name for the category</div>
                    </div>

                    <div class="form-floating">
                        <input type="text" class="form-control focus-ring <?= isset($errors['slug']) ? 'is-invalid' : '' ?>" id="slug" name="slug" placeholder="Slug" value="<?= esc(old('slug', $category->slug ?? '') ?? '', 'attr') ?>" required>
                        <label for="slug">Slug <span class="text-danger">*</span></label>
                        <div class="invalid-feedback"><?= esc($errors['slug'] ?? 'Please enter a slug.') ?></div>
                        <div class="form-text">URL-friendly version (auto-generated from name)</div>
                    </div>

                    <div>
                        <label for="description" class="form-label fw-medium">Description (Optional)</label>
                        <textarea class="form-control focus-ring <?= isset($errors['description']) ? 'is-invalid' : '' ?>" id="description" name="description" rows="4" placeholder="Description"><?= esc(old('description', $category->description ?? '') ?? '') ?></textarea>
                        <div class="invalid-feedback"><?= esc($errors['description'] ?? '') ?></div>
                        <div class="form-text">Brief description of this category</div>
                    </div>

                    <div class="hstack gap-2 justify-content-end mt-2">
                        <a href="<?= url_to('admin.affiliate.categories') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" id="save-category" class="btn btn-primary" data-loading-btn>Save Category</button>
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
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        const form = document.getElementById('categoryForm');

        <?php if (!$category): ?>
            if (nameInput instanceof HTMLInputElement && slugInput instanceof HTMLInputElement) {
                nameInput.addEventListener('input', function() {
                    slugInput.value = this.value
                        .toLowerCase()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                });
            }
        <?php endif; ?>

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
