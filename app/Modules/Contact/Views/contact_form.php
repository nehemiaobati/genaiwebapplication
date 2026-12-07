<?php
/**
 * @var string $pageTitle
 * @var string $metaDescription
 * @var string $canonicalUrl
 * @var string $robotsTag
 */
$errors = session()->getFlashdata('errors') ?? [];
?>
<?= $this->extend('layouts/default') ?>

<?= $this->section('styles') ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card bg-body-tertiary border shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-envelope-heart-fill text-primary fs-1" aria-hidden="true"></i>
                            <h1 class="h2 fw-bold mt-3 mb-2">Get in Touch</h1>
                            <p class="text-body-secondary mb-0">Have a question, a project idea, or need support? Fill out the form below and we will get back to you shortly.</p>
                        </div>

                        <?= form_open(url_to('contact.send'), ['id' => 'contactForm', 'class' => 'vstack gap-3', 'novalidate' => '']) ?>
                        <div class="form-floating">
                            <input type="text" class="form-control focus-ring <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" placeholder="Your Name" value="<?= esc(old('name') ?? '', 'attr') ?>" autocomplete="name" required>
                            <label for="name">Name</label>
                            <div class="invalid-feedback"><?= esc($errors['name'] ?? 'Please enter your name.') ?></div>
                        </div>

                        <div class="form-floating">
                            <input type="email" class="form-control focus-ring <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" placeholder="Your Email" value="<?= esc(old('email') ?? '', 'attr') ?>" autocomplete="email" required>
                            <label for="email">Email</label>
                            <div class="invalid-feedback"><?= esc($errors['email'] ?? 'Please enter a valid email address.') ?></div>
                        </div>

                        <div class="form-floating">
                            <input type="text" class="form-control focus-ring <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" id="subject" name="subject" placeholder="Subject" value="<?= esc(old('subject') ?? '', 'attr') ?>" required>
                            <label for="subject">Subject</label>
                            <div class="invalid-feedback"><?= esc($errors['subject'] ?? 'Please enter a subject.') ?></div>
                        </div>

                        <div>
                            <label for="message" class="form-label fw-medium">Message</label>
                            <textarea class="form-control focus-ring <?= isset($errors['message']) ? 'is-invalid' : '' ?>" id="message" name="message" rows="5" placeholder="Your Message" required><?= esc(old('message') ?? '') ?></textarea>
                            <div class="invalid-feedback"><?= esc($errors['message'] ?? 'Please enter your message.') ?></div>
                        </div>

                        <div>
                            <div class="g-recaptcha" data-sitekey="<?= esc(service('recaptchaService')->getSiteKey(), 'attr') ?>"></div>
                        </div>

                        <div class="hstack gap-2 justify-content-end mt-2">
                            <a href="<?= url_to('landing') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary" id="sendMessageButton" data-loading-btn>Send Message</button>
                        </div>
                        <?= form_close() ?>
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
        const contactForm = document.getElementById('contactForm');
        if (!(contactForm instanceof HTMLFormElement)) {
            return;
        }
        contactForm.addEventListener('submit', (e) => {
            if (!contactForm.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            contactForm.classList.add('was-validated');
        });
    });
</script>
<?= $this->endSection() ?>
