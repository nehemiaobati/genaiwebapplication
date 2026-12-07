<?php
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-4">
    <div class="container">
        <div class="row g-4 justify-content-center" id="cryptoLayoutRow">
            <!-- Search Form -->
            <div class="col-lg-8">
                <div class="card bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h1 class="h4 fs-4 fw-bold mb-1">
                                <i class="bi bi-wallet2 text-primary me-2" aria-hidden="true"></i>CryptoQuery
                            </h1>
                            <p class="small text-body-secondary mb-0">Real-time on-chain explorer for Bitcoin &amp; Litecoin.</p>
                        </div>

                        <form id="cryptoQueryForm" action="<?= url_to('crypto.query') ?>" method="post" class="vstack gap-3" novalidate>
                            <?= csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select focus-ring <?= isset($errors['asset']) ? 'is-invalid' : '' ?>" id="asset" name="asset" required>
                                            <option value="" selected disabled>Select Asset</option>
                                            <option value="btc" <?= old('asset') == 'btc' ? 'selected' : '' ?>>Bitcoin (BTC)</option>
                                            <option value="ltc" <?= old('asset') == 'ltc' ? 'selected' : '' ?>>Litecoin (LTC)</option>
                                        </select>
                                        <label for="asset">Network</label>
                                        <div class="invalid-feedback"><?= esc($errors['asset'] ?? 'Please select a network.') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select focus-ring <?= isset($errors['query_type']) ? 'is-invalid' : '' ?>" id="query_type" name="query_type" required>
                                            <option value="" selected disabled>Select Type</option>
                                            <option value="balance" <?= old('query_type') == 'balance' ? 'selected' : '' ?>>Check Balance</option>
                                            <option value="tx" <?= old('query_type') == 'tx' ? 'selected' : '' ?>>View Transactions</option>
                                        </select>
                                        <label for="query_type">Query Type</label>
                                        <div class="invalid-feedback"><?= esc($errors['query_type'] ?? 'Please select a query type.') ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating">
                                <input type="text" class="form-control focus-ring <?= isset($errors['address']) ? 'is-invalid' : '' ?>" id="address" name="address" placeholder="Wallet Address" value="<?= esc(old('address') ?? '', 'attr') ?>" required>
                                <label for="address">Wallet Address</label>
                                <div class="invalid-feedback"><?= esc($errors['address'] ?? 'Please enter a valid wallet address.') ?></div>
                            </div>

                            <div class="form-floating <?= old('query_type') == 'tx' ? '' : 'd-none' ?>" id="limit-field">
                                <input type="number" class="form-control focus-ring <?= isset($errors['limit']) ? 'is-invalid' : '' ?>" id="limit" name="limit" placeholder="Limit" value="<?= esc(old('limit', 10), 'attr') ?>" min="1" max="50">
                                <label for="limit">Limit Transactions (Max 50)</label>
                                <div class="invalid-feedback"><?= esc($errors['limit'] ?? 'Limit must be between 1 and 50.') ?></div>
                            </div>

                            <div class="hstack gap-2 justify-content-end mt-2">
                                <button type="submit" id="cryptoSearchSubmit" class="btn btn-primary px-4">
                                    <i class="bi bi-search me-1" aria-hidden="true"></i> Search Blockchain
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Results Container -->
            <div class="col-lg-8 <?= session()->getFlashdata('result') ? '' : 'd-none' ?>" id="crypto-results-container">
                <?php if ($result = session()->getFlashdata('result')): ?>
                    <article class="card bg-body-tertiary border shadow-sm" id="results-section">
                        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
                            <h2 class="h5 fw-bold mb-0"><i class="bi bi-list-check text-primary me-2" aria-hidden="true"></i>Results</h2>
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill">
                                <?= esc(strtoupper((string) ($result['asset'] ?? 'Unknown'))) ?>
                            </span>
                        </div>

                        <div class="card-body p-4 vstack gap-4">
                            <div>
                                <span class="d-block small text-body-secondary text-uppercase fw-semibold mb-1">Address Queried</span>
                                <div class="hstack gap-2 bg-body p-2 rounded border">
                                    <span class="text-truncate small flex-grow-1" id="res-address"><?= esc($result['address'] ?? 'N/A') ?></span>
                                    <button type="button" class="btn btn-outline-secondary btn-sm flex-shrink-0" data-copy-text="<?= esc($result['address'] ?? '', 'attr') ?>" aria-label="Copy wallet address" data-bs-toggle="tooltip" data-bs-title="Copy Address">
                                        <i class="bi bi-clipboard" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <?php if (isset($result['balance'])): ?>
                                <div class="bg-body border-start border-4 border-primary rounded p-4 text-center">
                                    <p class="small text-body-secondary text-uppercase fw-semibold mb-1">Confirmed Balance</p>
                                    <div class="h2 fw-bold text-primary mb-0"><?= esc($result['balance']) ?></div>
                                </div>
                            <?php elseif (isset($result['transactions'])): ?>
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h3 class="h6 fw-bold mb-0">Transaction History</h3>
                                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"><?= count($result['transactions']) ?> Found</span>
                                    </div>

                                    <?php if (!empty($result['transactions'])): ?>
                                        <div class="accordion" id="transactionsAccordion">
                                            <?php foreach ($result['transactions'] as $index => $tx): ?>
                                                <div class="accordion-item">
                                                    <h4 class="accordion-header" id="heading<?= $index ?>">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $index ?>">
                                                            <span class="fw-bold me-2">#<?= $index + 1 ?></span>
                                                            <span class="text-body-secondary text-truncate flex-grow-1 me-3 small"><?= esc($tx['hash']) ?></span>
                                                            <span class="small text-body-secondary flex-shrink-0"><?= esc($tx['time'] ?? '') ?></span>
                                                        </button>
                                                    </h4>
                                                    <div id="collapse<?= $index ?>" class="accordion-collapse collapse" data-bs-parent="#transactionsAccordion">
                                                        <div class="accordion-body bg-body-tertiary vstack gap-3">
                                                            <div>
                                                                <span class="d-block small fw-semibold text-body-secondary mb-1">Transaction Hash</span>
                                                                <div class="hstack gap-2">
                                                                    <span class="small text-break flex-grow-1"><?= esc($tx['hash']) ?></span>
                                                                    <button type="button" class="btn btn-outline-secondary btn-sm flex-shrink-0" data-copy-text="<?= esc($tx['hash'], 'attr') ?>" aria-label="Copy transaction hash" data-bs-toggle="tooltip" data-bs-title="Copy Hash">
                                                                        <i class="bi bi-clipboard" aria-hidden="true"></i>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <div class="row g-2">
                                                                <div class="col-6 col-md-4">
                                                                    <div class="p-2 bg-body border rounded text-center">
                                                                        <div class="small text-body-secondary">Block</div>
                                                                        <div class="fw-bold small"><?= esc($tx['block_height'] ?? $tx['block_id'] ?? 'Pending') ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 col-md-4">
                                                                    <div class="p-2 bg-body border rounded text-center">
                                                                        <div class="small text-body-secondary">Fee</div>
                                                                        <div class="fw-bold small"><?= esc($tx['fee'] ?? '0') ?></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div>
                                                                <h5 class="small text-uppercase text-body-secondary fw-semibold mb-2">Flow</h5>
                                                                <ul class="list-group">
                                                                    <li class="list-group-item bg-danger-subtle text-danger-emphasis">
                                                                        <span class="small fw-bold d-block mb-1">FROM</span>
                                                                        <?php foreach ((array) ($tx['sending_addresses'] ?? []) as $s_addr): ?>
                                                                            <div class="small text-truncate"><?= esc($s_addr) ?></div>
                                                                        <?php endforeach; ?>
                                                                    </li>
                                                                    <li class="list-group-item bg-success-subtle text-success-emphasis">
                                                                        <span class="small fw-bold d-block mb-1">TO</span>
                                                                        <?php foreach ((array) ($tx['receiving_addresses'] ?? []) as $r_addr): ?>
                                                                            <div class="hstack gap-2 justify-content-between">
                                                                                <span class="small text-truncate"><?= esc($r_addr['address'] ?? 'N/A') ?></span>
                                                                                <span class="fw-bold small flex-shrink-0"><?= esc($r_addr['amount'] ?? '0') ?></span>
                                                                            </div>
                                                                        <?php endforeach; ?>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="bg-body border rounded text-center py-4">
                                            <i class="bi bi-search fs-2 text-body-secondary mb-2 d-block" aria-hidden="true"></i>
                                            <p class="fw-semibold mb-1">No Transactions Found</p>
                                            <p class="small text-body-secondary mb-0">We couldn't find any transactions for this address within the specified limit.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    'use strict';

    class RequestQueue {
        constructor() {
            this.queue = [];
            this.processing = false;
        }

        enqueue(fn) {
            return new Promise((resolve, reject) => {
                this.queue.push({ fn, resolve, reject });
                this.process();
            });
        }

        async process() {
            if (this.processing || this.queue.length === 0) return;
            this.processing = true;
            const { fn, resolve, reject } = this.queue.shift();
            try {
                resolve(await fn());
            } catch (e) {
                reject(e);
            }
            this.processing = false;
            this.process();
        }
    }

    class CryptoApp {
        constructor() {
            this.requestQueue = new RequestQueue();
            this.form = document.getElementById('cryptoQueryForm');
            this.resultsContainer = document.getElementById('crypto-results-container');
            this.init();
        }

        init() {
            if (this.form instanceof HTMLFormElement) {
                this.form.addEventListener('submit', (e) => this.handleSubmit(e));
            }

            const queryType = document.getElementById('query_type');
            const limitField = document.getElementById('limit-field');
            if (queryType instanceof HTMLSelectElement && limitField instanceof HTMLElement) {
                const toggle = () => limitField.classList.toggle('d-none', queryType.value !== 'tx');
                queryType.addEventListener('change', toggle);
                toggle();
            }
        }

        async _handleAjaxResponse(res) {
            const contentType = res.headers.get('content-type') || '';
            let json = null;
            if (contentType.includes('application/json')) {
                json = await res.json();
            }

            if (json) {
                const token = json.csrf_token || json.token || res.headers.get('X-CSRF-TOKEN');
                if (typeof token === 'string' && token !== '') {
                    window.updateCSRFToken(token);
                }
            }

            if (!res.ok) {
                if (json?.redirect) {
                    window.location.href = json.redirect;
                    throw new Error('Redirecting...');
                }
                throw new Error(json?.message || json?.error || `HTTP Error: ${res.status}`);
            }

            if (!json) {
                throw new Error('Unexpected non-JSON response from server.');
            }

            if (json.status === 'error') {
                if (json.redirect) {
                    window.location.href = json.redirect;
                    throw new Error('Redirecting...');
                }
                throw new Error(json.message || 'Unknown error occurred');
            }

            return json;
        }

        async sendAjax(url, data) {
            return this.requestQueue.enqueue(async () => {
                const csrfNameMeta = document.querySelector('meta[name="csrf-name"]');
                const csrfName = csrfNameMeta instanceof HTMLMetaElement ? csrfNameMeta.content : 'csrf_token';
                if (!data.has(csrfName)) {
                    data.append(csrfName, window.getCSRFToken());
                }

                const res = await fetch(url, {
                    method: 'POST',
                    body: data,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': window.getCSRFToken()
                    }
                });
                return await this._handleAjaxResponse(res);
            });
        }

        async handleSubmit(e) {
            e.preventDefault();
            if (!(this.form instanceof HTMLFormElement)) return;

            if (!this.form.checkValidity()) {
                this.form.classList.add('was-validated');
                return;
            }
            this.form.classList.add('was-validated');

            const btn = document.getElementById('cryptoSearchSubmit');
            if (!(btn instanceof HTMLButtonElement)) return;

            const originalNodes = Array.from(btn.childNodes).map((n) => n.cloneNode(true));
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm me-2';
            spinner.setAttribute('role', 'status');
            spinner.setAttribute('aria-hidden', 'true');

            btn.disabled = true;
            btn.replaceChildren(spinner, document.createTextNode('Searching Chain...'));

            document.querySelectorAll('.alert.generated-alert').forEach((el) => el.remove());

            try {
                const fd = new FormData(this.form);
                const response = await this.sendAjax(this.form.action, fd);

                if (response.status === 'success') {
                    this.renderResults(response.result);
                    if (response.message) {
                        this.showAlert(response.message, 'success');
                    }
                }
            } catch (err) {
                console.error('Crypto query failed:', err);
                this.showAlert(err instanceof Error ? err.message : 'Request failed.', 'error');
            } finally {
                btn.disabled = false;
                btn.replaceChildren(...originalNodes);
            }
        }

        createCopyButton(value, label) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-outline-secondary btn-sm flex-shrink-0';
            btn.setAttribute('data-copy-text', value);
            btn.setAttribute('aria-label', label);
            btn.setAttribute('data-bs-toggle', 'tooltip');
            btn.setAttribute('data-bs-title', label);
            const icon = document.createElement('i');
            icon.className = 'bi bi-clipboard';
            icon.setAttribute('aria-hidden', 'true');
            btn.appendChild(icon);
            new bootstrap.Tooltip(btn);
            return btn;
        }

        renderResults(data) {
            if (!(this.resultsContainer instanceof HTMLElement)) return;

            const card = document.createElement('article');
            card.className = 'card bg-body-tertiary border shadow-sm';
            card.id = 'results-section';

            const header = document.createElement('div');
            header.className = 'card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3';

            const h2 = document.createElement('h2');
            h2.className = 'h5 fw-bold mb-0';
            const checkIcon = document.createElement('i');
            checkIcon.className = 'bi bi-list-check text-primary me-2';
            checkIcon.setAttribute('aria-hidden', 'true');
            h2.append(checkIcon, document.createTextNode('Results'));

            const badge = document.createElement('span');
            badge.className = 'badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill';
            badge.textContent = String(data.asset || 'Unknown').toUpperCase();
            header.append(h2, badge);

            const body = document.createElement('div');
            body.className = 'card-body p-4 vstack gap-4';

            // Address Queried
            const addrWrap = document.createElement('div');
            const addrLabel = document.createElement('span');
            addrLabel.className = 'd-block small text-body-secondary text-uppercase fw-semibold mb-1';
            addrLabel.textContent = 'Address Queried';

            const addrBox = document.createElement('div');
            addrBox.className = 'hstack gap-2 bg-body p-2 rounded border';
            const addrVal = document.createElement('span');
            addrVal.className = 'text-truncate small flex-grow-1';
            addrVal.textContent = data.address || 'N/A';
            addrBox.append(addrVal);
            if (data.address) {
                addrBox.append(this.createCopyButton(data.address, 'Copy Address'));
            }
            addrWrap.append(addrLabel, addrBox);
            body.appendChild(addrWrap);

            if (data.balance !== undefined) {
                const balBox = document.createElement('div');
                balBox.className = 'bg-body border-start border-4 border-primary rounded p-4 text-center';
                const balLabel = document.createElement('p');
                balLabel.className = 'small text-body-secondary text-uppercase fw-semibold mb-1';
                balLabel.textContent = 'Confirmed Balance';
                const balAmount = document.createElement('div');
                balAmount.className = 'h2 fw-bold text-primary mb-0';
                balAmount.textContent = String(data.balance);
                balBox.append(balLabel, balAmount);
                body.appendChild(balBox);
            } else if (Array.isArray(data.transactions)) {
                const txWrap = document.createElement('div');
                const txHeader = document.createElement('div');
                txHeader.className = 'd-flex justify-content-between align-items-center mb-3';
                const txTitle = document.createElement('h3');
                txTitle.className = 'h6 fw-bold mb-0';
                txTitle.textContent = 'Transaction History';
                const countBadge = document.createElement('span');
                countBadge.className = 'badge bg-primary-subtle text-primary-emphasis border border-primary-subtle';
                countBadge.textContent = `${data.transactions.length} Found`;
                txHeader.append(txTitle, countBadge);
                txWrap.appendChild(txHeader);

                if (data.transactions.length > 0) {
                    const accordion = document.createElement('div');
                    accordion.className = 'accordion';
                    accordion.id = 'transactionsAccordion';

                    data.transactions.forEach((tx, index) => {
                        const item = document.createElement('div');
                        item.className = 'accordion-item';

                        const h4 = document.createElement('h4');
                        h4.className = 'accordion-header';
                        h4.id = `heading${index}`;

                        const accBtn = document.createElement('button');
                        accBtn.className = 'accordion-button collapsed';
                        accBtn.type = 'button';
                        accBtn.setAttribute('data-bs-toggle', 'collapse');
                        accBtn.setAttribute('data-bs-target', `#collapse${index}`);

                        const numSpan = document.createElement('span');
                        numSpan.className = 'fw-bold me-2';
                        numSpan.textContent = `#${index + 1}`;
                        const hashSpan = document.createElement('span');
                        hashSpan.className = 'text-body-secondary text-truncate flex-grow-1 me-3 small';
                        hashSpan.textContent = tx.hash || '';
                        const timeSpan = document.createElement('span');
                        timeSpan.className = 'small text-body-secondary flex-shrink-0';
                        timeSpan.textContent = tx.time || '';
                        accBtn.append(numSpan, hashSpan, timeSpan);
                        h4.appendChild(accBtn);

                        const collapse = document.createElement('div');
                        collapse.id = `collapse${index}`;
                        collapse.className = 'accordion-collapse collapse';
                        collapse.setAttribute('data-bs-parent', '#transactionsAccordion');

                        const accBody = document.createElement('div');
                        accBody.className = 'accordion-body bg-body-tertiary vstack gap-3';

                        // Hash row
                        const hashRow = document.createElement('div');
                        const hashLabel = document.createElement('span');
                        hashLabel.className = 'd-block small fw-semibold text-body-secondary mb-1';
                        hashLabel.textContent = 'Transaction Hash';
                        const hashBox = document.createElement('div');
                        hashBox.className = 'hstack gap-2';
                        const fullHash = document.createElement('span');
                        fullHash.className = 'small text-break flex-grow-1';
                        fullHash.textContent = tx.hash || '';
                        hashBox.append(fullHash);
                        if (tx.hash) {
                            hashBox.append(this.createCopyButton(tx.hash, 'Copy Hash'));
                        }
                        hashRow.append(hashLabel, hashBox);

                        // Block & Fee
                        const metricsRow = document.createElement('div');
                        metricsRow.className = 'row g-2';
                        const makeMetric = (lbl, val) => {
                            const col = document.createElement('div');
                            col.className = 'col-6 col-md-4';
                            const box = document.createElement('div');
                            box.className = 'p-2 bg-body border rounded text-center';
                            const l = document.createElement('div');
                            l.className = 'small text-body-secondary';
                            l.textContent = lbl;
                            const v = document.createElement('div');
                            v.className = 'fw-bold small';
                            v.textContent = String(val);
                            box.append(l, v);
                            col.appendChild(box);
                            return col;
                        };
                        metricsRow.append(
                            makeMetric('Block', tx.block_height ?? tx.block_id ?? 'Pending'),
                            makeMetric('Fee', tx.fee ?? '0')
                        );

                        // Flow
                        const flowWrap = document.createElement('div');
                        const flowTitle = document.createElement('h5');
                        flowTitle.className = 'small text-uppercase text-body-secondary fw-semibold mb-2';
                        flowTitle.textContent = 'Flow';
                        const list = document.createElement('ul');
                        list.className = 'list-group';

                        const fromLi = document.createElement('li');
                        fromLi.className = 'list-group-item bg-danger-subtle text-danger-emphasis';
                        const fromHdr = document.createElement('span');
                        fromHdr.className = 'small fw-bold d-block mb-1';
                        fromHdr.textContent = 'FROM';
                        fromLi.appendChild(fromHdr);
                        (Array.isArray(tx.sending_addresses) ? tx.sending_addresses : []).forEach((sAddr) => {
                            const d = document.createElement('div');
                            d.className = 'small text-truncate';
                            d.textContent = String(sAddr);
                            fromLi.appendChild(d);
                        });

                        const toLi = document.createElement('li');
                        toLi.className = 'list-group-item bg-success-subtle text-success-emphasis';
                        const toHdr = document.createElement('span');
                        toHdr.className = 'small fw-bold d-block mb-1';
                        toHdr.textContent = 'TO';
                        toLi.appendChild(toHdr);
                        (Array.isArray(tx.receiving_addresses) ? tx.receiving_addresses : []).forEach((r) => {
                            const row = document.createElement('div');
                            row.className = 'hstack gap-2 justify-content-between';
                            const a = document.createElement('span');
                            a.className = 'small text-truncate';
                            a.textContent = r.address || 'N/A';
                            const amt = document.createElement('span');
                            amt.className = 'fw-bold small flex-shrink-0';
                            amt.textContent = String(r.amount || '0');
                            row.append(a, amt);
                            toLi.appendChild(row);
                        });

                        list.append(fromLi, toLi);
                        flowWrap.append(flowTitle, list);

                        accBody.append(hashRow, metricsRow, flowWrap);
                        collapse.appendChild(accBody);
                        item.append(h4, collapse);
                        accordion.appendChild(item);
                    });

                    txWrap.appendChild(accordion);
                } else {
                    const empty = document.createElement('div');
                    empty.className = 'bg-body border rounded text-center py-4';
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-search fs-2 text-body-secondary mb-2 d-block';
                    icon.setAttribute('aria-hidden', 'true');
                    const p1 = document.createElement('p');
                    p1.className = 'fw-semibold mb-1';
                    p1.textContent = 'No Transactions Found';
                    const p2 = document.createElement('p');
                    p2.className = 'small text-body-secondary mb-0';
                    p2.textContent = "We couldn't find any transactions for this address within the specified limit.";
                    empty.append(icon, p1, p2);
                    txWrap.appendChild(empty);
                }
                body.appendChild(txWrap);
            }

            card.append(header, body);
            this.resultsContainer.replaceChildren(card);
            this.resultsContainer.classList.remove('d-none');

            window.setTimeout(() => {
                this.resultsContainer?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }

        showAlert(msg, type = 'error') {
            document.querySelectorAll('.alert.generated-alert').forEach((el) => el.remove());

            const alertEl = document.createElement('div');
            alertEl.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show generated-alert shadow-sm mb-3`;
            alertEl.setAttribute('role', 'alert');

            const inner = document.createElement('div');
            inner.className = 'hstack gap-2 align-items-center';
            const icon = document.createElement('i');
            icon.className = `bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'} flex-shrink-0`;
            icon.setAttribute('aria-hidden', 'true');
            const text = document.createElement('span');
            text.textContent = String(msg);
            inner.append(icon, text);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close';
            closeBtn.setAttribute('data-bs-dismiss', 'alert');
            closeBtn.setAttribute('aria-label', 'Close');

            alertEl.append(inner, closeBtn);

            const container = document.querySelector('#cryptoLayoutRow .col-lg-8');
            if (container instanceof HTMLElement) {
                container.prepend(alertEl);
                alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        new CryptoApp();
    });
</script>
<?= $this->endSection() ?>
