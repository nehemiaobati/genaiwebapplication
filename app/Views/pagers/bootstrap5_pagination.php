<?php

declare(strict_types=1);

use CodeIgniter\Pager\PagerRenderer;

/** @var PagerRenderer $pager */
$pager->setSurroundCount(2);
?>
<nav aria-label="<?= esc((string) lang('Pager.pageNavigation'), 'attr') ?>">
    <ul class="pagination pagination-sm justify-content-center flex-wrap mb-0">
        <?php if ($pager->hasPreviousPage()) : ?>
            <li class="page-item"><a href="<?= esc((string) $pager->getFirst(), 'attr') ?>" class="page-link" aria-label="<?= esc((string) lang('Pager.first'), 'attr') ?>"><span aria-hidden="true">&laquo;&laquo;</span></a></li>
            <li class="page-item"><a href="<?= esc((string) $pager->getPreviousPage(), 'attr') ?>" class="page-link" aria-label="<?= esc((string) lang('Pager.previous'), 'attr') ?>"><span aria-hidden="true">&laquo;</span></a></li>
        <?php else : ?>
            <li class="page-item disabled"><span class="page-link" aria-hidden="true">&laquo;&laquo;</span></li>
            <li class="page-item disabled"><span class="page-link" aria-hidden="true">&laquo;</span></li>
        <?php endif ?>
        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>" <?= $link['active'] ? 'aria-current="page"' : '' ?>><a href="<?= esc((string) $link['uri'], 'attr') ?>" class="page-link"><?= esc((string) $link['title'], 'html') ?></a></li>
        <?php endforeach ?>
        <?php if ($pager->hasNextPage()) : ?>
            <li class="page-item"><a href="<?= esc((string) $pager->getNextPage(), 'attr') ?>" class="page-link" aria-label="<?= esc((string) lang('Pager.next'), 'attr') ?>"><span aria-hidden="true">&raquo;</span></a></li>
            <li class="page-item"><a href="<?= esc((string) $pager->getLast(), 'attr') ?>" class="page-link" aria-label="<?= esc((string) lang('Pager.last'), 'attr') ?>"><span aria-hidden="true">&raquo;&raquo;</span></a></li>
        <?php else : ?>
            <li class="page-item disabled"><span class="page-link" aria-hidden="true">&raquo;</span></li>
            <li class="page-item disabled"><span class="page-link" aria-hidden="true">&raquo;&raquo;</span></li>
        <?php endif ?>
    </ul>
</nav>
