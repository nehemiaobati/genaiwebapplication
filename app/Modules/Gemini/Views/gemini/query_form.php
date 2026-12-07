<?php
/**
 * @var string $pageTitle
 * @var string $metaDescription
 * @var string $canonicalUrl
 * @var string $robotsTag
 * @var string|null $result
 * @var string|null $error
 * @var array $prompts
 * @var bool $assistant_mode_enabled
 * @var bool $voice_output_enabled
 * @var bool $stream_output_enabled
 * @var string|null $audio_url
 * @var int $maxFileSize
 * @var int $maxFiles
 * @var string $supportedMimeTypes
 * @var array<string, array<string, mixed>> $mediaConfigs
 * @var string $currency_symbol
 * @var int|float $exchange_rate
 */

$mediaConfigs = $mediaConfigs ?? [];
$assistant_mode_enabled = $assistant_mode_enabled ?? true;
$voice_output_enabled = $voice_output_enabled ?? false;
$stream_output_enabled = $stream_output_enabled ?? false;
?>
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
                    <i class="bi bi-stars text-primary fs-4 flex-shrink-0" aria-hidden="true"></i>
                    <h1 class="h5 fw-bold mb-0 text-truncate">AI Studio</h1>
                </a>
                <div id="background-job-container" class="flex-shrink-0"></div>
            </div>

            <div class="hstack gap-2 flex-shrink-0">
                <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center" data-theme-toggle aria-pressed="false" aria-label="Toggle color theme" data-bs-toggle="tooltip" data-bs-title="Toggle color theme">
                    <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 text-nowrap d-lg-none" id="sidebarToggleBtn" data-bs-toggle="offcanvas" data-bs-target="#geminiSidebar" aria-controls="geminiSidebar" aria-label="Open settings">
                    <i class="bi bi-layout-sidebar-reverse" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Settings</span>
                </button>
            </div>
        </header>

        <!-- Chat / Response Area -->
        <div class="flex-grow-1 overflow-auto p-3 p-md-4" id="response-area-wrapper">
            <div id="flash-messages-container"><?= view('App\Views\partials\flash_messages') ?></div>

            <!-- Audio Player (Conditional) -->
            <div id="audio-player-container">
                <?php if (session()->getFlashdata('audio_url')): ?>
                    <div class="bg-body-tertiary border rounded-3 p-3 d-flex align-items-center gap-3 mb-4">
                        <i class="bi bi-volume-up-fill fs-4 text-primary" aria-hidden="true"></i>
                        <audio controls autoplay class="w-100">
                            <source src="<?= url_to('gemini.serve_audio', session()->getFlashdata('audio_url')) ?>" type="audio/mpeg">
                            <source src="<?= url_to('gemini.serve_audio', session()->getFlashdata('audio_url')) ?>" type="audio/wav">
                            Your browser does not support the audio element.
                        </audio>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Results or Empty State -->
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
                            <i class="bi bi-stars me-1" aria-hidden="true"></i> Generated by Google Gemini / Imagen / Veo
                        </div>
                        <div class="small text-body-secondary opacity-75">AI may make mistakes. Verify important information.</div>
                    </div>
                </article>
            <?php else: ?>
                <div class="text-center text-body-secondary mt-5 pt-5" id="empty-state">
                    <div class="display-4 text-primary mb-3"><i class="bi bi-lightbulb" aria-hidden="true"></i></div>
                    <h2 class="h5 fw-bold text-body mb-1">Start Creating</h2>
                    <p class="small mb-0">Enter your prompt below to generate text, images, videos, or code.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Prompt Input Area -->
        <div class="border-top bg-body p-3">
            <form id="geminiForm" action="<?= url_to('gemini.generate') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- Segmented Mode Tabs -->
                <ul class="nav nav-pills bg-body-tertiary p-1 rounded-pill d-inline-flex flex-nowrap overflow-auto mw-100 mb-2" id="generationTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link active rounded-pill py-1 px-3 text-nowrap" data-bs-toggle="tab" data-type="text" data-model="gemini-2.5-flash" role="tab">
                            <i class="bi bi-chat-text me-1" aria-hidden="true"></i> Text
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button type="button" disabled class="nav-link rounded-pill py-1 px-3 text-nowrap disabled opacity-50" data-bs-toggle="tab" data-type="image" role="tab" aria-disabled="true">
                            <i class="bi bi-image me-1" aria-hidden="true"></i> Image
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button type="button" disabled class="nav-link rounded-pill py-1 px-3 text-nowrap disabled opacity-50" data-bs-toggle="tab" data-type="video" role="tab" aria-disabled="true">
                            <i class="bi bi-camera-video me-1" aria-hidden="true"></i> Video
                        </button>
                    </li>
                </ul>

                <!-- Model Selection (Dynamic) -->
                <div id="model-selection-area" class="mb-2 d-none">
                    <div id="image-models-grid" class="d-flex gap-2 d-none overflow-auto py-2">
                        <?php foreach ($mediaConfigs as $modelId => $config): ?>
                            <?php if (str_contains($config['type'], 'image')): ?>
                                <div class="model-card card bg-body-tertiary border p-2 flex-shrink-0" data-model="<?= esc($modelId, 'attr') ?>" data-type="image" role="button" tabindex="0">
                                    <div class="text-center small">
                                        <i class="bi bi-image fs-5 text-primary" aria-hidden="true"></i>
                                        <div class="text-truncate mt-1"><?= esc($config['name']) ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <div id="video-models-grid" class="d-flex gap-2 d-none overflow-auto py-2">
                        <?php foreach ($mediaConfigs as $modelId => $config): ?>
                            <?php if ($config['type'] === 'video'): ?>
                                <div class="model-card card bg-body-tertiary border p-2 flex-shrink-0" data-model="<?= esc($modelId, 'attr') ?>" data-type="video" role="button" tabindex="0">
                                    <div class="text-center small">
                                        <i class="bi bi-camera-video fs-5 text-primary" aria-hidden="true"></i>
                                        <div class="text-truncate mt-1"><?= esc($config['name']) ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Attachments & Input -->
                <div id="upload-list-wrapper" class="d-flex flex-wrap gap-2 mb-2"></div>
                <div id="uploaded-files-container"></div>

                <div class="d-flex align-items-end gap-2 bg-body-tertiary p-2 rounded-4 border">
                    <div id="mediaUploadArea" class="flex-shrink-0">
                        <input type="file" id="media-input-trigger" name="media_files[]" multiple class="d-none">
                        <label for="media-input-trigger" class="btn btn-outline-secondary btn-sm border-0" aria-label="Attach files" data-bs-toggle="tooltip" data-bs-title="Attach files">
                            <i class="bi bi-paperclip fs-5" aria-hidden="true"></i>
                        </label>
                    </div>

                    <div class="flex-grow-1 min-w-0">
                        <input type="hidden" name="model_id" id="selectedModelId" value="gemini-2.5-flash">
                        <input type="hidden" name="generation_type" id="generationType" value="text">
                        <textarea id="prompt" name="prompt" class="form-control border-0 bg-transparent shadow-none" placeholder="Message Gemini..." rows="1"><?= esc(old('prompt') ?? '') ?></textarea>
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
    <aside class="offcanvas-lg offcanvas-end col-lg-4 col-xl-3 border-start bg-body-tertiary p-3 d-flex flex-column h-100 overflow-hidden flex-shrink-0" tabindex="-1" id="geminiSidebar" aria-label="Studio settings and history">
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
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#geminiSidebar" aria-label="Close sidebar"></button>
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
                        <input class="form-check-input setting-toggle" type="checkbox" id="voiceOutput" data-key="voice_output_enabled" <?= $voice_output_enabled ? 'checked' : '' ?>>
                        <label class="form-check-label fw-medium" for="voiceOutput">Voice Output (TTS)</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input setting-toggle" type="checkbox" id="streamOutput" data-key="stream_output_enabled" <?= $stream_output_enabled ? 'checked' : '' ?>>
                        <label class="form-check-label fw-medium" for="streamOutput">Stream Responses</label>
                    </div>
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

                <form id="clearHistoryForm" action="<?= url_to('gemini.memory.clear') ?>" method="post" data-confirm-message="Clear all conversation history?">
                    <?= csrf_field() ?>
                    <button type="submit" id="clearHistorySubmit" class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-trash me-1" aria-hidden="true"></i> Clear History
                    </button>
                </form>

                <div class="mt-4 pt-3 text-center">
                    <small class="text-body-secondary">AFRIKENKID AI Studio</small>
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
                        Select the History tab to load interactions.
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>

