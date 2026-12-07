<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="h4 fs-4 fw-bold mb-1">Analytics: <?= esc($link->title ?: $link->code) ?></h1>
                <p class="small text-body-secondary mb-0">
                    <code><?= esc(base_url('amazon/' . $link->code)) ?></code>
                </p>
            </div>
            <a href="<?= url_to('admin.affiliate.index') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Links
            </a>
        </div>

        <!-- Period Filter -->
        <div class="card bg-body-tertiary border shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="get" action="<?= url_to('admin.affiliate.analytics', $link->id) ?>" id="periodFilterForm" class="hstack gap-3 flex-wrap align-items-center">
                    <label for="periodSelect" class="form-label mb-0 small fw-semibold">Time Period:</label>
                    <select name="period" id="periodSelect" class="form-select form-select-sm w-auto focus-ring">
                        <option value="7days" <?= $period === '7days' ? 'selected' : '' ?>>Last 7 Days</option>
                        <option value="30days" <?= $period === '30days' ? 'selected' : '' ?>>Last 30 Days</option>
                        <option value="90days" <?= $period === '90days' ? 'selected' : '' ?>>Last 90 Days</option>
                        <option value="all" <?= $period === 'all' ? 'selected' : '' ?>>All Time</option>
                    </select>
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill fs-6 ms-auto">
                        <i class="bi bi-cursor-fill me-1" aria-hidden="true"></i><?= count($analytics['recent_clicks']) ?> Total Clicks
                    </span>
                </form>
            </div>
        </div>

        <!-- Click Trends -->
        <?php if (!empty($analytics['clicks_by_date'])): ?>
            <div class="card bg-body-tertiary border shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary" aria-hidden="true"></i>Click Trends</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="fw-semibold">Date</th>
                                    <th class="fw-semibold">Clicks</th>
                                    <th class="fw-semibold">Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $maxClicks = max(1, (int) max(array_column($analytics['clicks_by_date'], 'count')));
                                foreach ($analytics['clicks_by_date'] as $row):
                                    $pct = round(($row->count / $maxClicks) * 100);
                                ?>
                                    <tr>
                                        <td class="small"><?= esc($row->date) ?></td>
                                        <td><span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill"><?= esc((string) $row->count) ?></span></td>
                                        <td class="small text-body-secondary"><?= esc((string) $pct) ?>% of peak</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if (!empty($analytics['top_referrers'])): ?>
                <div class="col-md-6">
                    <div class="card bg-body-tertiary border shadow-sm h-100">
                        <div class="card-header bg-transparent border-bottom py-3">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-link-45deg me-2 text-primary" aria-hidden="true"></i>Top Referrers</h2>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <?php foreach ($analytics['top_referrers'] as $referrer): ?>
                                    <div class="list-group-item bg-transparent d-flex justify-content-between align-items-center gap-2 px-0">
                                        <div class="text-truncate flex-grow-1 small">
                                            <?php if ($referrer->referrer): ?>
                                                <a href="<?= esc($referrer->referrer, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                                    <?= esc($referrer->referrer) ?>
                                                </a>
                                            <?php else: ?>
                                                <em class="text-body-secondary">Direct / Unknown</em>
                                            <?php endif; ?>
                                        </div>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle rounded-pill flex-shrink-0"><?= esc((string) $referrer->count) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="col-md-<?= !empty($analytics['top_referrers']) ? '6' : '12' ?>">
                <div class="card bg-body-tertiary border shadow-sm h-100">
                    <div class="card-header bg-transparent border-bottom py-3">
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary" aria-hidden="true"></i>Recent Clicks (Last 20)</h2>
                    </div>
                    <div class="card-body">
                        <?php if (empty($analytics['recent_clicks'])): ?>
                            <p class="text-body-secondary text-center py-4 mb-0">No clicks recorded yet.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="fw-semibold">Time</th>
                                            <th class="fw-semibold">Referrer</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($analytics['recent_clicks'], 0, 20) as $click): ?>
                                            <tr>
                                                <td class="text-nowrap small text-body-secondary">
                                                    <?= date('M d, Y H:i', strtotime($click->clicked_at)) ?>
                                                </td>
                                                <td class="text-truncate small">
                                                    <?= $click->referrer ? esc($click->referrer) : '<em class="text-body-secondary">Direct</em>' ?>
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
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        const periodSelect = document.getElementById('periodSelect');
        const filterForm = document.getElementById('periodFilterForm');
        if (periodSelect instanceof HTMLSelectElement && filterForm instanceof HTMLFormElement) {
            periodSelect.addEventListener('change', () => filterForm.submit());
        }
    });
</script>
<?= $this->endSection() ?>
