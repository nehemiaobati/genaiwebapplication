<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill mb-3 px-3 py-2">Blog</span>
            <h1 class="display-5 fw-bold mb-2">Tech Insights &amp; Tutorials</h1>
            <p class="lead fs-6 text-body-secondary col-lg-8 mx-auto mb-0">Expert articles on Generative AI, software development, and fintech.</p>
        </div>

        <div class="row g-4">
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="card h-100 bg-body-tertiary border shadow-sm overflow-hidden">
                            <div class="position-relative ratio ratio-16x9">
                                <img src="<?= esc($post->featured_image_url, 'attr') ?>" class="card-img-top object-fit-cover" alt="<?= esc($post->title, 'attr') ?>" loading="lazy">
                                <?php if (!empty($post->category_name)): ?>
                                    <div class="card-img-overlay d-flex flex-column p-0">
                                        <div class="mt-auto p-2 bg-dark bg-opacity-75 text-white d-flex justify-content-end">
                                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"><?= esc($post->category_name) ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h2 class="h5 card-title fw-bold mb-2 text-truncate"><?= esc($post->title) ?></h2>
                                <p class="card-text text-body-secondary small mb-3">
                                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> <?= esc($post->published_at ? $post->published_at->toFormattedDateString() : 'Not Set') ?>
                                    <span class="mx-2 opacity-25">|</span>
                                    <i class="bi bi-person me-1" aria-hidden="true"></i> <?= esc($post->author_name) ?>
                                </p>
                                <p class="card-text text-body-secondary small flex-grow-1 mb-0"><?= esc($post->excerpt) ?></p>
                                <div class="mt-4">
                                    <a href="<?= url_to('blog.show', $post->slug) ?>" class="btn btn-outline-secondary btn-sm stretched-link">Read Article</a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-journal-x display-4 text-body-secondary mb-3 d-block" aria-hidden="true"></i>
                    <p class="lead fs-6 text-body-secondary mb-0">No blog posts have been published yet. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($pager): ?>
            <div class="d-flex justify-content-center mt-5">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