<!-- Hidden Support Forms -->
<form id="downloadForm" method="post" action="<?= url_to('gemini.download_document') ?>" target="_blank" class="d-none">
    <?= csrf_field() ?>
    <input type="hidden" name="raw_response" id="dl_raw">
    <input type="hidden" name="format" id="dl_format">
</form>

<!-- Save Prompt Modal -->
<div class="modal fade" id="savePromptModal" tabindex="-1" aria-labelledby="savePromptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= url_to('gemini.prompts.add') ?>" method="post" class="modal-content bg-body border shadow-lg">
            <?= csrf_field() ?>
            <div class="modal-header border-bottom">
                <h2 class="h5 modal-title fw-bold" id="savePromptModalLabel">Save Prompt</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body vstack gap-3">
                <div class="form-floating">
                    <input type="text" id="saveGeminiPromptTitle" name="title" class="form-control focus-ring" placeholder="Title" required>
                    <label for="saveGeminiPromptTitle">Title</label>
                </div>
                <div>
                    <label for="modalPromptText" class="form-label fw-medium">Content</label>
                    <textarea name="prompt_text" id="modalPromptText" class="form-control focus-ring" rows="4" placeholder="Prompt content" required></textarea>
                </div>
            </div>
            <div class="modal-footer border-top hstack gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" id="savePromptBtn" class="btn btn-primary">Save</button>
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
            maxFileSize: <?= (int) ($maxFileSize ?? 10 * 1024 * 1024) ?>,
            maxFiles: <?= (int) ($maxFiles ?? 5) ?>,
            supportedTypes: <?= $supportedMimeTypes ?? '[]' ?>,
        },
        endpoints: {
            upload: '<?= url_to('gemini.upload_media') ?>',
            deleteMedia: '<?= url_to('gemini.delete_media') ?>',
            settings: '<?= url_to('gemini.settings.update') ?>',
            deletePromptBase: '<?= url_to('gemini.prompts.delete', 0) ?>'.slice(0, -1),
            stream: '<?= url_to('gemini.stream') ?>',
            generate: '<?= url_to('gemini.generate') ?>',
            generateMedia: '<?= url_to('gemini.media.generate') ?>',
            pollMedia: '<?= url_to('gemini.media.poll') ?>',
            activeJob: '<?= url_to('gemini.media.active') ?>',
            history: '<?= url_to('gemini.history.fetch') ?>',
            deleteHistory: '<?= url_to('gemini.history.delete') ?>'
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

        static renderResultCard(isMedia = false, title = 'Studio Output', processing = false) {
            const card = this.createEl('article', `card bg-body-tertiary border shadow-sm${processing ? ' border-primary' : ''}`);
            card.id = 'results-card';

            const header = this.createEl('div', 'card-header bg-primary text-white d-flex justify-content-between align-items-center');
            const titleSpan = this.createEl('span', 'fw-bold');
            const starIcon = this.createEl('i', 'bi bi-stars me-2');
            starIcon.setAttribute('aria-hidden', 'true');
            titleSpan.append(starIcon, document.createTextNode(title));
            header.appendChild(titleSpan);

            if (!isMedia) {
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
                const addHeader = (text, iconClass) => {
                    const li = document.createElement('li');
                    const h6 = this.createEl('h6', 'dropdown-header');
                    const ic = this.createEl('i', `${iconClass} me-1`);
                    ic.setAttribute('aria-hidden', 'true');
                    h6.append(ic, document.createTextNode(text));
                    li.appendChild(h6);
                    menu.appendChild(li);
                };
                const addItem = (text, cls, format) => {
                    const li = document.createElement('li');
                    const a = this.createEl('a', `dropdown-item ${cls}`, text);
                    a.href = '#';
                    a.dataset.format = format;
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
                header.appendChild(group);
            }

            card.appendChild(header);

            if (isMedia) {
                card.appendChild(this.createEl('div', 'media-output-container p-3'));
            } else {
                const body = this.createEl('div', 'card-body bg-body');
                body.id = 'ai-response-body';
                const raw = this.createEl('textarea', 'd-none');
                raw.id = 'raw-response';
                card.append(body, raw);
            }

            const footer = this.createEl('div', 'card-footer bg-body border-top text-center py-2');
            const f1 = this.createEl('div', 'small text-body-secondary');
            const fIcon = this.createEl('i', 'bi bi-stars me-1');
            fIcon.setAttribute('aria-hidden', 'true');
            f1.append(fIcon, document.createTextNode('Generated by Google Gemini / Imagen / Veo'));
            const f2 = this.createEl('div', 'small text-body-secondary opacity-75', 'AI may make mistakes. Verify important information.');
            footer.append(f1, f2);
            card.appendChild(footer);

            return card;
        }

        static renderAudioPlayer(url) {
            const box = this.createEl('div', 'bg-body-tertiary border rounded-3 p-3 d-flex align-items-center gap-3 mb-4');
            const icon = this.createEl('i', 'bi bi-volume-up-fill fs-4 text-primary');
            icon.setAttribute('aria-hidden', 'true');
            const audio = this.createEl('audio', 'w-100');
            audio.controls = true;
            audio.autoplay = true;
            const s1 = document.createElement('source');
            s1.src = url;
            s1.type = 'audio/mpeg';
            const s2 = document.createElement('source');
            s2.src = url;
            s2.type = 'audio/wav';
            audio.append(s1, s2, document.createTextNode('Your browser does not support the audio element.'));
            box.append(icon, audio);
            return box;
        }

        static renderFileChip(file, id) {
            const chip = this.createEl('div', 'file-chip badge bg-body-tertiary text-body border d-inline-flex align-items-center gap-2 px-2 py-1');
            chip.id = `file-item-${id}`;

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

        static renderImage(url) {
            const wrap = this.createEl('div', 'text-center p-3 vstack gap-3 align-items-center');
            const img = this.createEl('img', 'img-fluid rounded border shadow-sm clickable-media');
            img.src = url;
            img.alt = 'Generated image';
            img.dataset.url = url;
            img.setAttribute('role', 'button');

            const dl = this.createEl('a', 'btn btn-primary', ' Download Image');
            dl.href = `${url}?download=1`;
            dl.download = 'generated-image.jpg';
            const icon = this.createEl('i', 'bi bi-download me-1');
            icon.setAttribute('aria-hidden', 'true');
            dl.prepend(icon);

            wrap.append(img, dl);
            return wrap;
        }

        static renderVideoProcessing(elapsed = 0) {
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            const timeStr = `${minutes}:${seconds.toString().padStart(2, '0')}`;

            const wrap = this.createEl('div', 'text-center p-4 vstack gap-2 align-items-center');
            const spinner = this.createEl('div', 'spinner-border text-primary mb-2');
            spinner.setAttribute('role', 'status');
            const h = this.createEl('h3', 'h5 fw-bold mb-0', 'Synthesizing Video');
            const p = this.createEl('p', 'small text-body-secondary mb-2', 'Processing your request...');

            const progress = this.createEl('div', 'progress w-100');
            const bar = this.createEl('div', 'progress-bar progress-bar-striped progress-bar-animated w-100');
            bar.setAttribute('role', 'progressbar');
            progress.appendChild(bar);

            const small = this.createEl('small', 'text-body-secondary', `Elapsed: ${timeStr}`);
            wrap.append(spinner, h, p, progress, small);
            return wrap;
        }

        static renderVideoPlayer(url) {
            const wrap = this.createEl('div', 'vstack gap-3 align-items-center');
            const video = this.createEl('video', 'w-100 rounded border');
            video.controls = true;
            video.autoplay = true;
            video.loop = true;
            video.playsInline = true;
            const src = document.createElement('source');
            src.src = url;
            src.type = 'video/mp4';
            video.appendChild(src);

            const dl = this.createEl('a', 'btn btn-primary', ' Download Video');
            dl.href = `${url}?download=1`;
            dl.download = 'generated-video.mp4';
            const icon = this.createEl('i', 'bi bi-download me-1');
            icon.setAttribute('aria-hidden', 'true');
            dl.prepend(icon);

            wrap.append(video, dl);
            return wrap;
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

        static renderHistoryHeader(date) {
            return this.createEl('div', 'small fw-semibold text-body-secondary mt-3 mb-1 px-2 py-1 bg-body rounded border', date);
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

            const aiOut = this.createEl('div', 'text-body-secondary text-truncate small', item.ai_output || item.ai_output_raw || '');
            el.appendChild(aiOut);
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

    class GeminiApp {
        constructor() {
            this.requestQueue = new RequestQueue();
            this.ui = new UIManager(this);
            this.uploader = new MediaUploader(this);
            this.prompts = new PromptManager(this);
            this.history = new HistoryManager(this);
            this.streamer = new StreamHandler(this);
            this.jobs = new JobManager(this);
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
            this.jobs.init();
            this.interaction.init();
            window.geminiApp = this;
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
                sidebar: document.getElementById('geminiSidebar'),
                responseArea: document.getElementById('response-area-wrapper'),
                flashContainer: document.getElementById('flash-messages-container'),
                prompt: document.getElementById('prompt'),
                form: document.getElementById('geminiForm'),
                genType: document.getElementById('generationType'),
                streamCheck: document.getElementById('streamOutput')
            };
        }

        init() {
            this.setupResponsiveSidebar();
            this.setupTabs();
            this.setupSettingsToggles();
            this.initTinyMCE();
            this.enableCodeFeatures();
            this.setupDownloads();
            this.setupMediaClickHandler();
        }

        setupResponsiveSidebar() {
            // Responsive offcanvas-lg handles mobile/desktop layout natively
        }

        initTinyMCE() {
            if (typeof tinymce === 'undefined') return;
            tinymce.init({
                selector: '#prompt',
                placeholder: 'Message Gemini...',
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
                                document.getElementById('geminiForm')?.requestSubmit();
                            }
                        }
                    });
                    editor.on('init', () => this.updateModelSelectionUI(document.getElementById('generationType')?.value || 'text'));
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

        setupTabs() {
            document.querySelectorAll('#generationTabs button').forEach((btn) => {
                btn.addEventListener('shown.bs.tab', (e) => {
                    const type = e.target.dataset.type;
                    const genType = document.getElementById('generationType');
                    if (genType instanceof HTMLInputElement) genType.value = type;
                    this.updateModelSelectionUI(type);
                });
            });

            document.getElementById('model-selection-area')?.addEventListener('click', (e) => {
                const card = e.target instanceof Element ? e.target.closest('.model-card') : null;
                if (!(card instanceof HTMLElement)) return;
                document.querySelectorAll('.model-card').forEach((c) => c.classList.remove('border-primary'));
                card.classList.add('border-primary');
                const mInput = document.getElementById('selectedModelId');
                if (mInput instanceof HTMLInputElement) mInput.value = card.dataset.model || '';
            });
        }

        updateModelSelectionUI(type) {
            const area = document.getElementById('model-selection-area');
            const imgGrid = document.getElementById('image-models-grid');
            const vidGrid = document.getElementById('video-models-grid');
            const mInput = document.getElementById('selectedModelId');

            area?.classList.add('d-none');
            imgGrid?.classList.add('d-none');
            vidGrid?.classList.add('d-none');

            let placeholder = 'Message Gemini...';
            if (type === 'text') {
                if (mInput instanceof HTMLInputElement) mInput.value = 'gemini-2.5-flash';
            } else {
                area?.classList.remove('d-none');
                if (type === 'image') {
                    imgGrid?.classList.remove('d-none');
                    placeholder = 'Describe the image...';
                    imgGrid?.querySelector('.model-card')?.click();
                } else if (type === 'video') {
                    vidGrid?.classList.remove('d-none');
                    placeholder = 'Describe the video...';
                    vidGrid?.querySelector('.model-card')?.click();
                }
            }
            if (typeof tinymce !== 'undefined' && tinymce.activeEditor) {
                tinymce.activeEditor.options.set('placeholder', placeholder);
            }
            document.getElementById('prompt')?.setAttribute('placeholder', placeholder);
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

            let content = '';
            if (format === 'markdown') content = raw.value;
            else if (format === 'html') content = body.innerHTML;
            else {
                const thinkingBlock = body.querySelector('.thinking-block');
                const wasOpen = thinkingBlock ? thinkingBlock.hasAttribute('open') : true;
                if (thinkingBlock && !wasOpen) thinkingBlock.setAttribute('open', '');
                content = body.innerText;
                if (thinkingBlock && !wasOpen) thinkingBlock.removeAttribute('open');
            }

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
            document.querySelectorAll('.setting-toggle').forEach((t) => {
                t.addEventListener('change', async (e) => {
                    const input = e.currentTarget;
                    if (!(input instanceof HTMLInputElement)) return;
                    const fd = new FormData();
                    fd.append('setting_key', input.dataset.key || '');
                    fd.append('enabled', String(input.checked));
                    try {
                        const d = await this.app.sendAjax(APP_CONFIG.endpoints.settings, fd);
                        if (d.status !== 'success') {
                            input.checked = !input.checked;
                            this.showStatus('Failed to save setting.', 'danger');
                        }
                    } catch (err) {
                        input.checked = !input.checked;
                        this.showStatus(err instanceof Error ? err.message : 'Failed to save setting.', 'danger');
                    }
                });
            });
        }

        ensureResultCard() {
            const existing = document.getElementById('results-card');
            const hasTextBody = document.getElementById('ai-response-body');
            if (existing && hasTextBody) return;

            if (existing) existing.remove();
            document.getElementById('empty-state')?.remove();
            this.els.responseArea?.appendChild(ViewRenderer.renderResultCard());
            this.setupDownloads();
        }

        renderMediaCard(contentNode, isProcessing = false) {
            const existing = document.getElementById('results-card');
            if (existing) existing.remove();
            document.getElementById('empty-state')?.remove();

            const title = isProcessing ? 'Generating Content...' : 'Studio Output';
            const card = ViewRenderer.renderResultCard(true, title, isProcessing);
            this.els.responseArea?.appendChild(card);
            const container = card.querySelector('.media-output-container');
            if (container instanceof HTMLElement && contentNode instanceof Node) {
                container.replaceChildren(contentNode);
            }
            this.scrollToBottom();
        }

        scrollToBottom() {
            window.setTimeout(() => document.getElementById('results-card')?.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            }), 100);
        }

        setupMediaClickHandler() {
            document.addEventListener('click', (e) => {
                const media = e.target instanceof Element ? e.target.closest('.clickable-media') : null;
                if (media instanceof HTMLElement && media.dataset.url) {
                    e.preventDefault();
                    window.open(media.dataset.url, '_blank', 'noopener,noreferrer');
                }
            });
        }

        renderAudio(url) {
            if (!url) return;
            const container = document.getElementById('audio-player-container');
            if (container instanceof HTMLElement) {
                container.replaceChildren(ViewRenderer.renderAudioPlayer(url));
            }
        }

        showServerFlash(html) {
            if (this.els.flashContainer instanceof HTMLElement) {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nodes = Array.from(doc.body.childNodes);
                this.els.flashContainer.replaceChildren(...nodes);
            }
        }
    }

    class JobManager {
        constructor(app) {
            this.app = app;
            this.activeVideoOp = null;
            this._polling = false;
            this.timers = { poller: null, ticker: null };
        }

        init() {
            this.checkActiveJob();
        }

        isActive() {
            return !!this.activeVideoOp;
        }

        async checkActiveJob() {
            try {
                const d = await this.app.sendAjax(APP_CONFIG.endpoints.activeJob);
                if (d.status === 'success' && d.job) {
                    this.startPolling(d.job.op_id, d.job.elapsed);
                }
            } catch (e) {
                console.warn('Failed to check active jobs:', e);
            }
        }

        startPolling(opId, startElapsed = 0) {
            this._stop();
            this.activeVideoOp = opId;
            let elapsed = startElapsed;

            this.app.ui.renderMediaCard(ViewRenderer.renderVideoProcessing(elapsed), true);

            let cachedContainer = null;
            this.timers.ticker = window.setInterval(() => {
                elapsed++;
                if (!cachedContainer || !cachedContainer.isConnected) {
                    cachedContainer = document.querySelector('.media-output-container');
                }
                if (cachedContainer instanceof HTMLElement) {
                    cachedContainer.replaceChildren(ViewRenderer.renderVideoProcessing(elapsed));
                }
            }, 1000);

            this.timers.poller = window.setInterval(() => this._poll(opId), 5000);
        }

        async _poll(opId) {
            if (this._polling) return;
            this._polling = true;

            const fd = new FormData();
            fd.append('op_id', opId);

            try {
                const d = await this.app.sendAjax(APP_CONFIG.endpoints.pollMedia, fd);
                if (d.status === 'completed') {
                    this._stop();
                    this.app.ui.renderMediaCard(ViewRenderer.renderVideoPlayer(d.url));
                    this.app.ui.setLoading(false);
                    if (d.cost_deducted) {
                        this.app.ui.showStatus(`${APP_CONFIG.localization.currency} ${parseFloat(d.cost_deducted).toFixed(2)} deducted.`, 'success');
                    }
                } else if (d.status === 'failed' || d.status === 'error') {
                    throw new Error(d.message);
                }
            } catch (e) {
                this._stop();
                this.app.ui.showStatus(e instanceof Error ? e.message : 'Video processing failed.', 'danger');
                this.app.ui.setLoading(false);
            } finally {
                this._polling = false;
            }
        }

        _stop() {
            if (this.timers.ticker) window.clearInterval(this.timers.ticker);
            if (this.timers.poller) window.clearInterval(this.timers.poller);
            this.activeVideoOp = null;
            this._polling = false;
        }
    }

    class InteractionHandler {
        constructor(app) {
            this.app = app;
            this.isSubmitting = false;
            this.currentContextFiles = [];
        }

        init() {
            document.getElementById('geminiForm')?.addEventListener('submit', (e) => this.handleSubmit(e));
        }

        async handleSubmit(e) {
            e.preventDefault();
            if (this.isSubmitting) return;
            this.isSubmitting = true;

            const type = this.app.ui.els.genType?.value || 'text';
            if (typeof tinymce !== 'undefined') tinymce.triggerSave();
            const prompt = this.app.ui.els.prompt?.value.trim() || '';
            if (!prompt && type === 'text') {
                this.isSubmitting = false;
                this.app.ui.showToast('Please enter a prompt.');
                return;
            }

            this.currentContextFiles = Array.from(document.querySelectorAll('.file-chip .file-name')).map((el) => el.textContent || '');

            this.app.ui.setLoading(true);
            const fd = new FormData(this.app.ui.els.form);

            if (type === 'text') {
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
            }

            try {
                if (type === 'text') {
                    if (this.app.ui.els.streamCheck?.checked) {
                        await this.app.streamer.start(fd, this.currentContextFiles);
                    } else {
                        await this.generateText(fd);
                    }
                } else {
                    await this.generateMedia(fd);
                }
            } catch (err) {
                console.error('Generation failed:', err);
                this.app.ui.setError(err instanceof Error ? err.message : 'Generation failed.');
            } finally {
                if (type !== 'video') {
                    this.app.ui.setLoading(false);
                }
                this.isSubmitting = false;
            }
        }

        async generateText(fd) {
            this.app.ui.ensureResultCard();
            try {
                const d = await this.app.sendAjax(APP_CONFIG.endpoints.generate, fd);
                if (d.status === 'success') {
                    const body = document.getElementById('ai-response-body');
                    const raw = document.getElementById('raw-response');
                    if (body instanceof HTMLElement) {
                        const doc = new DOMParser().parseFromString(d.result || '', 'text/html');
                        body.replaceChildren(...Array.from(doc.body.childNodes));
                    }
                    if (raw instanceof HTMLTextAreaElement) raw.value = d.raw_result || '';
                    this.app.ui.enableCodeFeatures();
                    this.app.ui.scrollToBottom();
                    if (d.flash_html) this.app.ui.showServerFlash(d.flash_html);
                    this.app.ui.renderAudio(d.audio_url);

                    if (d.new_interaction_id) {
                        this.app.history.addItem({
                            id: d.new_interaction_id,
                            timestamp: d.timestamp,
                            user_input: d.user_input,
                            context_files: this.currentContextFiles
                        }, d.raw_result);
                    }
                    if (d.used_interaction_ids) this.app.history.highlightContext(d.used_interaction_ids);
                } else {
                    this.app.ui.setError(d.message || 'Generation failed.');
                }
            } catch (e) {
                this.app.ui.setError(e instanceof Error ? e.message : 'An error occurred during generation.');
            }
            this.app.uploader.clear();
        }

        async generateMedia(fd) {
            if (this.app.jobs.isActive()) {
                this.app.ui.showStatus('You have a pending video generation. Please wait.', 'warning');
                this.app.ui.setLoading(false);
                return;
            }

            try {
                const d = await this.app.sendAjax(APP_CONFIG.endpoints.generateMedia, fd);
                if (d.status === 'error') throw new Error(d.message);

                if (d.type === 'image') {
                    this.app.ui.renderMediaCard(ViewRenderer.renderImage(d.url));
                } else if (d.type === 'video') {
                    this.app.jobs.startPolling(d.op_id);
                }
                if (d.flash_html) this.app.ui.showServerFlash(d.flash_html);
            } catch (e) {
                this.app.ui.setError(e instanceof Error ? e.message : 'Media Generation Failed');
                this.app.ui.setLoading(false);
            }
            this.app.uploader.clear();
        }
    }

    class StreamHandler {
        constructor(app) {
            this.app = app;
            this.buffer = '';
            this.firstChunk = true;
            this.contextFiles = [];
        }

        async start(formData, contextFiles = []) {
            this.contextFiles = contextFiles;
            this.app.ui.ensureResultCard();
            const els = {
                body: document.getElementById('ai-response-body'),
                raw: document.getElementById('raw-response'),
                audio: document.getElementById('audio-player-container')
            };

            if (els.raw instanceof HTMLTextAreaElement) els.raw.value = '';
            if (els.audio instanceof HTMLElement) els.audio.replaceChildren();

            this.buffer = '';
            this.firstChunk = true;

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
                    try {
                        const d = await response.clone().json();
                        if (d.redirect) {
                            window.location.href = d.redirect;
                            return;
                        }
                    } catch (e) {
                        console.warn('SSE 403: Could not parse redirect body.', e);
                    }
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
                    const chunk = decoder.decode(value, { stream: true });
                    this.buffer += chunk;
                    const lines = this.buffer.split('\n');
                    this.buffer = lines.pop() || '';
                    accum = this.processLines(lines, accum, els);
                }

                if (this.buffer.trim()) {
                    accum = this.processLines([this.buffer], accum, els);
                }
                this.app.ui.enableCodeFeatures();
            } catch (e) {
                console.error('Stream error:', e);
                this.app.ui.setError('Stream Connection Lost.');
            }
            this.app.uploader.clear();
        }

        processLines(lines, accum, els) {
            lines.forEach((line) => {
                if (!line.startsWith('data: ')) return;
                try {
                    const d = JSON.parse(line.substring(6));

                    if (this.firstChunk && (d.thought || d.text)) {
                        els.body?.querySelector('.loading-skeleton')?.remove();
                        this.firstChunk = false;
                    }

                    if (d.thought) {
                        this._handleThoughtChunk(els, d.thought);
                    } else if (d.text) {
                        accum = this._handleTextChunk(els, accum, d.text);
                    }

                    if (d.error) this.app.ui.setError(d.error);
                    if (d.cost) this.app.ui.showStatus(`${APP_CONFIG.localization.currency} ${parseFloat(d.cost).toFixed(2)} deducted.`, 'success');
                    if (d.audio_url) this.app.ui.renderAudio(d.audio_url);
                    if (d.csrf_token) this.app.refreshCsrf(d.csrf_token);

                    if (d.new_interaction_id) {
                        this.app.history.addItem({
                            id: d.new_interaction_id,
                            timestamp: d.timestamp,
                            user_input: d.user_input,
                            context_files: this.contextFiles
                        }, accum);
                    }
                    if (d.used_interaction_ids) {
                        this.app.history.highlightContext(d.used_interaction_ids);
                    }
                } catch (e) {
                    console.error('Stream parse error:', e, line);
                }
            });
            return accum;
        }

        _handleThoughtChunk(els, thoughtText) {
            if (!(els.body instanceof HTMLElement) || !(els.raw instanceof HTMLTextAreaElement)) return;
            this._ensureThinkingBlock(els.body);
            const content = els.body.querySelector('.thinking-block .thinking-content');
            if (content) content.textContent += thoughtText;

            if (!els.raw.value.includes('=== THINKING PROCESS ===')) {
                els.raw.value = '=== THINKING PROCESS ===\n\n' + els.raw.value;
            }
            els.raw.value += thoughtText;
        }

        _handleTextChunk(els, accum, textChunk) {
            if (!(els.body instanceof HTMLElement) || !(els.raw instanceof HTMLTextAreaElement)) return accum;
            accum += textChunk;
            if (els.raw.value.includes('=== THINKING PROCESS ===') && !els.raw.value.includes('=== ANSWER ===')) {
                els.raw.value += '\n\n=== ANSWER ===\n\n';
            }

            const block = els.body.querySelector('.thinking-block');
            const wasOpen = block ? block.open : false;

            const parsedHtml = typeof marked !== 'undefined' ? marked.parse(accum) : accum;
            const doc = new DOMParser().parseFromString(parsedHtml, 'text/html');
            const nodes = Array.from(doc.body.childNodes);

            if (block) {
                block.open = wasOpen;
                els.body.replaceChildren(block, ...nodes);
            } else {
                els.body.replaceChildren(...nodes);
            }
            els.raw.value += textChunk;
            return accum;
        }

        _ensureThinkingBlock(bodyEl) {
            if (bodyEl.querySelector('.thinking-block')) return;
            const details = document.createElement('details');
            details.className = 'thinking-block mb-3';
            const summary = document.createElement('summary');
            summary.className = 'text-body-secondary fw-semibold small';
            summary.textContent = 'Thinking Process';
            const content = document.createElement('div');
            content.className = 'thinking-content fst-italic text-body-secondary p-2 border-start mt-1 small';
            details.append(summary, content);
            bodyEl.insertBefore(details, bodyEl.firstChild);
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
            if (!area || !(inp instanceof HTMLInputElement)) return;

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((evName) => area.addEventListener(evName, (ev) => {
                ev.preventDefault();
                ev.stopPropagation();
            }));
            ['dragenter', 'dragover'].forEach((evName) => area.addEventListener(evName, () => area.classList.add('border-primary')));
            ['dragleave', 'drop'].forEach((evName) => area.addEventListener(evName, () => area.classList.remove('border-primary')));

            area.addEventListener('drop', (e) => this.handleFiles(e.dataTransfer.files));
            inp.addEventListener('change', (e) => {
                this.handleFiles(e.target.files);
                inp.value = '';
            });
            document.getElementById('upload-list-wrapper')?.addEventListener('click', (e) => {
                const btn = e.target instanceof Element ? e.target.closest('.remove-btn') : null;
                if (btn instanceof HTMLButtonElement) this.removeFile(btn);
            });
        }

        handleFiles(files) {
            if ((files.length + document.querySelectorAll('.file-chip').length) > APP_CONFIG.limits.maxFiles) {
                this.app.ui.showStatus(`File limit reached (Max: ${APP_CONFIG.limits.maxFiles} files)`, 'warning');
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
                    if (rem instanceof HTMLElement) rem.dataset.serverFileId = r.file_id;
                    this.appendHiddenInput(r.file_id, job.id);
                } else {
                    throw new Error(r.message || 'Upload failed');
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
            ui.querySelector('.remove-btn')?.classList.remove('disabled');
            const i = document.createElement('i');
            i.className = status === 'success' ? 'bi bi-check-circle-fill text-success' : 'bi bi-exclamation-circle-fill text-danger';
            i.setAttribute('aria-hidden', 'true');
            ui.prepend(i);
            ui.classList.add(status === 'success' ? 'border-success' : 'border-danger');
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
                        modalText.value = editor ? editor.getContent() : (promptEl instanceof HTMLTextAreaElement ? promptEl.value : '');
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

        loadMore() {
            this.fetchHistory(true);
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
            const date = (typeof ts === 'string' && ts.includes(' ')) ? new Date(ts.replace(' ', 'T')) : new Date(ts);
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

        highlightContext(ids) {
            this.listEl?.querySelectorAll('.border-primary').forEach((el) => el.classList.remove('border-primary', 'bg-primary-subtle'));
            if (!ids || !ids.length) return;
            let firstMatch = null;
            ids.forEach((id) => {
                const el = this.listEl?.querySelector(`.memory-item[data-id="${id}"]`);
                if (el instanceof HTMLElement) {
                    el.classList.add('border-primary', 'bg-primary-subtle');
                    if (!firstMatch) firstMatch = el;
                }
            });
            firstMatch?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        addItem(meta, aiOutput) {
            if (!this.listEl) return;
            if (this.isEmpty) {
                this.listEl.replaceChildren();
                this.isEmpty = false;
            }
            const item = ViewRenderer.renderHistoryItem({
                unique_id: meta.id,
                user_input: meta.user_input,
                ai_output: aiOutput,
                context_files: meta.context_files
            });
            if (this.listEl.firstChild) {
                this.listEl.insertBefore(item, this.listEl.firstChild);
            } else {
                this.listEl.appendChild(item);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = new GeminiApp();
        app.init();
    });
</script>
<?= $this->endSection() ?>
