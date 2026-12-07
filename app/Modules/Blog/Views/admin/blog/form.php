<?php
/**
 * @var string $formTitle
 * @var string $formAction
 * @var \App\Modules\Blog\Entities\Post|null $post
 * @var string $pageTitle
 * @var string $metaDescription
 * @var string $canonicalUrl
 * @var string $robotsTag
 */
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="hstack gap-3 align-items-center mb-4">
            <a href="<?= url_to('admin.blog.index') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back
            </a>
            <h1 class="h4 fs-4 fw-bold mb-0"><?= esc($formTitle) ?></h1>
        </div>

        <div class="card bg-body-tertiary border shadow-sm">
            <div class="card-body p-4 p-md-5">
                <form id="blogPostForm" action="<?= esc($formAction, 'attr') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="row g-4">
                        <div class="col-md-8 vstack gap-3">
                            <div class="form-floating">
                                <input type="text" class="form-control focus-ring <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title" placeholder="Post Title" value="<?= esc(old('title', $post->title ?? '') ?? '', 'attr') ?>" required>
                                <label for="title">Post Title</label>
                                <div class="invalid-feedback"><?= esc($errors['title'] ?? 'Please enter a post title.') ?></div>
                            </div>

                            <h2 class="h6 fw-bold mb-0">Content Builder</h2>
                            <div id="content-builder-area" class="vstack gap-3">
                                <?php
                                $contentBlocks = old('content_type') ? [] : (isset($post->body_content) ? $post->body_content : []);
                                if (old('content_type')) {
                                    foreach (old('content_type') as $index => $type) {
                                        $block = ['type' => $type];
                                        if ($type === 'text' || $type === 'image') {
                                            $block['content'] = old('content_text')[$index];
                                        }
                                        if ($type === 'code') {
                                            $block['code'] = old('content_text')[$index];
                                            $block['language'] = old('content_language')[$index];
                                        }
                                        $contentBlocks[] = (object) $block;
                                    }
                                }
                                ?>
                                <?php if (!empty($contentBlocks)): ?>
                                    <?php foreach ($contentBlocks as $index => $block): ?>
                                        <div class="content-block card bg-body border rounded-3 p-3 pt-5 position-relative" id="block-<?= esc((string) $index, 'attr') ?>">
                                            <input type="hidden" id="content_type_<?= esc((string) $index, 'attr') ?>" name="content_type[]" value="<?= esc($block->type, 'attr') ?>">
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-block" aria-label="Remove block" data-bs-toggle="tooltip" data-bs-title="Remove block">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <?php if ($block->type === 'text'): ?>
                                                <textarea id="content_text_<?= esc((string) $index, 'attr') ?>" name="content_text[]" class="form-control focus-ring" rows="8" placeholder="Enter your text content (Markdown supported)"><?= esc($block->content ?? '') ?></textarea>
                                                <input type="hidden" id="content_language_<?= esc((string) $index, 'attr') ?>" name="content_language[]" value="">
                                            <?php elseif ($block->type === 'image'): ?>
                                                <input type="text" id="content_text_<?= esc((string) $index, 'attr') ?>" name="content_text[]" class="form-control focus-ring" placeholder="Enter Image URL" value="<?= esc($block->url ?? ($block->content ?? ''), 'attr') ?>">
                                                <input type="hidden" id="content_language_<?= esc((string) $index, 'attr') ?>" name="content_language[]" value="">
                                            <?php elseif ($block->type === 'code'): ?>
                                                <textarea id="content_text_<?= esc((string) $index, 'attr') ?>" name="content_text[]" class="form-control focus-ring" rows="8" placeholder="Enter code snippet"><?= esc($block->code ?? '') ?></textarea>
                                                <input type="text" id="content_language_<?= esc((string) $index, 'attr') ?>" name="content_language[]" class="form-control focus-ring mt-2" placeholder="Language (e.g., php, javascript)" value="<?= esc($block->language ?? '', 'attr') ?>">
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <div class="btn-group align-self-start" role="group">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="add-text-block">
                                    <i class="bi bi-fonts me-1" aria-hidden="true"></i> Add Text
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="add-image-block">
                                    <i class="bi bi-image me-1" aria-hidden="true"></i> Add Image
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="add-code-block">
                                    <i class="bi bi-code-slash me-1" aria-hidden="true"></i> Add Code
                                </button>
                            </div>
                        </div>

                        <div class="col-md-4 vstack gap-3">
                            <div class="form-floating">
                                <select class="form-select focus-ring" id="status" name="status">
                                    <option value="published" <?= old('status', $post->status ?? 'published') === 'published' ? 'selected' : '' ?>>Published</option>
                                    <option value="draft" <?= old('status', $post->status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                </select>
                                <label for="status">Status</label>
                            </div>
                            <div class="form-floating">
                                <input type="datetime-local" class="form-control focus-ring" id="published_at" name="published_at" value="<?= esc(old('published_at', ($post->published_at ?? null) ? \CodeIgniter\I18n\Time::parse($post->published_at)->format('Y-m-d\TH:i') : date('Y-m-d\TH:i')), 'attr') ?>">
                                <label for="published_at">Publish Date</label>
                            </div>
                            <div class="form-floating">
                                <input type="text" class="form-control focus-ring" id="featured_image_url" name="featured_image_url" placeholder="Image URL" value="<?= esc(old('featured_image_url', ($post ? $post->featured_image_url : '')) ?? '', 'attr') ?>">
                                <label for="featured_image_url">Featured Image URL</label>
                            </div>
                            <div class="form-floating">
                                <input type="text" class="form-control focus-ring" id="category_name" name="category_name" placeholder="Category" value="<?= esc(old('category_name', $post->category_name ?? '') ?? '', 'attr') ?>">
                                <label for="category_name">Category</label>
                            </div>
                            <div class="form-floating">
                                <input type="text" class="form-control focus-ring" id="author_name" name="author_name" placeholder="Author Name" value="<?= esc(old('author_name', $post->author_name ?? '') ?? '', 'attr') ?>">
                                <label for="author_name">Author Name</label>
                            </div>
                            <div>
                                <label for="excerpt" class="form-label small fw-semibold">Excerpt (Short Summary)</label>
                                <textarea class="form-control focus-ring" id="excerpt" name="excerpt" rows="4" placeholder="Short summary..."><?= esc(old('excerpt', $post->excerpt ?? '') ?? '') ?></textarea>
                            </div>
                            <div>
                                <label for="meta_description" class="form-label small fw-semibold">Meta Description (for SEO)</label>
                                <textarea class="form-control focus-ring" id="meta_description" name="meta_description" rows="4" placeholder="SEO Description..."><?= esc(old('meta_description', $post->meta_description ?? '') ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="hstack gap-2 justify-content-end mt-4">
                        <a href="<?= url_to('admin.blog.index') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" id="postSubmit" class="btn btn-primary" data-loading-btn>Save Post</button>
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
        const builderArea = document.getElementById('content-builder-area');
        const form = document.getElementById('blogPostForm');
        let blockCounter = <?= count($contentBlocks) ?>;

        const createBlock = (type) => {
            if (!(builderArea instanceof HTMLElement)) return;
            const index = blockCounter++;

            const block = document.createElement('div');
            block.className = 'content-block card bg-body border rounded-3 p-3 pt-5 position-relative';
            block.id = `block-${index}`;

            const typeInput = document.createElement('input');
            typeInput.type = 'hidden';
            typeInput.id = `content_type_${index}`;
            typeInput.name = 'content_type[]';
            typeInput.value = type;

            const controls = document.createElement('div');
            controls.className = 'position-absolute top-0 end-0 m-2';
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-sm btn-outline-danger remove-block';
            removeBtn.setAttribute('aria-label', 'Remove block');
            const trash = document.createElement('i');
            trash.className = 'bi bi-trash';
            trash.setAttribute('aria-hidden', 'true');
            removeBtn.appendChild(trash);
            controls.appendChild(removeBtn);

            const children = [typeInput, controls];

            if (type === 'text') {
                const ta = document.createElement('textarea');
                ta.id = `content_text_${index}`;
                ta.name = 'content_text[]';
                ta.className = 'form-control focus-ring';
                ta.rows = 8;
                ta.placeholder = 'Enter your text content (Markdown supported)';
                const lang = document.createElement('input');
                lang.type = 'hidden';
                lang.id = `content_language_${index}`;
                lang.name = 'content_language[]';
                lang.value = '';
                children.push(ta, lang);
            } else if (type === 'image') {
                const inp = document.createElement('input');
                inp.type = 'text';
                inp.id = `content_text_${index}`;
                inp.name = 'content_text[]';
                inp.className = 'form-control focus-ring';
                inp.placeholder = 'Enter Image URL';
                const lang = document.createElement('input');
                lang.type = 'hidden';
                lang.id = `content_language_${index}`;
                lang.name = 'content_language[]';
                lang.value = '';
                children.push(inp, lang);
            } else if (type === 'code') {
                const ta = document.createElement('textarea');
                ta.id = `content_text_${index}`;
                ta.name = 'content_text[]';
                ta.className = 'form-control focus-ring';
                ta.rows = 8;
                ta.placeholder = 'Enter code snippet';
                const lang = document.createElement('input');
                lang.type = 'text';
                lang.id = `content_language_${index}`;
                lang.name = 'content_language[]';
                lang.className = 'form-control focus-ring mt-2';
                lang.placeholder = 'Language (e.g., php, javascript)';
                children.push(ta, lang);
            }

            block.replaceChildren(...children);
            builderArea.appendChild(block);
        };

        document.getElementById('add-text-block')?.addEventListener('click', () => createBlock('text'));
        document.getElementById('add-image-block')?.addEventListener('click', () => createBlock('image'));
        document.getElementById('add-code-block')?.addEventListener('click', () => createBlock('code'));

        builderArea?.addEventListener('click', (e) => {
            const btn = e.target instanceof Element ? e.target.closest('.remove-block') : null;
            if (btn) {
                btn.closest('.content-block')?.remove();
            }
        });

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
