<?php

/**
 * Cookie consent banner partial.
 *
 * @var \CodeIgniter\View\View $this
 */
?>
<div id="cookieConsentBanner" class="bg-body-tertiary text-body border-top shadow-lg position-fixed bottom-0 start-0 end-0 z-3 p-3 d-none" role="region" aria-label="Cookie consent">
    <div class="container">
        <div class="d-md-flex align-items-center justify-content-between gap-3">
            <p class="small text-body-secondary mb-3 mb-md-0">
                This website uses cookies to ensure you get the best experience on our website. This includes cookies necessary for the website's operation, security, and to comply with our legal obligations.
                <a href="<?= url_to('privacy') ?>" class="fw-semibold text-decoration-none">Learn more</a>.
            </p>
            <div class="flex-shrink-0">
                <form action="<?= url_to('cookie.accept') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" id="acceptCookies" class="btn btn-primary btn-sm px-3 fw-semibold">Accept</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        const banner = document.getElementById('cookieConsentBanner');
        if (!(banner instanceof HTMLElement)) {
            return;
        }

        banner.classList.remove('d-none');

        const form = banner.querySelector('form');
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            if (!(submitBtn instanceof HTMLButtonElement)) {
                return;
            }

            const originalLabel = submitBtn.textContent ?? 'Accept';
            const spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm me-2';
            spinner.setAttribute('role', 'status');
            spinner.setAttribute('aria-hidden', 'true');

            submitBtn.disabled = true;
            submitBtn.replaceChildren(spinner, document.createTextNode('Accepting...'));

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': window.getCSRFToken()
                    }
                });

                const data = await response.json();
                if (typeof data.csrf_token === 'string' && data.csrf_token !== '') {
                    window.updateCSRFToken(data.csrf_token);
                }

                if (data.status === 'success') {
                    banner.classList.add('d-none');
                } else {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalLabel;
                    window.showFeedbackToast(data.message || 'Unable to save cookie preference.');
                }
            } catch (error) {
                console.error('Error accepting cookies:', error);
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
                window.showFeedbackToast('Network error while saving cookie preference.');
            }
        });
    });
</script>
