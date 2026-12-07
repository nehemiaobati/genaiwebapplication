<?php
/**
 * Flash messages partial view.
 * Renders session flash data with native Bootstrap 5 alerts, icons, and dismiss buttons.
 */
$flash_data = [
    'success' => session()->getFlashdata('success'),
    'error'   => session()->getFlashdata('error'),
    'errors'  => session()->getFlashdata('errors'),
    'alert'   => session()->getFlashdata('alert'),
    'warning' => session()->getFlashdata('warning'),
    'info'    => session()->getFlashdata('info'),
];

$alert_types = [
    'success' => 'alert-success',
    'error'   => 'alert-danger',
    'errors'  => 'alert-danger',
    'alert'   => 'alert-warning',
    'warning' => 'alert-warning',
    'info'    => 'alert-info',
];

$alert_icons = [
    'success' => 'bi-check-circle-fill',
    'error'   => 'bi-exclamation-triangle-fill',
    'errors'  => 'bi-exclamation-triangle-fill',
    'alert'   => 'bi-exclamation-circle-fill',
    'warning' => 'bi-exclamation-circle-fill',
    'info'    => 'bi-info-circle-fill',
];

foreach ($flash_data as $key => $data):
    if ($data):
?>
        <div class="alert <?= esc($alert_types[$key], 'attr') ?> alert-dismissible fade show d-flex align-items-start gap-2 shadow-sm" role="alert">
            <i class="bi <?= esc($alert_icons[$key], 'attr') ?> flex-shrink-0 mt-1" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <?php if (is_array($data)): ?>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($data as $item): ?>
                            <li><?= esc((string) $item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <?= esc((string) $data) ?>
                <?php endif; ?>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
<?php
    endif;
endforeach;
?>
