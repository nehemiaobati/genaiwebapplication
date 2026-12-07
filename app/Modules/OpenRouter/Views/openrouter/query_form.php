<?= $this->extend('layouts/default') ?>

<?= $this->section('minimal_chrome') ?>1<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/highlight/styles/atom-one-dark.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="position-fixed top-0 bottom-0 start-0 end-0 d-flex overflow-hidden bg-body">
    <!-- Main Studio Column -->
    <div class="d-flex flex-column flex-grow-1 min-w-0 h-100">
        <!-- Studio Header -->
        <header class="d-flex align-items-center justify-content-between gap-2 px-3 py-2 border-bottom bg-body flex-shrink-0">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <a href="<?= url_to('home') ?>" class="d-flex align-items-center gap-2 text-decoration-none text-body min-w-0">
                    <i class="bi bi-diagram-3-fill text-primary fs-4 flex-shrink-0" aria-hidden="true"></i>
                    <h1 class="h5 fw-bold mb-0 text-truncate">OpenRouter Studio</h1>
                </a>
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill d-none d-md-inline-block flex-shrink-0">
                    <?= esc($currentModel ?? 'Auto') ?>
                </span>
            </div>

            <div class="hstack gap-2 flex-shrink-0">
                <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center" data-theme-toggle aria-pressed="false" aria-label="Toggle color theme" data-bs-toggle="tooltip" data-bs-title="Toggle color theme">
                    <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 text-nowrap d-lg-none" id="sidebarToggleBtn" data-bs-toggle="offcanvas" data-bs-target="#orSidebar" aria-controls="orSidebar" aria-label="Open settings">
                    <i class="bi bi-layout-sidebar-reverse" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Settings</span>
                </button>
            </div>
        </header>

        <!-- Chat / Response Area -->
        <div class="flex-grow-1 overflow-auto p-3 p-md-4" id="response-area-wrapper">
            <div id="flash-messages-container"><?= view('App\Views\partials\flash_messages') ?></div>

            <?php if ($result = session()->getFlashdata('result')): ?>
                <article class="card bg-body-tertiary border shadow-sm" id="results-card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="bi bi-stars me-2" aria-hidden="true"></i>Studio Output</span>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-light" id="copyFullResponseBtn" data-format="text">
                                <i class="bi bi-clipboard me-1" aria-hidden="true"></i> Copy
                            </button>
                            <button type="button" class="btn btn-sm btn-light dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More export options">
                                <span class="visually-hidden">Toggle</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg">
                                <li><h6 class="dropdown-header"><i class="bi bi-clipboard me-1" aria-hidden="true"></i> Copy As</h6></li>
                                <li><a class="dropdown-item copy-format-action" href="#" data-format="text">Plain Text</a></li>
                                <li><a class="dropdown-item copy-format-action" href="#" data-format="markdown">Markdown</a></li>
                                <li><a class="dropdown-item copy-format-action" href="#" data-format="html">HTML</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><h6 class="dropdown-header"><i class="bi bi-download me-1" aria-hidden="true"></i> Export As</h6></li>
                                <li><a class="dropdown-item download-action" href="#" data-format="pdf">PDF Document</a></li>
                                <li><a class="dropdown-item download-action" href="#" data-format="docx">Word Document</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body bg-body" id="ai-response-body"><?= $result ?></div>
                    <textarea id="raw-response" name="raw_response" class="d-none"><?= esc(session()->getFlashdata('raw_result')) ?></textarea>
                    <div class="card-footer bg-body border-top text-center py-2">
                        <div class="small text-body-secondary">
                            <i class="bi bi-cpu me-1" aria-hidden="true"></i> Generated by OpenRouter &middot; <?= esc($currentModel ?? '') ?>
                        </div>
                        <div class="small text-body-secondary opacity-75">AI may make mistakes. Verify important information.</div>
                    </div>
                </article>
            <?php else: ?>
                <div class="text-center text-body-secondary mt-5 pt-5" id="empty-state">
                    <div class="display-4 text-primary mb-3"><i class="bi bi-cpu" aria-hidden="true"></i></div>
                    <h2 class="h5 fw-bold text-body mb-1">Start Creating</h2>
                    <p class="small mb-0">Access hundreds of models via OpenRouter. Enter your prompt below.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Prompt Input Area -->
        <div class="border-top bg-body p-3">
            <form id="openrouterForm" action="<?= url_to('openrouter.generate') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- Segmented Mode Tabs -->
                <ul class="nav nav-pills bg-body-tertiary p-1 rounded-pill d-inline-flex mb-2" id="generationTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link active rounded-pill py-1 px-3" data-bs-toggle="tab" data-type="text" role="tab">
                            <i class="bi bi-chat-text me-1" aria-hidden="true"></i> Text
                        </button>
                    </li>
                </ul>

                <div id="upload-list-wrapper" class="d-flex flex-wrap gap-2 mb-2"></div>
                <div id="uploaded-files-container"></div>

                <div class="d-flex align-items-end gap-2 bg-body-tertiary p-2 rounded-4 border">
                    <div id="mediaUploadArea" class="flex-shrink-0">
                        <input type="file" id="media-input-trigger" multiple class="d-none">
                        <label for="media-input-trigger" class="btn btn-outline-secondary btn-sm border-0" aria-label="Attach context files" data-bs-toggle="tooltip" data-bs-title="Attach context files">
                            <i class="bi bi-paperclip fs-5" aria-hidden="true"></i>
                        </label>
                    </div>

                    <div class="flex-grow-1 min-w-0">
                        <textarea id="prompt" name="prompt" class="form-control border-0 bg-transparent shadow-none" placeholder="Message OpenRouter..." rows="1"><?= esc(old('prompt') ?? '') ?></textarea>
                    </div>

                    <div class="hstack gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm border-0" data-bs-toggle="modal" data-bs-target="#savePromptModal" aria-label="Save prompt" data-bs-title="Save Prompt">
                            <i class="bi bi-bookmark-plus fs-5" aria-hidden="true"></i>
                        </button>
                        <button type="submit" id="generateBtn" class="btn btn-primary rounded-pill px-3 py-2" aria-label="Generate" data-bs-toggle="tooltip" data-bs-title="Generate">
                            <i class="bi bi-arrow-up text-white" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Sidebar (Settings & History) -->
    <aside class="offcanvas-lg offcanvas-end col-lg-4 col-xl-3 border-start bg-body-tertiary p-3 d-flex flex-column h-100 overflow-hidden flex-shrink-0" tabindex="-1" id="orSidebar" aria-label="Studio settings and history">
        <div class="d-flex align-items-center gap-2 mb-3">
            <ul class="nav nav-pills bg-body p-1 rounded-pill d-inline-flex nav-fill flex-grow-1 small" id="sidebarTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill py-1" id="config-tab" data-bs-toggle="tab" data-bs-target="#config-pane" type="button" role="tab">
                        <i class="bi bi-sliders me-1" aria-hidden="true"></i> Config
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill py-1" id="memory-tab" data-bs-toggle="tab" data-bs-target="#memory-pane" type="button" role="tab">
                        <i class="bi bi-activity me-1" aria-hidden="true"></i> History
                    </button>
                </li>
            </ul>
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#orSidebar" aria-label="Close sidebar"></button>
        </div>

        <div class="tab-content flex-grow-1 overflow-auto">
            <!-- Configuration Pane -->
            <div class="tab-pane fade show active" id="config-pane" role="tabpanel">
                <div class="vstack gap-3 mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input setting-toggle" type="checkbox" id="assistantMode" data-key="assistant_mode_enabled" <?= $assistant_mode_enabled ? 'checked' : '' ?>>
                        <label class="form-check-label fw-medium" for="assistantMode">Conversational Memory</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input setting-toggle" type="checkbox" id="streamOutput" data-key="stream_output_enabled" <?= ($stream_output_enabled ?? false) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-medium" for="streamOutput">Stream Responses</label>
                    </div>
                </div>

                <hr>

                <h2 class="h6 fw-semibold border-bottom pb-2 mb-3 text-body-secondary">
                    <i class="bi bi-cpu me-2" aria-hidden="true"></i>Model Selection
                </h2>
                <div class="mb-4 form-floating">
                    <select class="form-select focus-ring setting-toggle" id="openrouter_model" name="openrouter_model" data-key="openrouter_model">
                        <?php foreach ($recommendedModels as $id => $name): ?>
                            <option value="<?= esc($id, 'attr') ?>" <?= $id === $currentModel ? 'selected' : '' ?>>
                                <?= esc($name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="openrouter_model">Active AI Model</label>
                </div>

                <hr>

                <label for="savedPrompts" class="form-label small fw-bold text-uppercase text-body-secondary">Saved Prompts</label>
                <div id="saved-prompts-wrapper" class="mb-4">
                    <div class="input-group input-group-sm <?= empty($prompts) ? 'd-none' : '' ?>" id="savedPromptsContainer">
                        <select class="form-select" id="savedPrompts">
                            <option value="" disabled selected>Select...</option>
                            <?php if (!empty($prompts)): ?>
                                <?php foreach ($prompts as $p): ?>
                                    <option value="<?= esc($p->prompt_text, 'attr') ?>" data-id="<?= $p->id ?>"><?= esc($p->title) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <button class="btn btn-outline-secondary" type="button" id="usePromptBtn">Load</button>
                        <button class="btn btn-outline-danger" type="button" id="deletePromptBtn" disabled aria-label="Delete selected prompt" data-bs-toggle="tooltip" data-bs-title="Delete Prompt">
                            <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div id="no-prompts-alert" class="bg-body border rounded p-3 small text-body-secondary <?= !empty($prompts) ? 'd-none' : '' ?>">
                        No saved prompts yet.
                    </div>
                </div>

                <hr>

                <form id="clearHistoryForm" action="<?= url_to('openrouter.memory.clear') ?>" method="post" data-confirm-message="Clear all conversation history?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-trash me-1" aria-hidden="true"></i> Clear History
                    </button>
                </form>

                <div class="mt-4 pt-3 text-center">
                    <small class="text-body-secondary">AFRIKENKID OpenRouter Studio</small>
                </div>
            </div>

            <!-- Memory Stream Pane -->
            <div class="tab-pane fade" id="memory-pane" role="tabpanel">
                <div id="memory-loading" class="text-center py-4 d-none">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                </div>
                <div id="history-list" class="vstack gap-2 pb-4">
                    <div class="text-center text-body-secondary small mt-5">
                        <i class="bi bi-clock-history fs-4 mb-2 d-block" aria-hidden="true"></i>
                        Select History to load.
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>

<!-- Hidden Support Forms -->
<form id="downloadForm" method="post" action="<?= url_to('openrouter.download_document') ?>" target="_blank" class="d-none">
    <?= csrf_field() ?>
    <input type="hidden" name="raw_response" id="dl_raw">
    <input type="hidden" name="format" id="dl_format">
</form>

<!-- Save Prompt Modal -->
<div class="modal fade" id="savePromptModal" tabindex="-1" aria-labelledby="savePromptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= url_to('openrouter.prompts.add') ?>" method="post" class="modal-content bg-body border shadow-lg" id="savePromptForm">
            <?= csrf_field() ?>
            <div class="modal-header border-bottom">
                <h2 class="h5 modal-title fw-bold" id="savePromptModalLabel">Save Prompt</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body vstack gap-3">
                <div class="form-floating">
                    <input type="text" id="savePromptTitle" name="title" class="form-control focus-ring" placeholder="Prompt Title" required>
                    <label for="savePromptTitle">Title</label>
                </div>
                <div>
                    <label for="modalPromptText" class="form-label fw-medium">Content</label>
                    <textarea name="prompt_text" id="modalPromptText" class="form-control focus-ring" rows="5" required></textarea>
                </div>
            </div>
            <div class="modal-footer border-top hstack gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Template</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/highlight/highlight.js') ?>"></script>
<script src="<?= base_url('assets/tinymce/tinymce.min.js') ?>"></script>
<script src="<?= base_url('assets/marked/marked.min.js') ?>"></script>
<script defer>
    'use strict';

    const APP_CONFIG = {
        csrfName: '<?= esc(csrf_token(), 'js') ?>',
        limits: {
            maxFileSize: <?= (int) $maxFileSize ?>,
            maxFiles: <?= (int) $maxFiles ?>,
            supportedTypes: <?= $supportedMimeTypes ?>
        },
        endpoints: {
            upload: '<?= url_to('openrouter.upload_media') ?>',
            deleteMedia: '<?= url_to('openrouter.delete_media') ?>',
            settings: '<?= url_to('openrouter.update_setting') ?>',
            deletePromptBase: '<?= url_to('openrouter.prompts.delete', 0) ?>'.slice(0, -1),
            stream: '<?= url_to('openrouter.stream') ?>',
            generate: '<?= url_to('openrouter.generate') ?>',
            history: '<?= url_to('openrouter.history.fetch') ?>',
            deleteHistory: '<?= url_to('openrouter.history.delete') ?>',
            clearHistory: '<?= url_to('openrouter.memory.clear') ?>',
            updateSetting: '<?= url_to('openrouter.update_setting') ?>'
        },
        localization: {
            currency: '<?= esc($currency_symbol ?? 'KSH', 'js') ?>'
        }
    };

    class ViewRenderer {
        static createEl(tag, className = '', text = null) {
            const el = document.createElement(tag);
            if (className) el.className = className;
            if (text !== null) el.textContent = String(text);
            return el;
        }

        static renderResultCard(title = 'OpenRouter Output') {
            const card = this.createEl('article', 'card bg-body-tertiary border shadow-sm');
            card.id = 'results-card';

            const header = this.createEl('div', 'card-header bg-primary text-white d-flex justify-content-between align-items-center');
            const titleSpan = this.createEl('span', 'fw-bold');
            const starIcon = this.createEl('i', 'bi bi-stars me-2');
            starIcon.setAttribute('aria-hidden', 'true');
            titleSpan.append(starIcon, document.createTextNode(title));

            const group = this.createEl('div', 'btn-group');
            group.setAttribute('role', 'group');

            const copyBtn = this.createEl('button', 'btn btn-sm btn-light', ' Copy');
            copyBtn.type = 'button';
            copyBtn.id = 'copyFullResponseBtn';
            copyBtn.dataset.format = 'text';
            const clipIcon = this.createEl('i', 'bi bi-clipboard me-1');
            clipIcon.setAttribute('aria-hidden', 'true');
            copyBtn.prepend(clipIcon);

            const splitBtn = this.createEl('button', 'btn btn-sm btn-light dropdown-toggle dropdown-toggle-split');
            splitBtn.type = 'button';
            splitBtn.setAttribute('data-bs-toggle', 'dropdown');
            splitBtn.setAttribute('aria-expanded', 'false');
            splitBtn.appendChild(this.createEl('span', 'visually-hidden', 'Toggle'));

            const menu = this.createEl('ul', 'dropdown-menu dropdown-menu-end shadow-lg');
            const addHeader = (t, ic) => {
                const li = document.createElement('li');
                const h6 = this.createEl('h6', 'dropdown-header');
                const i = this.createEl('i', `${ic} me-1`);
                i.setAttribute('aria-hidden', 'true');
                h6.append(i, document.createTextNode(t));
                li.appendChild(h6);
                menu.appendChild(li);
            };
            const addItem = (t, cls, fmt) => {
                const li = document.createElement('li');
                const a = this.createEl('a', `dropdown-item ${cls}`, t);
                a.href = '#';
                a.dataset.format = fmt;
                li.appendChild(a);
                menu.appendChild(li);
            };

            addHeader('Copy As', 'bi bi-clipboard');
            addItem('Plain Text', 'copy-format-action', 'text');
            addItem('Markdown', 'copy-format-action', 'markdown');
            addItem('HTML', 'copy-format-action', 'html');
            const divLi = document.createElement('li');
            divLi.appendChild(this.createEl('hr', 'dropdown-divider'));
            menu.appendChild(divLi);
            addHeader('Export As', 'bi bi-download');
            addItem('PDF Document', 'download-action', 'pdf');
            addItem('Word Document', 'download-action', 'docx');

            group.append(copyBtn, splitBtn, menu);
            header.append(titleSpan, group);

            const body = this.createEl('div', 'card-body bg-body');
            body.id = 'ai-response-body';
            const raw = this.createEl('textarea', 'd-none');
            raw.id = 'raw-response';

            const footer = this.createEl('div', 'card-footer bg-body border-top text-center py-2');
            footer.appendChild(this.createEl('small', 'text-body-secondary fw-medium d-block', 'Generated by OpenRouter AI'));

            card.append(header, body, raw, footer);
            return card;
        }

        static renderFileChip(file, id) {
            const chip = this.createEl('div', 'file-chip badge bg-body-tertiary text-body border d-inline-flex align-items-center gap-2 px-2 py-1');
            chip.id = `chip-${id}`;
            chip.title = file.name;

            const spinner = this.createEl('span', 'progress-ring spinner-border spinner-border-sm text-primary');
            spinner.setAttribute('role', 'status');
            spinner.setAttribute('aria-hidden', 'true');

            const nameSpan = this.createEl('span', 'file-name text-truncate', file.name);
            const closeBtn = this.createEl('button', 'btn-close remove-btn disabled');
            closeBtn.type = 'button';
            closeBtn.dataset.id = id;
            closeBtn.setAttribute('aria-label', 'Remove attachment');

            chip.append(spinner, nameSpan, closeBtn);
            return chip;
        }

        static renderFlashMessage(msg, type = 'danger') {
            const alert = this.createEl('div', `alert alert-${type} alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm`);
            alert.setAttribute('role', 'alert');

            const iconClass = type === 'success' ? 'bi-check-circle-fill' : type === 'danger' ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill';
            const icon = this.createEl('i', `bi ${iconClass} flex-shrink-0`);
            icon.setAttribute('aria-hidden', 'true');

            const text = this.createEl('div', 'flex-grow-1', msg);
            const closeBtn = this.createEl('button', 'btn-close');
            closeBtn.type = 'button';
            closeBtn.setAttribute('data-bs-dismiss', 'alert');
            closeBtn.setAttribute('aria-label', 'Close');

            alert.append(icon, text, closeBtn);
            return alert;
        }

        static renderTextSkeleton() {
            const wrap = this.createEl('div', 'p-3 loading-skeleton vstack gap-2');
            const status = this.createEl('div', 'd-flex align-items-center text-primary gap-2');
            const spinner = this.createEl('div', 'spinner-grow spinner-grow-sm');
            spinner.setAttribute('role', 'status');
            const label = this.createEl('span', 'fst-italic fw-medium small', 'Synthesizing response...');
            status.append(spinner, label);

            const glow = this.createEl('div', 'placeholder-glow vstack gap-2');
            glow.append(
                this.createEl('span', 'placeholder col-8 rounded'),
                this.createEl('span', 'placeholder col-6 rounded'),
                this.createEl('span', 'placeholder col-11 rounded')
            );
            wrap.append(status, glow);
            return wrap;
        }

        static renderThinkingBlock() {
            const details = this.createEl('details', 'thinking-block mb-3 p-2 rounded border bg-body-tertiary');
            details.open = true;
            const summary = this.createEl('summary', 'text-body-secondary fw-semibold small', 'Thinking Process');
            const content = this.createEl('div', 'mt-2 text-body-secondary small fst-italic thinking-content');
            details.append(summary, content);
            return details;
        }

        static renderHistoryHeader(date) {
            return this.createEl('div', 'memory-date-header small fw-semibold text-body-secondary mt-3 mb-1 px-2 py-1 bg-body rounded border', date);
        }

        static renderHistoryItem(item) {
            const el = this.createEl('article', 'memory-item p-3 rounded border bg-body shadow-sm');
            el.dataset.id = item.unique_id || item.id;
            el.setAttribute('role', 'button');

            const topRow = this.createEl('div', 'hstack gap-2 align-items-start justify-content-between mb-1');
            const userInput = this.createEl('div', 'text-truncate fw-medium small flex-grow-1', item.user_input || item.user_input_raw || '');
            userInput.title = item.user_input || item.user_input_raw || '';

            const delBtn = this.createEl('button', 'btn btn-outline-danger btn-sm border-0 p-1 delete-memory-btn flex-shrink-0');
            delBtn.type = 'button';
            delBtn.dataset.id = item.unique_id || item.id;
            delBtn.setAttribute('aria-label', 'Forget interaction');
            delBtn.setAttribute('data-bs-toggle', 'tooltip');
            delBtn.setAttribute('data-bs-title', 'Forget');
            const trashIcon = this.createEl('i', 'bi bi-trash');
            trashIcon.setAttribute('aria-hidden', 'true');
            delBtn.appendChild(trashIcon);

            topRow.append(userInput, delBtn);
            el.appendChild(topRow);

            if (Array.isArray(item.context_files) && item.context_files.length > 0) {
                const badgesWrap = this.createEl('div', 'd-flex flex-wrap gap-1 mb-1');
                item.context_files.forEach((file) => {
                    const b = this.createEl('span', 'badge bg-body-secondary text-body-secondary border text-truncate');
                    const clip = this.createEl('i', 'bi bi-paperclip me-1');
                    clip.setAttribute('aria-hidden', 'true');
                    b.append(clip, document.createTextNode(String(file)));
                    badgesWrap.appendChild(b);
                });
                el.appendChild(badgesWrap);
            }

            el.appendChild(this.createEl('div', 'text-body-secondary text-truncate small', item.ai_output || item.ai_output_raw || ''));
            return el;
        }

        static renderLoadMoreButton() {
            const div = this.createEl('div', 'text-center py-2');
            const btn = this.createEl('button', 'btn btn-sm btn-outline-secondary load-more-btn', 'Load More');
            btn.type = 'button';
            div.appendChild(btn);
            return div;
        }

        static renderEmptyHistory() {
            return this.createEl('div', 'text-center text-body-secondary mt-5 small', 'No interaction history yet.');
        }

        static renderErrorHistory() {
            return this.createEl('div', 'text-center text-danger mt-4 small', 'Failed to load history.');
        }
    }

    class RequestQueue {
        constructor() {
            this.queue = [];
            this.processing = false;
        }

        async enqueue(fn) {
            return new Promise((resolve, reject) => {
                this.queue.push({ fn, resolve, reject });
                if (!this.processing) this.process();
            });
        }

        async process() {
            if (this.queue.length === 0) {
                this.processing = false;
                return;
            }
            this.processing = true;
            const { fn, resolve, reject } = this.queue.shift();
            try {
                resolve(await fn());
            } catch (e) {
                reject(e);
            }
            this.process();
        }
    }

    class OpenRouterApp {
        constructor() {
            this.requestQueue = new RequestQueue();
            this.ui = new UIManager(this);
            this.uploader = new MediaUploader(this);
            this.prompts = new PromptManager(this);
            this.history = new HistoryManager(this);
            this.streamer = new StreamHandler(this);
            this.interaction = new InteractionHandler(this);
        }

        init() {
            if (typeof marked !== 'undefined') {
                marked.use({ breaks: true, gfm: true });
            }
            this.ui.init();
            this.uploader.init();
            this.prompts.init();
            this.history.init();
            this.interaction.init();
            window.openrouterApp = this;
        }

        refreshCsrf(hash) {
            if (typeof hash === 'string' && hash !== '') {
                window.updateCSRFToken(hash);
            }
        }

        async sendAjax(url, data = null) {
            return this.requestQueue.enqueue(async () => {
                const formData = data instanceof FormData ? data : new FormData();
                if (!formData.has(APP_CONFIG.csrfName)) {
                    formData.append(APP_CONFIG.csrfName, window.getCSRFToken());
                }

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': window.getCSRFToken()
                        }
                    });
                    return await this._handleAjaxResponse(res);
                } catch (e) {
                    console.error('AJAX Failure:', e);
                    if (e instanceof Error && (e.message.indexOf('HTTP Error') === 0 || e.message === 'Failed to fetch')) {
                        this.ui.showToast('Communication error.');
                    }
                    throw e;
                }
            });
        }

        async _handleAjaxResponse(res) {
            const contentType = res.headers.get('content-type') || '';
            let json = null;
            if (contentType.includes('application/json')) {
                json = await res.json();
            }

            if (json) {
                const token = json.csrf_token || json.token || res.headers.get('X-CSRF-TOKEN');
                if (token) this.refreshCsrf(token);
            }

            if (!res.ok) {
                if (res.status === 403) {
                    if (json?.redirect) {
                        window.location.href = json.redirect;
                        throw new Error('Redirecting...');
                    }
                    this.ui.showToast('Session updated or expired. Reloading...');
                    window.setTimeout(() => window.location.reload(), 2000);
                    throw new Error('Session mismatch. Reloading page...');
                }
                if (json?.redirect) {
                    window.location.href = json.redirect;
                    throw new Error('Redirecting...');
                }
                throw new Error(json?.message || json?.error || `HTTP Error: ${res.status}`);
            }

            if (!json) throw new Error('Empty response from server');
            if (typeof json.status !== 'undefined' && json.status === 'error') {
                if (json.redirect) {
                    window.location.href = json.redirect;
                    throw new Error('Redirecting...');
                }
                throw new Error(json.message || 'Unknown error occurred');
            }
            return json;
        }
    }

    class UIManager {
        constructor(app) {
            this.app = app;
            this.els = {
                generateBtn: document.getElementById('generateBtn'),
                sidebar: document.getElementById('orSidebar'),
                responseArea: document.getElementById('response-area-wrapper'),
                flashContainer: document.getElementById('flash-messages-container'),
                prompt: document.getElementById('prompt'),
                form: document.getElementById('openrouterForm'),
                streamCheck: document.getElementById('streamOutput')
            };
        }

        init() {
            this.setupResponsiveSidebar();
            this.setupSettingsToggles();
            this.initTinyMCE();
            this.enableCodeFeatures();
            this.setupDownloads();
        }

        setupResponsiveSidebar() {
            // Responsive offcanvas-lg handles mobile/desktop layout natively
        }

        initTinyMCE() {
            if (typeof tinymce === 'undefined') return;
            tinymce.init({
                selector: '#prompt',
                placeholder: 'Message OpenRouter...',
                menubar: false,
                statusbar: false,
                toolbar: false,
                license_key: 'gpl',
                plugins: 'autoresize',
                autoresize_bottom_margin: 0,
                min_height: 40,
                max_height: 120,
                highlight_on_focus: false,
                content_style: 'body { outline: none !important; }',
                setup: (editor) => {
                    editor.on('keydown', (e) => {
                        if (e.key === 'Enter' && !e.shiftKey) {
                            e.preventDefault();
                            if (editor.getContent().trim()) {
                                editor.save();
                                document.getElementById('openrouterForm')?.requestSubmit();
                            }
                        }
                    });
                }
            });
        }

        showToast(msg) {
            window.showFeedbackToast(msg);
        }

        showStatus(msg, type = 'success') {
            if (this.els.flashContainer instanceof HTMLElement) {
                this.els.flashContainer.replaceChildren(ViewRenderer.renderFlashMessage(msg, type));
                if (type === 'success') {
                    window.setTimeout(() => {
                        const alert = this.els.flashContainer?.querySelector('.alert');
                        if (alert) bootstrap.Alert.getOrCreateInstance(alert).close();
                    }, 5000);
                }
            }
        }

        setError(msg) {
            if (this.els.flashContainer instanceof HTMLElement) {
                this.els.flashContainer.replaceChildren(ViewRenderer.renderFlashMessage(msg, 'danger'));
            }
            document.getElementById('ai-response-body')?.querySelector('.loading-skeleton')?.remove();
            document.querySelectorAll('.memory-item[data-id^="pending-"]').forEach((el) => el.remove());
        }

        setLoading(isLoading) {
            const btn = this.els.generateBtn;
            if (!(btn instanceof HTMLButtonElement)) return;
            if (isLoading) {
                btn.disabled = true;
                const spinner = document.createElement('span');
                spinner.className = 'spinner-border spinner-border-sm text-white';
                spinner.setAttribute('role', 'status');
                spinner.setAttribute('aria-hidden', 'true');
                btn.replaceChildren(spinner);
            } else {
                btn.disabled = false;
                const icon = document.createElement('i');
                icon.className = 'bi bi-arrow-up text-white';
                icon.setAttribute('aria-hidden', 'true');
                btn.replaceChildren(icon);
            }
        }

        enableCodeFeatures() {
            if (typeof hljs !== 'undefined') hljs.highlightAll();
            document.querySelectorAll('pre code').forEach((block) => {
                if (!block.parentElement || block.parentElement.querySelector('.copy-code-btn')) return;
                block.parentElement.classList.add('position-relative');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn btn-sm btn-outline-secondary copy-code-btn position-absolute top-0 end-0 m-2';
                btn.setAttribute('aria-label', 'Copy code');
                const clip = document.createElement('i');
                clip.className = 'bi bi-clipboard';
                clip.setAttribute('aria-hidden', 'true');
                btn.replaceChildren(clip);

                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    navigator.clipboard.writeText(block.textContent || '').then(() => {
                        const check = document.createElement('i');
                        check.className = 'bi bi-check-lg text-success';
                        check.setAttribute('aria-hidden', 'true');
                        btn.replaceChildren(check);
                        window.setTimeout(() => btn.replaceChildren(clip.cloneNode(true)), 2000);
                    }).catch((err) => {
                        console.error('Copy code failed:', err);
                        this.showToast('Failed to copy code.');
                    });
                });
                block.parentElement.appendChild(btn);
            });
        }

        setupDownloads() {
            document.querySelectorAll('.download-action').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const raw = document.getElementById('raw-response');
                    const dlRaw = document.getElementById('dl_raw');
                    const dlFmt = document.getElementById('dl_format');
                    const dlForm = document.getElementById('downloadForm');
                    if (raw instanceof HTMLTextAreaElement && dlRaw instanceof HTMLInputElement && dlFmt instanceof HTMLInputElement && dlForm instanceof HTMLFormElement) {
                        dlRaw.value = raw.value;
                        dlFmt.value = e.currentTarget.dataset.format || 'pdf';
                        dlForm.submit();
                    }
                });
            });
            const mainCopyBtn = document.getElementById('copyFullResponseBtn');
            if (mainCopyBtn instanceof HTMLButtonElement) {
                mainCopyBtn.addEventListener('click', () => this.copyContent('text', mainCopyBtn));
                document.querySelectorAll('.copy-format-action').forEach((btn) => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.copyContent(e.currentTarget.dataset.format || 'text', mainCopyBtn);
                    });
                });
            }
        }

        copyContent(format, btn) {
            const raw = document.getElementById('raw-response');
            const body = document.getElementById('ai-response-body');
            if (!(raw instanceof HTMLTextAreaElement) || !(body instanceof HTMLElement)) return;
            const content = format === 'markdown' ? raw.value : (format === 'html' ? body.innerHTML : body.innerText);
            if (!content.trim()) {
                this.showStatus('Nothing to copy.', 'warning');
                return;
            }
            navigator.clipboard.writeText(content).then(() => {
                this.showStatus('Copied!', 'success');
                if (btn instanceof HTMLButtonElement) {
                    const original = Array.from(btn.childNodes).map((n) => n.cloneNode(true));
                    const check = document.createElement('i');
                    check.className = 'bi bi-check-lg me-1';
                    check.setAttribute('aria-hidden', 'true');
                    btn.replaceChildren(check, document.createTextNode('Copied'));
                    window.setTimeout(() => btn.replaceChildren(...original), 2000);
                }
            }).catch((err) => {
                console.error('Copy failed:', err);
                this.showStatus('Clipboard permission denied.', 'danger');
            });
        }

        setupSettingsToggles() {
            const updateSetting = async (key, value) => {
                const fd = new FormData();
                fd.append('setting_key', key);
                if (key === 'openrouter_model') {
                    fd.append('model_id', value);
                } else {
                    fd.append('enabled', value ? 'true' : 'false');
                }
                try {
                    const res = await this.app.sendAjax(APP_CONFIG.endpoints.updateSetting, fd);
                    if (res.status && res.status !== 'success') {
                        this.showStatus('Config update failed.', 'danger');
                    }
                } catch (e) {
                    console.error('Config save error:', e);
                    this.showStatus('Config error.', 'danger');
                }
            };

            document.querySelectorAll('.setting-toggle[type="checkbox"]').forEach((t) => {
                t.addEventListener('change', (e) => {
                    const input = e.currentTarget;
                    if (input instanceof HTMLInputElement) {
                        updateSetting(input.dataset.key || '', input.checked);
                    }
                });
            });

            document.getElementById('openrouter_model')?.addEventListener('change', (e) => {
                const sel = e.currentTarget;
                if (sel instanceof HTMLSelectElement) {
                    updateSetting('openrouter_model', sel.value);
                }
            });
        }

        ensureResultCard() {
            if (document.getElementById('results-card') && document.getElementById('ai-response-body')) return;
            document.getElementById('results-card')?.remove();
            document.getElementById('empty-state')?.remove();
            this.els.responseArea?.appendChild(ViewRenderer.renderResultCard('OpenRouter Output'));
            this.setupDownloads();
        }

        scrollToBottom() {
            window.setTimeout(() => document.getElementById('results-card')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' }), 100);
        }

        showServerFlash(html) {
            if (this.els.flashContainer instanceof HTMLElement) {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                this.els.flashContainer.replaceChildren(...Array.from(doc.body.childNodes));
            }
        }
    }

    class InteractionHandler {
        constructor(app) {
            this.app = app;
            this.isSubmitting = false;
            this.currentContextFiles = [];
        }

        init() {
            this.app.ui.els.form?.addEventListener('submit', (e) => this.handleSubmit(e));
        }

        async handleSubmit(e) {
            e.preventDefault();
            if (this.isSubmitting) return;
            this.isSubmitting = true;
            if (typeof tinymce !== 'undefined') tinymce.triggerSave();
            const prompt = this.app.ui.els.prompt?.value.trim() || '';
            if (!prompt) {
                this.isSubmitting = false;
                this.app.ui.showToast('Please enter a prompt.');
                return;
            }

            this.currentContextFiles = Array.from(document.querySelectorAll('.file-chip .file-name')).map((el) => el.textContent || '');
            this.app.ui.setLoading(true);
            const fd = new FormData(this.app.ui.els.form);
            const modelSelector = document.getElementById('openrouter_model');
            if (modelSelector instanceof HTMLSelectElement) {
                fd.append('model', modelSelector.value);
            }

            this.app.ui.ensureResultCard();
            const bodyEl = document.getElementById('ai-response-body');
            if (bodyEl instanceof HTMLElement) {
                bodyEl.replaceChildren(ViewRenderer.renderTextSkeleton());
            }
            this.app.history.addItem({
                id: 'pending-' + Date.now(),
                timestamp: new Date().toISOString(),
                user_input: prompt,
                context_files: this.currentContextFiles
            }, '');
            this.app.ui.scrollToBottom();

            try {
                if (this.app.ui.els.streamCheck?.checked) {
                    await this.app.streamer.start(fd, this.currentContextFiles);
                } else {
                    await this.generateText(fd);
                }
            } catch (err) {
                console.error('Generation failed:', err);
                this.app.ui.setError(err instanceof Error ? err.message : 'Generation failed.');
            } finally {
                this.app.ui.setLoading(false);
                this.isSubmitting = false;
            }
        }

        async generateText(fd) {
            try {
                const d = await this.app.sendAjax(APP_CONFIG.endpoints.generate, fd);
                if (d.status === 'success') {
                    const body = document.getElementById('ai-response-body');
                    const raw = document.getElementById('raw-response');
                    if (body instanceof HTMLElement) {
                        const doc = new DOMParser().parseFromString(d.result || '', 'text/html');
                        body.replaceChildren(...Array.from(doc.body.childNodes));
                    }
                    if (raw instanceof HTMLTextAreaElement) {
                        raw.value = (d.thought ? `<thought>\n${d.thought}\n</thought>\n\n` : '') + (d.raw_result || '');
                    }
                    this.app.ui.enableCodeFeatures();
                    this.app.ui.scrollToBottom();
                    if (d.flash_html) this.app.ui.showServerFlash(d.flash_html);
                    if (d.new_interaction_id) {
                        this.app.history.addItem({
                            id: d.new_interaction_id,
                            timestamp: d.timestamp,
                            user_input: d.user_input,
                            context_files: this.currentContextFiles
                        }, (d.thought ? `<thought>\n${d.thought}\n</thought>\n\n` : '') + d.raw_result);
                        this.app.history.highlightContext([d.new_interaction_id]);
                    }
                } else {
                    this.app.ui.setError(d.message || 'Generation failed.');
                }
            } catch (e) {
                this.app.ui.setError(e instanceof Error ? e.message : 'Error occurred.');
            }
            this.app.uploader.clear();
        }
    }

    class StreamHandler {
        constructor(app) {
            this.app = app;
            this.buffer = '';
            this.firstChunk = true;
            this.thoughtAccum = '';
            this.thoughtEl = null;
            this.contextFiles = [];
        }

        async start(formData, contextFiles = []) {
            this.contextFiles = contextFiles;
            this.app.ui.ensureResultCard();
            const els = {
                body: document.getElementById('ai-response-body'),
                raw: document.getElementById('raw-response')
            };
            if (els.raw instanceof HTMLTextAreaElement) els.raw.value = '';
            this.buffer = '';
            this.firstChunk = true;
            this.thoughtAccum = '';
            this.thoughtEl = null;

            try {
                if (!formData.has(APP_CONFIG.csrfName)) formData.append(APP_CONFIG.csrfName, window.getCSRFToken());
                const response = await fetch(APP_CONFIG.endpoints.stream, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': window.getCSRFToken()
                    }
                });
                if (response.status === 403) {
                    this.app.ui.showToast('Session updated or expired. Reloading...');
                    window.setTimeout(() => window.location.reload(), 2000);
                    return;
                }
                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                let accum = '';
                while (true) {
                    const { value, done } = await reader.read();
                    if (done) break;
                    this.buffer += decoder.decode(value, { stream: true });
                    const lines = this.buffer.split('\n');
                    this.buffer = lines.pop() || '';
                    accum = this.processLines(lines, accum, els);
                }
                if (this.buffer.trim()) accum = this.processLines([this.buffer], accum, els);
                this.app.ui.enableCodeFeatures();
            } catch (e) {
                console.error('Stream error:', e);
                this.app.ui.setError('Stream Connection Lost.');
            }
            this.app.uploader.clear();
        }

        processLines(lines, accum, els) {
            lines.forEach((line) => {
                if (line === 'event: close' || !line.trim() || !line.startsWith('data: ')) return;
                try {
                    const jsonStr = line.substring(6).trim();
                    if (jsonStr === '[DONE]') return;
                    const d = JSON.parse(jsonStr);

                    if (this.firstChunk && (d.text || d.thought || d.error)) {
                        els.body?.querySelector('.loading-skeleton')?.remove();
                        this.firstChunk = false;
                    }

                    if (d.thought && els.body instanceof HTMLElement) {
                        this.thoughtAccum += d.thought;
                        if (!this.thoughtEl) {
                            this.thoughtEl = ViewRenderer.renderThinkingBlock();
                            els.body.insertBefore(this.thoughtEl, els.body.firstChild);
                        }
                        const tc = this.thoughtEl.querySelector('.thinking-content');
                        if (tc instanceof HTMLElement) {
                            const parsed = typeof marked !== 'undefined' ? marked.parse(this.thoughtAccum) : this.thoughtAccum;
                            const doc = new DOMParser().parseFromString(parsed, 'text/html');
                            tc.replaceChildren(...Array.from(doc.body.childNodes));
                        }
                    }

                    if (d.text && els.body instanceof HTMLElement && els.raw instanceof HTMLTextAreaElement) {
                        accum += d.text;
                        let resDiv = els.body.querySelector('.stream-result-content');
                        const parsed = typeof marked !== 'undefined' ? marked.parse(accum) : accum;
                        const doc = new DOMParser().parseFromString(parsed, 'text/html');
                        const nodes = Array.from(doc.body.childNodes);

                        if (this.thoughtEl || resDiv) {
                            if (!resDiv) {
                                resDiv = document.createElement('div');
                                resDiv.className = 'stream-result-content';
                                els.body.appendChild(resDiv);
                            }
                            resDiv.replaceChildren(...nodes);
                        } else {
                            els.body.replaceChildren(...nodes);
                        }
                        els.raw.value = (this.thoughtAccum ? `<thought>\n${this.thoughtAccum}\n</thought>\n\n` : '') + accum;
                    }

                    if (d.error) this.app.ui.setError(d.error);
                    if (d.csrf_token) this.app.refreshCsrf(d.csrf_token);
                    if (d.flash_html) this.app.ui.showServerFlash(d.flash_html);

                    if (d.new_interaction_id) {
                        this.app.history.addItem({
                            id: d.new_interaction_id,
                            timestamp: d.timestamp,
                            user_input: d.user_input,
                            context_files: this.contextFiles
                        }, (this.thoughtAccum ? `<thought>\n${this.thoughtAccum}\n</thought>\n\n` : '') + accum);
                        this.app.history.highlightContext([d.new_interaction_id]);
                    }
                } catch (e) {
                    console.error('Stream parse error:', e, line);
                }
            });
            return accum;
        }
    }

    class MediaUploader {
        constructor(app) {
            this.app = app;
            this.queue = [];
            this.isUploading = false;
        }

        init() {
            const area = document.getElementById('mediaUploadArea');
            const inp = document.getElementById('media-input-trigger');
            if (!(inp instanceof HTMLInputElement)) return;

            if (area) {
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((ev) => area.addEventListener(ev, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                }));
                area.addEventListener('drop', (e) => this.handleFiles(e.dataTransfer.files));
            }
            inp.addEventListener('change', (e) => {
                this.handleFiles(e.target.files);
                inp.value = '';
            });
            document.getElementById('upload-list-wrapper')?.addEventListener('click', (e) => {
                const btn = e.target instanceof Element ? e.target.closest('.remove-btn') : null;
                if (btn instanceof HTMLElement) this.removeFile(btn);
            });
        }

        handleFiles(files) {
            if ((files.length + document.querySelectorAll('.file-chip').length) > APP_CONFIG.limits.maxFiles) {
                this.app.ui.showStatus(`Limit reached (Max: ${APP_CONFIG.limits.maxFiles})`, 'warning');
                return;
            }
            const wrapper = document.getElementById('upload-list-wrapper');
            Array.from(files).forEach((f) => {
                if (APP_CONFIG.limits.supportedTypes.includes(f.type) && f.size <= APP_CONFIG.limits.maxFileSize) {
                    const id = Math.random().toString(36).substring(2, 11);
                    const chip = ViewRenderer.renderFileChip(f, id);
                    wrapper?.appendChild(chip);
                    this.queue.push({ file: f, id: id, ui: chip });
                } else if (!APP_CONFIG.limits.supportedTypes.includes(f.type)) {
                    this.app.ui.showStatus(`Unsupported file type: ${f.name}`, 'danger');
                } else if (f.size > APP_CONFIG.limits.maxFileSize) {
                    const maxMB = (APP_CONFIG.limits.maxFileSize / (1024 * 1024)).toFixed(1);
                    this.app.ui.showStatus(`File too large: ${f.name} (Max: ${maxMB}MB)`, 'danger');
                }
            });
            if (this.queue.length) this.processQueue();
        }

        processQueue() {
            if (this.isUploading || !this.queue.length) return;
            this.isUploading = true;
            this.uploadFile(this.queue.shift());
        }

        async uploadFile(job) {
            const fd = new FormData();
            fd.append('file', job.file);
            try {
                const r = await this.app.sendAjax(APP_CONFIG.endpoints.upload, fd);
                if (job.cancelled) return;
                if (r.status === 'success') {
                    this.updateChipStatus(job.ui, 'success');
                    const rem = job.ui.querySelector('.remove-btn');
                    if (rem instanceof HTMLElement) {
                        rem.dataset.serverFileId = r.file_id;
                        rem.classList.remove('disabled');
                    }
                    this.appendHiddenInput(r.file_id, job.id);
                } else {
                    throw new Error(r.message);
                }
            } catch (e) {
                if (!job.cancelled) {
                    this.updateChipStatus(job.ui, 'error');
                    this.app.ui.showStatus(e instanceof Error ? e.message : 'Upload failed', 'danger');
                }
            } finally {
                this.isUploading = false;
                this.processQueue();
            }
        }

        updateChipStatus(ui, status) {
            ui.querySelector('.progress-ring')?.remove();
            const i = document.createElement('i');
            if (status === 'success') {
                i.className = 'bi bi-check-circle-fill text-success';
                ui.classList.add('border-success');
            } else {
                i.className = 'bi bi-exclamation-circle-fill text-danger';
                ui.classList.add('border-danger');
            }
            i.setAttribute('aria-hidden', 'true');
            ui.prepend(i);
        }

        appendHiddenInput(fileId, jobId) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'uploaded_media[]';
            hidden.value = fileId;
            hidden.id = `input-${jobId}`;
            document.getElementById('uploaded-files-container')?.appendChild(hidden);
        }

        async removeFile(btn) {
            const fid = btn.dataset.serverFileId;
            const jobId = btn.dataset.id;
            btn.closest('.file-chip')?.remove();
            document.getElementById(`input-${jobId}`)?.remove();
            const queued = this.queue.find((j) => j.id === jobId);
            if (queued) queued.cancelled = true;
            if (fid) {
                const fd = new FormData();
                fd.append('file_id', fid);
                try {
                    await this.app.sendAjax(APP_CONFIG.endpoints.deleteMedia, fd);
                } catch (err) {
                    console.error('Failed to delete uploaded media:', err);
                    this.app.ui.showToast('Failed to remove attachment from server.');
                }
            }
        }

        clear() {
            document.getElementById('upload-list-wrapper')?.replaceChildren();
            document.getElementById('uploaded-files-container')?.replaceChildren();
            this.queue = [];
        }
    }

    class PromptManager {
        constructor(app) {
            this.app = app;
        }

        init() {
            document.getElementById('usePromptBtn')?.addEventListener('click', () => {
                const sel = document.getElementById('savedPrompts');
                if (!(sel instanceof HTMLSelectElement) || !sel.value) return;
                if (typeof tinymce !== 'undefined' && tinymce.get('prompt')) {
                    tinymce.get('prompt').setContent(sel.value);
                } else {
                    const p = document.getElementById('prompt');
                    if (p instanceof HTMLTextAreaElement) p.value = sel.value;
                }
            });

            const sel = document.getElementById('savedPrompts');
            const delBtn = document.getElementById('deletePromptBtn');
            if (sel instanceof HTMLSelectElement && delBtn instanceof HTMLButtonElement) {
                sel.addEventListener('change', () => { delBtn.disabled = !sel.value; });
                delBtn.addEventListener('click', () => this.deletePrompt(sel));
            }

            const form = document.querySelector('#savePromptModal form');
            if (form instanceof HTMLFormElement) {
                document.getElementById('savePromptModal')?.addEventListener('show.bs.modal', () => {
                    const editor = typeof tinymce !== 'undefined' ? tinymce.get('prompt') : null;
                    const modalText = document.getElementById('modalPromptText');
                    const promptEl = document.getElementById('prompt');
                    if (modalText instanceof HTMLTextAreaElement) {
                        modalText.value = editor ? editor.getContent({ format: 'text' }) : (promptEl instanceof HTMLTextAreaElement ? promptEl.value : '');
                    }
                });
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const m = bootstrap.Modal.getInstance(document.getElementById('savePromptModal'));
                    try {
                        const d = await this.app.sendAjax(form.action, new FormData(form));
                        if (d.status === 'success') {
                            m?.hide();
                            this.app.ui.showStatus('Prompt saved!', 'success');
                            if (d.prompt) this.addPromptToUI(d.prompt);
                            form.reset();
                        } else {
                            this.app.ui.showStatus(d.message || 'Failed to save.', 'danger');
                        }
                    } catch (err) {
                        this.app.ui.showStatus(err instanceof Error ? err.message : 'Error saving prompt.', 'danger');
                    }
                });
            }
        }

        addPromptToUI(prompt) {
            const select = document.getElementById('savedPrompts');
            document.getElementById('savedPromptsContainer')?.classList.remove('d-none');
            document.getElementById('no-prompts-alert')?.classList.add('d-none');
            if (select instanceof HTMLSelectElement) {
                const option = document.createElement('option');
                option.value = prompt.prompt_text;
                option.dataset.id = prompt.id;
                option.textContent = prompt.title;
                select.appendChild(option);
            }
        }

        deletePrompt(sel) {
            if (!sel.value) return;
            const confirmModalEl = document.getElementById('confirmActionModal');
            const confirmMsgEl = document.getElementById('confirmActionModalMessage');
            const confirmBtnEl = document.getElementById('confirmActionModalBtn');
            if (!(confirmModalEl instanceof HTMLElement) || !(confirmMsgEl instanceof HTMLElement) || !(confirmBtnEl instanceof HTMLButtonElement)) {
                return;
            }
            confirmMsgEl.textContent = 'Delete this saved prompt?';
            const modal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
            const onConfirm = async () => {
                confirmBtnEl.removeEventListener('click', onConfirm);
                modal.hide();
                try {
                    const id = sel.options[sel.selectedIndex].dataset.id;
                    const d = await this.app.sendAjax(APP_CONFIG.endpoints.deletePromptBase + id);
                    if (d.status === 'success') {
                        this.app.ui.showStatus('Prompt deleted.', 'success');
                        sel.querySelector(`option[data-id="${id}"]`)?.remove();
                        if (sel.options.length <= 1) {
                            document.getElementById('savedPromptsContainer')?.classList.add('d-none');
                            document.getElementById('no-prompts-alert')?.classList.remove('d-none');
                            const delBtn = document.getElementById('deletePromptBtn');
                            if (delBtn instanceof HTMLButtonElement) delBtn.disabled = true;
                        }
                    } else {
                        this.app.ui.showStatus('Delete failed.', 'danger');
                    }
                } catch (e) {
                    this.app.ui.showStatus(e instanceof Error ? e.message : 'Error deleting prompt.', 'danger');
                }
            };
            confirmBtnEl.addEventListener('click', onConfirm, { once: true });
            modal.show();
        }
    }

    class HistoryManager {
        static HISTORY_PAGE_SIZE = 5;

        constructor(app) {
            this.app = app;
            this.listEl = document.getElementById('history-list');
            this.loadingEl = document.getElementById('memory-loading');
            this.isLoaded = false;
            this.isEmpty = true;
            this.offset = 0;
            this.limit = HistoryManager.HISTORY_PAGE_SIZE;
            this.hasMore = true;
            this.currentLastDate = '';
        }

        init() {
            document.getElementById('memory-tab')?.addEventListener('shown.bs.tab', () => {
                if (!this.isLoaded) this.fetchHistory();
            });
            this.listEl?.addEventListener('click', (e) => {
                const target = e.target instanceof Element ? e.target : null;
                if (!target) return;

                const delBtn = target.closest('.delete-memory-btn');
                if (delBtn instanceof HTMLElement) {
                    e.stopPropagation();
                    this.deleteItem(delBtn.dataset.id);
                    return;
                }
                const loadBtn = target.closest('.load-more-btn');
                if (loadBtn instanceof HTMLElement) {
                    e.preventDefault();
                    this.loadMore();
                    return;
                }

                const item = target.closest('.memory-item');
                if (item instanceof HTMLElement) {
                    item.querySelectorAll('.small').forEach((el) => {
                        el.classList.toggle('text-truncate');
                    });
                }
            });
        }

        async fetchHistory(append = false) {
            if (!append) {
                this.loadingEl?.classList.remove('d-none');
                this.listEl?.classList.add('d-none');
            }
            const loadMoreBtn = this.listEl?.querySelector('.load-more-btn');
            if (append && loadMoreBtn instanceof HTMLButtonElement) {
                loadMoreBtn.disabled = true;
                const spinner = document.createElement('span');
                spinner.className = 'spinner-border spinner-border-sm me-2';
                spinner.setAttribute('role', 'status');
                spinner.setAttribute('aria-hidden', 'true');
                loadMoreBtn.replaceChildren(spinner, document.createTextNode('Loading...'));
            }
            try {
                const fd = new FormData();
                fd.append('limit', String(this.limit));
                fd.append('offset', String(this.offset));
                const d = await this.app.sendAjax(APP_CONFIG.endpoints.history, fd);
                if (d.status === 'success') {
                    this.renderList(d.history, append);
                    this.isLoaded = true;
                    if (d.history.length > 0) this.isEmpty = false;
                    this.offset += d.history.length;
                    this.hasMore = d.history.length === this.limit;
                    this.updateLoadMoreButton();
                }
            } catch (e) {
                if (!append && this.listEl) this.listEl.replaceChildren(ViewRenderer.renderErrorHistory());
            } finally {
                if (!append) {
                    this.loadingEl?.classList.add('d-none');
                    this.listEl?.classList.remove('d-none');
                }
            }
        }

        renderList(items, append = false) {
            if (!this.listEl) return;
            if (!items || items.length === 0) {
                if (!append) this.listEl.replaceChildren(ViewRenderer.renderEmptyHistory());
                return;
            }
            if (!append) {
                this.listEl.replaceChildren();
                this.currentLastDate = '';
            } else {
                this.listEl.querySelector('.load-more-btn')?.closest('div')?.remove();
            }

            items.forEach((item) => {
                const date = this.formatDate(item.timestamp);
                if (date !== this.currentLastDate) {
                    this.listEl.appendChild(ViewRenderer.renderHistoryHeader(date));
                    this.currentLastDate = date;
                }
                this.listEl.appendChild(ViewRenderer.renderHistoryItem(item));
            });
        }

        updateLoadMoreButton() {
            this.listEl?.querySelector('.load-more-btn')?.closest('div')?.remove();
            if (this.hasMore) this.listEl?.appendChild(ViewRenderer.renderLoadMoreButton());
        }

        formatDate(ts) {
            const date = new Date(ts);
            if (isNaN(date.getTime())) return 'Today';
            return date.toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric' });
        }

        deleteItem(id) {
            if (!id) return;
            const confirmModalEl = document.getElementById('confirmActionModal');
            const confirmMsgEl = document.getElementById('confirmActionModalMessage');
            const confirmBtnEl = document.getElementById('confirmActionModalBtn');
            if (!(confirmModalEl instanceof HTMLElement) || !(confirmMsgEl instanceof HTMLElement) || !(confirmBtnEl instanceof HTMLButtonElement)) {
                return;
            }
            confirmMsgEl.textContent = 'Forget this interaction?';
            const modal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
            const onConfirm = async () => {
                confirmBtnEl.removeEventListener('click', onConfirm);
                modal.hide();
                const el = this.listEl?.querySelector(`.memory-item[data-id="${id}"]`);
                if (el instanceof HTMLElement) el.classList.add('opacity-50');
                const fd = new FormData();
                fd.append('unique_id', id);
                try {
                    const d = await this.app.sendAjax(APP_CONFIG.endpoints.deleteHistory, fd);
                    if (d.status === 'success') {
                        el?.remove();
                    } else {
                        if (el instanceof HTMLElement) el.classList.remove('opacity-50');
                        this.app.ui.showStatus('Failed to delete.', 'danger');
                    }
                } catch (e) {
                    if (el instanceof HTMLElement) el.classList.remove('opacity-50');
                    this.app.ui.showStatus('Error deleting item.', 'danger');
                }
            };
            confirmBtnEl.addEventListener('click', onConfirm, { once: true });
            modal.show();
        }

        addItem(item, aiRaw) {
            if (!this.listEl) return;
            if (item.id && !item.id.toString().startsWith('pending-')) {
                document.querySelectorAll('.memory-item[data-id^="pending-"]').forEach((el) => el.remove());
            }
            if (this.isEmpty) this.listEl.replaceChildren();
            const dateStr = this.formatDate(item.timestamp);
            let header = this.listEl.querySelector('.memory-date-header');
            if (!header || header.textContent !== dateStr) {
                header = ViewRenderer.renderHistoryHeader(dateStr);
                this.listEl.insertBefore(header, this.listEl.firstChild);
            }
            const el = ViewRenderer.renderHistoryItem({
                unique_id: item.id,
                user_input: item.user_input,
                ai_output: aiRaw,
                context_files: item.context_files
            });
            if (header.nextSibling) this.listEl.insertBefore(el, header.nextSibling);
            else this.listEl.appendChild(el);
            this.isEmpty = false;
        }

        highlightContext(ids) {
            if (!ids || !ids.length) return;
            const id = ids[0];
            const memTabEl = document.getElementById('memory-tab');
            if (memTabEl) (bootstrap.Tab.getInstance(memTabEl) || new bootstrap.Tab(memTabEl)).show();
            window.setTimeout(() => {
                const newItem = this.listEl?.querySelector(`.memory-item[data-id="${id}"]`);
                if (newItem instanceof HTMLElement) {
                    newItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    newItem.classList.add('border-primary', 'bg-primary-subtle');
                    window.setTimeout(() => newItem.classList.remove('border-primary', 'bg-primary-subtle'), 2000);
                }
            }, 300);
        }

        async loadMore() {
            await this.fetchHistory(true);
        }
    }

    document.addEventListener('DOMContentLoaded', () => new OpenRouterApp().init());
</script>
<?= $this->endSection() ?>
