<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h1 class="h4 fs-4 fw-bold mb-0">Application Logs</h1>
            <a href="<?= url_to('admin.index') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Dashboard
            </a>
        </div>

        <div class="card bg-body-tertiary border shadow-sm">
            <div class="card-body p-4">
                <form method="get" action="<?= url_to('admin.logs') ?>">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label for="logFileSelect" class="form-label small fw-semibold">Select Log File</label>
                            <select name="file" id="logFileSelect" class="form-select focus-ring">
                                <?php if (!empty($logFiles)): ?>
                                    <?php foreach ($logFiles as $file): ?>
                                        <option value="<?= esc($file, 'attr') ?>" <?= ($file === $selectedFile) ? 'selected' : '' ?>>
                                            <?= esc($file) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option disabled selected>No log files found</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" id="viewLogSubmit" class="btn btn-primary w-100">View Log</button>
                        </div>
                    </div>
                </form>

                <hr class="my-4">

                <?php if ($selectedFile): ?>
                    <h2 class="h5 fw-bold mb-3">Viewing: <span class="text-primary"><?= esc($selectedFile) ?></span></h2>
                    <pre class="bg-body-secondary border rounded-3 p-3 text-body overflow-auto small mb-0"><?= esc($logContent) ?></pre>
                <?php else: ?>
                    <div class="bg-body border rounded-3 p-4 text-center text-body-secondary">
                        The log directory is empty. No log content to display.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
