<?php
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="hstack gap-3 align-items-center mb-4">
            <a href="<?= url_to('admin.index') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back
            </a>
            <h1 class="h4 fs-4 fw-bold mb-0">Create Email Campaign</h1>
        </div>

        <?php if ($lastQuotaHit): ?>
            <div class="alert alert-warning d-flex align-items-center gap-3 mb-4" role="alert">
                <i class="bi bi-clock-history fs-4 flex-shrink-0" aria-hidden="true"></i>
                <div>
                    <h2 class="h6 fw-bold mb-0">SMTP Health: Cooldown Active</h2>
                    <small>Your last campaign hit a limit on <strong><?= date('M j, Y H:i', strtotime($lastQuotaHit)) ?></strong>.
                        Next healthy send recommended in <span class="fw-bold" id="globalCooldown">Calculating...</span></small>
                </div>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <p class="small text-body-secondary mb-4">Compose your message below or select a saved template to get started. The email will be sent to all registered users.</p>

                        <form action="<?= url_to('admin.campaign.send') ?>" method="post" id="campaignForm" class="vstack gap-3" novalidate>
                            <?= csrf_field() ?>

                            <?php if (!empty($drafts)): ?>
                                <div>
                                    <label for="campaignTemplate" class="form-label small fw-semibold">Load a Template</label>
                                    <div class="input-group">
                                        <select class="form-select focus-ring" id="campaignTemplate">
                                            <option selected disabled>Select a saved template...</option>
                                            <?php foreach ($drafts as $draft): ?>
                                                <option value="<?= esc($draft->id, 'attr') ?>" data-subject="<?= esc($draft->subject, 'attr') ?>" data-body="<?= esc($draft->body, 'attr') ?>">
                                                    <?= esc($draft->subject) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-outline-danger" type="button" id="deleteTemplateBtn" disabled>
                                            <i class="bi bi-trash me-1" aria-hidden="true"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="form-floating">
                                <input type="text" class="form-control focus-ring <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" id="subject" name="subject" placeholder="Email Subject" value="<?= esc(old('subject') ?? '', 'attr') ?>" required>
                                <label for="subject">Email Subject</label>
                                <div class="invalid-feedback"><?= esc($errors['subject'] ?? 'Please enter an email subject.') ?></div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control focus-ring <?= isset($errors['stop_at_count']) ? 'is-invalid' : '' ?>" id="stop_at_count" name="stop_at_count" placeholder="<?= esc((string) $totalUserCount, 'attr') ?>" value="<?= esc((string) $totalUserCount, 'attr') ?>">
                                        <label for="stop_at_count">Stop After (Quota Limit)</label>
                                        <div class="invalid-feedback"><?= esc($errors['stop_at_count'] ?? 'Invalid quota limit.') ?></div>
                                    </div>
                                    <small class="text-body-secondary d-block mt-1">
                                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i> <strong>Recipients:</strong> <?= esc((string) $totalUserCount) ?> total.
                                        Set this lower if you have a tight daily SMTP limit.
                                    </small>
                                </div>
                            </div>

                            <div>
                                <label for="message" class="form-label small fw-semibold">Message Body (HTML supported)</label>
                                <textarea class="form-control focus-ring <?= isset($errors['message']) ? 'is-invalid' : '' ?>" id="message" name="message" rows="10" placeholder="Your message here... You can use HTML tags like <strong>, <a>, etc." required><?= esc(old('message') ?? '') ?></textarea>
                                <div class="invalid-feedback"><?= esc($errors['message'] ?? 'Please enter a message body.') ?></div>
                            </div>

                            <div class="hstack gap-2 justify-content-end mt-2">
                                <button type="submit" id="saveTemplateSubmit" class="btn btn-outline-secondary" formaction="<?= url_to('admin.campaign.save') ?>">
                                    <i class="bi bi-save me-1" aria-hidden="true"></i> Save as Template
                                </button>
                                <button type="button" id="sendCampaignSubmit" class="btn btn-primary">
                                    <i class="bi bi-send-fill me-1" aria-hidden="true"></i> Send Campaign
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Campaign History Section -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-9">
                <h2 class="h5 fw-bold mb-3">Recent Campaigns</h2>
                <?php if (!empty($campaigns)): ?>
                    <div class="card bg-body-tertiary border shadow-sm">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4 fw-semibold">Subject</th>
                                        <th class="fw-semibold">Status</th>
                                        <th class="fw-semibold">Progress</th>
                                        <th class="text-end pe-4 fw-semibold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($campaigns as $c): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold text-truncate"><?= esc($c->subject) ?></td>
                                            <td>
                                                <?php
                                                $statusClass = match ($c->status ?? 'draft') {
                                                    'completed' => 'success',
                                                    'sending' => 'primary',
                                                    'pending' => 'warning',
                                                    default => 'secondary',
                                                };
                                                ?>
                                                <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>-emphasis border border-<?= $statusClass ?>-subtle rounded-pill">
                                                    <?= esc(ucfirst($c->status ?? 'draft')) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $total = ($c->total_recipients ?? 0) > 0 ? $c->total_recipients : 1;
                                                $sent = ($c->sent_count ?? 0) + ($c->error_count ?? 0);
                                                $percent = round(($sent / $total) * 100);
                                                ?>
                                                <?php if (($c->status ?? '') === 'completed'): ?>
                                                    <span class="text-success-emphasis small"><i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> Done</span>
                                                <?php else: ?>
                                                    <span class="small text-body-secondary fw-semibold"><?= esc((string) $percent) ?>%</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <?php if (in_array($c->status ?? '', ['pending', 'sending', 'paused'], true)): ?>
                                                        <a href="<?= url_to('admin.campaign.monitor', $c->id) ?>" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-play-fill me-1" aria-hidden="true"></i> Resume
                                                        </a>
                                                    <?php elseif (($c->status ?? '') === 'draft'): ?>
                                                        <span class="btn btn-sm btn-outline-secondary disabled" aria-disabled="true">Draft</span>
                                                    <?php else: ?>
                                                        <span class="text-body-secondary small">Completed</span>
                                                    <?php endif; ?>

                                                    <?php if (($c->error_count ?? 0) > 0): ?>
                                                        <a href="<?= url_to('admin.campaign.start_retry', $c->id) ?>" class="btn btn-sm btn-outline-danger" data-confirm-url="<?= url_to('admin.campaign.start_retry', $c->id) ?>" data-confirm-message="Retry failed recipients?">
                                                            <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i> Retry Failures
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (isset($pager)): ?>
                            <div class="card-footer bg-transparent border-top py-3 d-flex justify-content-center">
                                <?= $pager->links() ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="card bg-body-tertiary border shadow-sm text-center py-5">
                        <div class="card-body">
                            <i class="bi bi-inbox fs-1 d-block mb-3 text-body-secondary opacity-25" aria-hidden="true"></i>
                            <p class="mb-0 text-body-secondary">No campaigns found. Start one above!</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        const campaignForm = document.getElementById('campaignForm');
        const sendCampaignBtn = document.getElementById('sendCampaignSubmit');
        const templateSelect = document.getElementById('campaignTemplate');
        const subjectInput = document.getElementById('subject');
        const messageTextarea = document.getElementById('message');
        const deleteButton = document.getElementById('deleteTemplateBtn');

        if (sendCampaignBtn instanceof HTMLButtonElement && campaignForm instanceof HTMLFormElement) {
            sendCampaignBtn.addEventListener('click', () => {
                if (!campaignForm.checkValidity()) {
                    campaignForm.classList.add('was-validated');
                    return;
                }
                const confirmModalEl = document.getElementById('confirmActionModal');
                const confirmMsgEl = document.getElementById('confirmActionModalMessage');
                const confirmBtnEl = document.getElementById('confirmActionModalBtn');
                if (confirmModalEl instanceof HTMLElement && confirmMsgEl instanceof HTMLElement && confirmBtnEl instanceof HTMLButtonElement) {
                    confirmMsgEl.textContent = 'Are you sure you want to send this campaign to all users?';
                    const modal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
                    confirmBtnEl.addEventListener('click', () => {
                        modal.hide();
                        campaignForm.submit();
                    }, { once: true });
                    modal.show();
                }
            });
        }

        if (templateSelect instanceof HTMLSelectElement && deleteButton instanceof HTMLButtonElement) {
            templateSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                deleteButton.disabled = (this.value === '' || selectedOption.disabled);
                if (selectedOption && !selectedOption.disabled) {
                    const subject = selectedOption.getAttribute('data-subject');
                    const body = selectedOption.getAttribute('data-body');
                    if (subject && subjectInput instanceof HTMLInputElement) subjectInput.value = subject;
                    if (body && messageTextarea instanceof HTMLTextAreaElement) messageTextarea.value = body;
                }
            });

            deleteButton.addEventListener('click', () => {
                const selectedOption = templateSelect.options[templateSelect.selectedIndex];
                if (!selectedOption || selectedOption.disabled) return;
                const campaignId = selectedOption.value;
                const campaignSubject = selectedOption.getAttribute('data-subject') || '';

                const confirmModalEl = document.getElementById('confirmActionModal');
                const confirmMsgEl = document.getElementById('confirmActionModalMessage');
                const confirmBtnEl = document.getElementById('confirmActionModalBtn');
                if (confirmModalEl instanceof HTMLElement && confirmMsgEl instanceof HTMLElement && confirmBtnEl instanceof HTMLButtonElement) {
                    confirmMsgEl.textContent = `Are you sure you want to delete the template: "${campaignSubject}"? This action cannot be undone.`;
                    const modal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
                    confirmBtnEl.addEventListener('click', () => {
                        modal.hide();
                        const tempForm = document.createElement('form');
                        tempForm.method = 'POST';
                        tempForm.action = `<?= rtrim(route_to('admin.campaign.delete', 0), '0') ?>${campaignId}`;
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '<?= esc(csrf_token(), 'js') ?>';
                        csrfInput.value = window.getCSRFToken();
                        tempForm.appendChild(csrfInput);
                        document.body.appendChild(tempForm);
                        tempForm.submit();
                    }, { once: true });
                    modal.show();
                }
            });
        }

        const lastQuotaHit = '<?= esc($lastQuotaHit ?? '', 'js') ?>';
        if (lastQuotaHit) {
            const cooldownEl = document.getElementById('globalCooldown');
            const hitTime = new Date(lastQuotaHit).getTime();
            const updateGlobalTimer = () => {
                if (!(cooldownEl instanceof HTMLElement)) return;
                const diff = (hitTime + (24 * 60 * 60 * 1000)) - Date.now();
                if (diff <= 0) {
                    cooldownEl.textContent = 'Healthy Now';
                    cooldownEl.className = 'fw-bold text-success-emphasis';
                } else {
                    const hours = Math.floor(diff / (1000 * 60 * 60));
                    const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    cooldownEl.textContent = `${hours}h ${mins}m`;
                }
            };
            window.setInterval(updateGlobalTimer, 60000);
            updateGlobalTimer();
        }
    });
</script>
<?= $this->endSection() ?>
