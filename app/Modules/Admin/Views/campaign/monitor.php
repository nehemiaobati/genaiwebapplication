<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="hstack gap-3 align-items-center mb-4">
            <a href="<?= url_to('admin.campaign.create') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Campaigns
            </a>
            <h1 class="h4 fs-4 fw-bold mb-0">Campaign Monitor</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <article class="card bg-body-tertiary border shadow-sm">
                    <div class="card-header bg-transparent border-bottom py-3">
                        <h2 class="h6 mb-0">Sending: <span class="fw-bold text-primary"><?= esc($campaign->subject) ?></span></h2>
                    </div>
                    <div class="card-body p-4 p-md-5 vstack gap-4">
                        <div class="text-center">
                            <h3 id="statusHeader" class="h4 fs-4 fw-bold text-uppercase text-primary mb-2">
                                <?= esc(strtoupper(str_replace('_', ' ', (string) $campaign->status))) ?>
                            </h3>
                            <div id="countdownContainer" class="d-none mb-3">
                                <div class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle p-2 fs-6">
                                    <i class="bi bi-clock-history me-2" aria-hidden="true"></i>
                                    Next Healthy Send in: <span id="cooldownTimer" class="fw-bold">Calculating...</span>
                                </div>
                                <p class="mt-2 text-body-secondary small mb-0">
                                    You hit the daily limit of <?= esc((string) $campaign->stop_at_count) ?> sends.
                                    Resuming will top-up by <strong><?= esc((string) $campaign->quota_increment) ?></strong> recipients.
                                </p>
                            </div>
                            <p class="text-body-secondary small mb-0" id="statusMessage">
                                <?= $campaign->status === 'completed' ? 'Campaign completed successfully.' : 'Initializing batch process...' ?>
                            </p>
                        </div>

                        <?php
                        $total = $campaign->total_recipients > 0 ? $campaign->total_recipients : 1;
                        $percent = round((($campaign->sent_count + $campaign->error_count) / $total) * 100, 2);
                        ?>
                        <div class="progress">
                            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar"
                                aria-valuenow="<?= esc((string) $percent, 'attr') ?>" aria-valuemin="0" aria-valuemax="100">
                                <?= esc((string) $percent) ?>%
                            </div>
                        </div>

                        <div class="row text-center g-3">
                            <div class="col-md-4">
                                <div class="p-3 bg-body rounded border">
                                    <div class="h4 fw-bold text-success-emphasis mb-0" id="sentCount"><?= esc((string) $campaign->sent_count) ?></div>
                                    <div class="small text-body-secondary">Emails Sent</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-body rounded border">
                                    <div class="h4 fw-bold text-danger-emphasis mb-0" id="errorCount"><?= esc((string) $campaign->error_count) ?></div>
                                    <div class="small text-body-secondary">Failed</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-body rounded border">
                                    <div class="h4 fw-bold text-body mb-0" id="totalCount"><?= esc((string) $campaign->total_recipients) ?></div>
                                    <div class="small text-body-secondary">Total Recipients</div>
                                </div>
                            </div>
                        </div>

                        <div class="hstack gap-2 justify-content-center">
                            <button type="button" id="pauseBtn" class="btn btn-outline-secondary">
                                <i class="bi bi-pause-fill me-1" aria-hidden="true"></i> Pause
                            </button>
                            <button type="button" id="resumeActivityBtn" class="btn btn-primary d-none">
                                <i class="bi bi-play-fill me-1" aria-hidden="true"></i> Resume Now
                            </button>
                            <a href="<?= url_to('admin.campaign.create') ?>" id="doneBtn" class="btn btn-primary <?= $campaign->status !== 'completed' ? 'd-none' : '' ?>">
                                Return to Dashboard
                            </a>
                            <button type="button" id="retryBtn" class="btn btn-danger d-none">
                                <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i> Retry Connection
                            </button>
                        </div>

                        <div class="text-center">
                            <button type="button" id="refreshPageBtn" class="btn btn-link text-decoration-none text-body-secondary btn-sm">
                                <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i> Refresh Page Data
                            </button>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        let isProcessing = false;
        let failureCount = 0;
        const MAX_FAILURES = 3;

        const progressBar = document.getElementById('progressBar');
        const sentCountEl = document.getElementById('sentCount');
        const errorCountEl = document.getElementById('errorCount');
        const totalCountEl = document.getElementById('totalCount');
        const statusHeader = document.getElementById('statusHeader');
        const statusMessage = document.getElementById('statusMessage');
        const retryBtn = document.getElementById('retryBtn');
        const doneBtn = document.getElementById('doneBtn');
        const pauseBtn = document.getElementById('pauseBtn');
        const resumeActivityBtn = document.getElementById('resumeActivityBtn');
        const refreshPageBtn = document.getElementById('refreshPageBtn');

        if (progressBar instanceof HTMLElement) {
            progressBar.style.width = `${progressBar.getAttribute('aria-valuenow') || 0}%`;
        }

        window.onbeforeunload = () => {
            if (isProcessing) {
                return 'Campaign is currently sending. Leaving this page will pause the process.';
            }
        };

        const startCooldownTimer = (quotaHitAt) => {
            const timerEl = document.getElementById('cooldownTimer');
            const hitTime = new Date(quotaHitAt).getTime();
            const updateTimer = () => {
                if (!(timerEl instanceof HTMLElement)) return;
                const diff = (hitTime + (24 * 60 * 60 * 1000)) - Date.now();
                if (diff <= 0) {
                    timerEl.textContent = 'READY';
                    if (timerEl.parentElement) {
                        timerEl.parentElement.className = 'badge bg-success-subtle text-success-emphasis border border-success-subtle p-2 fs-6';
                    }
                } else {
                    const h = Math.floor(diff / 3600000);
                    const m = Math.floor((diff % 3600000) / 60000);
                    const s = Math.floor((diff % 60000) / 1000);
                    timerEl.textContent = `${h}h ${m}m ${s}s`;
                }
            };
            window.setInterval(updateTimer, 1000);
            updateTimer();
        };

        const onQuotaHit = (quotaHitAt) => {
            isProcessing = false;
            document.getElementById('countdownContainer')?.classList.remove('d-none');
            startCooldownTimer(quotaHitAt);

            const total = parseInt(totalCountEl?.textContent || '0', 10) || 0;
            const processed = (parseInt(sentCountEl?.textContent || '0', 10) || 0) + (parseInt(errorCountEl?.textContent || '0', 10) || 0);

            if (processed < total && statusHeader && statusMessage) {
                statusHeader.textContent = 'QUOTA REACHED';
                statusHeader.className = 'h4 fs-4 fw-bold text-uppercase text-warning-emphasis mb-2';
                statusMessage.textContent = 'Daily limit reached. Pausing for SMTP health. You can manually override below if needed.';
                pauseBtn?.classList.add('d-none');
                resumeActivityBtn?.classList.remove('d-none');
            }
            progressBar?.classList.remove('progress-bar-animated');
        };

        const onComplete = (hasQuotaHit) => {
            isProcessing = false;
            if (statusHeader) {
                statusHeader.textContent = 'COMPLETED';
                statusHeader.className = 'h4 fs-4 fw-bold text-uppercase text-success-emphasis mb-2';
            }

            const errors = parseInt(errorCountEl?.textContent || '0', 10) || 0;
            if (statusMessage) {
                if (errors > 0) {
                    const span = document.createElement('span');
                    span.className = 'text-danger fw-bold';
                    span.textContent = `Done with ${errors} errors. `;
                    statusMessage.replaceChildren(span, document.createTextNode('Check logs for details.'));
                } else {
                    statusMessage.textContent = 'All emails have been processed successfully.';
                }
            }

            progressBar?.classList.remove('progress-bar-animated');
            if (hasQuotaHit) {
                document.getElementById('countdownContainer')?.classList.remove('d-none');
                startCooldownTimer(hasQuotaHit);
            }

            pauseBtn?.classList.add('d-none');
            resumeActivityBtn?.classList.add('d-none');
            doneBtn?.classList.remove('d-none');
            window.onbeforeunload = null;
        };

        const updateUI = (data) => {
            if (progressBar instanceof HTMLElement) {
                progressBar.style.width = `${data.progress}%`;
                progressBar.textContent = `${data.progress}%`;
                progressBar.setAttribute('aria-valuenow', String(data.progress));
            }
            if (sentCountEl) sentCountEl.textContent = String(data.total_sent);
            if (errorCountEl) errorCountEl.textContent = String(data.total_errors);

            if (data.quota_hit_at) onQuotaHit(data.quota_hit_at);

            if (data.status === 'completed') {
                onComplete(data.quota_hit_at);
            } else if (data.status === 'paused') {
                onQuotaHit(data.quota_hit_at);
            } else if (data.status === 'retry_mode' && statusHeader && statusMessage) {
                statusHeader.textContent = 'RETRYING FAILURES...';
                statusHeader.className = 'h4 fs-4 fw-bold text-uppercase text-danger mb-2';
                statusMessage.textContent = `Retrying specifically failed recipients. Processed ${data.processed_count} so far...`;
                pauseBtn?.classList.remove('d-none');
            } else if (data.status === 'sending' && statusHeader && statusMessage) {
                statusHeader.textContent = 'SENDING...';
                statusHeader.className = 'h4 fs-4 fw-bold text-uppercase text-primary mb-2';
                statusMessage.textContent = `Processed batch of ${data.processed_count}. Continuing...`;
            }
        };

        const onNetworkError = () => {
            failureCount++;
            if (statusMessage) statusMessage.textContent = `Connection error. Retrying (${failureCount}/${MAX_FAILURES})...`;
            if (statusHeader) statusHeader.textContent = 'CONNECTING...';

            if (failureCount >= MAX_FAILURES) {
                isProcessing = false;
                if (statusHeader) {
                    statusHeader.textContent = 'CONNECTION LOST';
                    statusHeader.classList.add('text-danger');
                }
                if (statusMessage) statusMessage.textContent = 'Please check your internet connection and try again.';
                retryBtn?.classList.remove('d-none');
                progressBar?.classList.remove('progress-bar-animated');
                progressBar?.classList.add('bg-danger');
            } else {
                window.setTimeout(processBatch, Math.pow(2, failureCount) * 1000);
            }
        };

        const processBatch = async () => {
            if (!isProcessing) return;
            try {
                const response = await fetch(`<?= url_to('admin.campaign.process_batch', $campaign->id) ?>`, {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                const data = await response.json();
                if (data.status === 'error') {
                    window.showFeedbackToast(`Server Error: ${data.message}`);
                    isProcessing = false;
                    return;
                }
                failureCount = 0;
                retryBtn?.classList.add('d-none');
                updateUI(data);
                if (data.status !== 'completed') {
                    window.setTimeout(processBatch, 1000);
                }
            } catch (error) {
                console.error('Batch processing error:', error);
                onNetworkError();
            }
        };

        const startProcessing = () => {
            const currentStatus = '<?= esc($campaign->status, 'js') ?>';
            const quotaHitAt = '<?= esc($campaign->quota_hit_at ?? '', 'js') ?>';
            if (currentStatus === 'completed') {
                onComplete(quotaHitAt);
            } else if (currentStatus === 'paused' && quotaHitAt) {
                onQuotaHit(quotaHitAt);
            } else {
                isProcessing = true;
                retryBtn?.classList.add('d-none');
                resumeActivityBtn?.classList.add('d-none');
                pauseBtn?.classList.remove('d-none');
                progressBar?.classList.remove('bg-danger');
                progressBar?.classList.add('progress-bar-animated');
                processBatch();
            }
        };

        pauseBtn?.addEventListener('click', () => {
            const confirmModalEl = document.getElementById('confirmActionModal');
            const confirmMsgEl = document.getElementById('confirmActionModalMessage');
            const confirmBtnEl = document.getElementById('confirmActionModalBtn');
            if (!(confirmModalEl instanceof HTMLElement) || !(confirmMsgEl instanceof HTMLElement) || !(confirmBtnEl instanceof HTMLButtonElement)) {
                return;
            }
            confirmMsgEl.textContent = 'Are you sure you want to pause the campaign?';
            const modal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
            confirmBtnEl.addEventListener('click', async () => {
                modal.hide();
                try {
                    const response = await fetch(`<?= url_to('admin.campaign.pause', $campaign->id) ?>`);
                    const data = await response.json();
                    if (data.status === 'success') {
                        isProcessing = false;
                        if (statusHeader) {
                            statusHeader.textContent = 'PAUSED';
                            statusHeader.className = 'h4 fs-4 fw-bold text-uppercase text-body-secondary mb-2';
                        }
                        if (statusMessage) statusMessage.textContent = 'Campaign paused by user.';
                        pauseBtn?.classList.add('d-none');
                        resumeActivityBtn?.classList.remove('d-none');
                        progressBar?.classList.remove('progress-bar-animated');
                    } else {
                        window.showFeedbackToast(data.message || 'Failed to pause campaign.');
                    }
                } catch (e) {
                    console.error('Pause error:', e);
                    window.showFeedbackToast('Failed to pause. Please refresh.');
                }
            }, { once: true });
            modal.show();
        });

        resumeActivityBtn?.addEventListener('click', async () => {
            try {
                const response = await fetch(`<?= url_to('admin.campaign.resume', $campaign->id) ?>`);
                const data = await response.json();
                if (data.status === 'success') {
                    isProcessing = true;
                    resumeActivityBtn?.classList.add('d-none');
                    pauseBtn?.classList.remove('d-none');
                    document.getElementById('countdownContainer')?.classList.add('d-none');
                    progressBar?.classList.add('progress-bar-animated');
                    if (statusHeader) statusHeader.textContent = 'RESUMING...';
                    processBatch();
                } else {
                    window.showFeedbackToast(data.message || 'Failed to resume campaign.');
                }
            } catch (e) {
                console.error('Resume error:', e);
                window.showFeedbackToast('Failed to resume. Please refresh.');
            }
        });

        retryBtn?.addEventListener('click', startProcessing);
        refreshPageBtn?.addEventListener('click', () => window.location.reload());

        startProcessing();
    });
</script>
<?= $this->endSection() ?>
