<?= $this->extend('layouts/default') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/highlight/styles/atom-one-dark.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="py-5 bg-body-secondary border-bottom text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if (!empty($post->category_name)): ?>
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3"><?= esc($post->category_name) ?></span>
                <?php endif; ?>
                <h1 class="display-5 fw-bold mb-3"><?= esc($post->title) ?></h1>
                <div class="small text-body-secondary">
                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> <?= esc($post->published_at ? \CodeIgniter\I18n\Time::parse($post->published_at)->toLocalizedString('MMMM d, yyyy') : 'Not Set') ?>
                    <span class="mx-2">|</span>
                    <i class="bi bi-person me-1" aria-hidden="true"></i> By <?= esc($post->author_name) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <article class="card bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <?php if (!empty($post->featured_image_url)): ?>
                            <figure class="mb-4">
                                <img class="img-fluid rounded-3 border shadow-sm w-100 object-fit-cover" src="<?= esc($post->featured_image_url, 'attr') ?>" alt="<?= esc($post->title, 'attr') ?>" loading="lazy">
                            </figure>
                        <?php endif; ?>

                        <?php if (!empty($post->excerpt)): ?>
                            <p class="lead fs-6 text-body-secondary mb-4 border-start border-4 border-primary ps-3 fst-italic">
                                <?= esc($post->excerpt) ?>
                            </p>
                        <?php endif; ?>

                        <div class="vstack gap-3 fs-6">
                            <?php
                            $parsedown = new \Parsedown();
                            $parsedown->setSafeMode(true);
                            if (!empty($post->body_content)) {
                                foreach ($post->body_content as $block) {
                                    switch ($block->type) {
                                        case 'text':
                                            echo $parsedown->text($block->content);
                                            break;
                                        case 'image':
                                            echo '<img src="' . esc($block->url, 'attr') . '" class="img-fluid rounded-3 border shadow-sm my-3" alt="Blog image content" loading="lazy">';
                                            break;
                                        case 'code':
                                            $lang = !empty($block->language) ? esc($block->language, 'attr') : 'plaintext';
                                            echo '<pre class="bg-body-secondary border rounded-3 p-3 overflow-auto my-3"><code class="language-' . $lang . '">' . esc($block->code) . '</code></pre>';
                                            break;
                                    }
                                }
                            }
                            ?>
                        </div>

                        <hr class="my-4">

                        <div class="hstack gap-2 justify-content-between align-items-center">
                            <a href="<?= url_to('blog.index') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i> Back to Blog
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/highlight/highlight.js') ?>"></script>
<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof hljs !== 'undefined') {
            hljs.highlightAll();
        }
    });
</script>
<?= $this->endSection() ?>
