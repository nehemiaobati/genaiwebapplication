<?php
/**
 * @var string $pageTitle
 * @var string $metaDescription
 * @var string $metaImage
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
<div class="container pb-5">
    <!-- Hero Section -->
    <section id="home" class="py-5 border-bottom">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 order-2 order-lg-1 text-center text-lg-start">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill px-3 py-2 mb-3">Software Developer</span>
                <h1 class="display-5 fw-bold lh-1 mb-3">I am <span class="text-primary">Nehemia Obati</span></h1>
                <p class="lead fs-6 text-body-secondary mb-0">
                    Full-Stack Developer building scalable web ecosystems with <strong>PHP</strong>, <strong>Python</strong>, <strong>GCP</strong>, <strong>AWS</strong>, <strong>Azure</strong>, and Linux/Windows servers.
                </p>
                <div class="hstack gap-2 mt-4 justify-content-center justify-content-lg-start">
                    <a href="#portfolio" class="btn btn-primary px-4 py-2">View My Work</a>
                    <a href="<?= base_url('assets/Nehemia Obati Resume.pdf') ?>" class="btn btn-outline-secondary px-4 py-2" target="_blank" rel="noopener noreferrer">Download Resume</a>
                </div>
            </div>
            <div class="col-lg-5 order-1 order-lg-2 text-center">
                <img src="<?= base_url('assets/images/potraitwebp.webp') ?>" alt="Nehemia Obati" class="img-fluid rounded-circle border shadow-sm object-fit-cover" width="260" height="260">
            </div>
        </div>
    </section>

    <!-- Quick Navigation -->
    <div class="py-3 border-bottom mb-4">
        <nav class="nav nav-pills bg-body-tertiary p-1 rounded-pill d-inline-flex flex-wrap justify-content-center w-100" aria-label="Portfolio sections">
            <a class="nav-link rounded-pill" href="#skills">Skills</a>
            <a class="nav-link rounded-pill" href="#portfolio">Portfolio</a>
            <a class="nav-link rounded-pill" href="#work">Experience</a>
            <a class="nav-link rounded-pill" href="#education">Education</a>
            <a class="nav-link rounded-pill" href="#contact">Contact</a>
        </nav>
    </div>

    <!-- Skills Section -->
    <section id="skills" class="py-5">
        <div class="text-center mb-5">
            <h2 class="h2 fw-bold">Technical Skills</h2>
        </div>
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <article class="card bg-body-tertiary border shadow-sm h-100 p-4">
                    <h3 class="h5 fw-bold border-bottom border-primary pb-2 mb-3 text-primary">Cloud &amp; Servers</h3>
                    <ul class="list-unstyled vstack gap-2 mb-0 small text-body-secondary">
                        <li class="hstack gap-2"><i class="bi bi-cloud-check text-primary" aria-hidden="true"></i><span>Cloud Setup (GCP, AWS, Azure)</span></li>
                        <li class="hstack gap-2"><i class="bi bi-server text-primary" aria-hidden="true"></i><span>Local/Self-Hosted Servers</span></li>
                        <li class="hstack gap-2"><i class="bi bi-hdd-network text-primary" aria-hidden="true"></i><span>Linux/Windows Management</span></li>
                        <li class="hstack gap-2"><i class="bi bi-gear-wide-connected text-primary" aria-hidden="true"></i><span>IIS &amp; Apache2 Config</span></li>
                    </ul>
                </article>
            </div>
            <div class="col-12 col-md-4">
                <article class="card bg-body-tertiary border shadow-sm h-100 p-4">
                    <h3 class="h5 fw-bold border-bottom border-primary pb-2 mb-3 text-primary">Programming</h3>
                    <ul class="list-unstyled vstack gap-2 mb-0 small text-body-secondary">
                        <li class="hstack gap-2"><i class="bi bi-code-slash text-primary" aria-hidden="true"></i><span>PHP (CodeIgniter) &amp; Python (Flask)</span></li>
                        <li class="hstack gap-2"><i class="bi bi-filetype-html text-primary" aria-hidden="true"></i><span>HTML5, CSS, JavaScript</span></li>
                        <li class="hstack gap-2"><i class="bi bi-database text-primary" aria-hidden="true"></i><span>MySQL Management</span></li>
                    </ul>
                </article>
            </div>
            <div class="col-12 col-md-4">
                <article class="card bg-body-tertiary border shadow-sm h-100 p-4">
                    <h3 class="h5 fw-bold border-bottom border-primary pb-2 mb-3 text-primary">Automation</h3>
                    <ul class="list-unstyled vstack gap-2 mb-0 small text-body-secondary">
                        <li class="hstack gap-2"><i class="bi bi-robot text-primary" aria-hidden="true"></i><span>Power Automate</span></li>
                        <li class="hstack gap-2"><i class="bi bi-terminal text-primary" aria-hidden="true"></i><span>Bash Scripting</span></li>
                        <li class="hstack gap-2"><i class="bi bi-git text-primary" aria-hidden="true"></i><span>Git &amp; Version Control</span></li>
                        <li class="hstack gap-2"><i class="bi bi-check2-circle text-primary" aria-hidden="true"></i><span>Testing (Manual/Auto)</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-5">
        <div class="text-center mb-5">
            <h2 class="h2 fw-bold">Portfolio</h2>
        </div>
        <div class="row g-4">
            <?php
            $projects = [
                [
                    'title' => 'PIMIS',
                    'desc' => 'Public Investment Management System for the National Treasury. TNT/025/2020-2021.',
                    'icon' => 'bi-building-check',
                    'link' => 'https://pimisdev.treasury.go.ke/',
                ],
                [
                    'title' => 'ECIPMS',
                    'desc' => 'Automated M&E system for Kakamega County. TENDER NO. CGKK/OG/2020/2021/01.',
                    'icon' => 'bi-bar-chart-line',
                    'link' => 'https://ecipms.kingsway.co.ke/',
                ],
                [
                    'title' => 'IFMIS',
                    'desc' => 'Onsite support for IFMIS applications & E-Procurement. TNT/029/2019-2020.',
                    'icon' => 'bi-shield-lock',
                    'link' => null,
                ],
                [
                    'title' => 'Oracle Support',
                    'desc' => 'Provision of Oracle application support licenses. TNT/026/2019-2020.',
                    'icon' => 'bi-database-gear',
                    'link' => null,
                ],
            ];
            ?>
            <?php foreach ($projects as $proj): ?>
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="card bg-body-tertiary border shadow-sm h-100">
                        <div class="card-body vstack gap-3 p-4">
                            <div class="hstack gap-3 align-items-center">
                                <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                                    <i class="bi <?= esc($proj['icon'], 'attr') ?>" aria-hidden="true"></i>
                                </div>
                                <div class="vstack gap-1 overflow-hidden">
                                    <h3 class="h5 fw-bold mb-0 text-truncate"><?= esc($proj['title']) ?></h3>
                                    <span class="small text-body-secondary">Enterprise System</span>
                                </div>
                            </div>
                            <p class="card-text text-body-secondary small mb-0 flex-grow-1"><?= esc($proj['desc']) ?></p>
                            <?php if ($proj['link']): ?>
                                <div class="hstack gap-2 justify-content-end mt-auto pt-2">
                                    <a href="<?= esc($proj['link'], 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">View Project</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Work History Section -->
    <section id="work" class="py-5">
        <div class="text-center mb-5">
            <h2 class="h2 fw-bold">Work Experience</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <article class="card bg-body-tertiary border shadow-sm p-4">
                    <div class="hstack gap-3 align-items-center mb-3">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2 fs-4">
                            <i class="bi bi-briefcase" aria-hidden="true"></i>
                        </div>
                        <div class="vstack gap-1">
                            <h3 class="h5 fw-bold mb-0">ICT Support</h3>
                            <span class="small text-body-secondary">Kingsway Business Systems LTD</span>
                        </div>
                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle ms-auto">2021-01 - Current</span>
                    </div>
                    <ul class="mb-0 ps-3 small text-body-secondary vstack gap-1">
                        <li>Technical support &amp; environment setup for PIMIS, ECIPMS, IFMIS.</li>
                        <li>Infrastructure maintenance: patching, backups, monitoring.</li>
                        <li>Manual &amp; automated testing.</li>
                        <li>Documentation &amp; user training.</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- Education & Certifications -->
    <section id="education" class="py-5">
        <div class="text-center mb-5">
            <h2 class="h2 fw-bold">Education &amp; Certifications</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <article class="card h-100 bg-body-tertiary border shadow-sm text-center p-4">
                    <div class="card-body vstack gap-2 align-items-center">
                        <i class="bi bi-mortarboard fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-0">Computer Science</h3>
                        <p class="text-body-secondary small mb-2">Zetech University - Ruiru</p>
                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">Graduated: 2021-11</span>
                    </div>
                </article>
            </div>
            <div class="col-md-5">
                <article class="card h-100 bg-body-tertiary border shadow-sm text-center p-4">
                    <div class="card-body vstack gap-2 align-items-center">
                        <i class="bi bi-patch-check fs-1 text-primary" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-0">CCNA 1-3 &amp; Cyber Ops</h3>
                        <p class="text-body-secondary small mb-2">Zetech University - Ruiru</p>
                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">Completed: 2020-09</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Personal Details -->
    <section id="personal-details" class="py-5">
        <div class="row g-4">
            <div class="col-md-6">
                <article class="card bg-body-tertiary border shadow-sm p-4 text-center h-100">
                    <i class="bi bi-translate fs-2 text-primary mb-2" aria-hidden="true"></i>
                    <h2 class="h5 fw-bold mb-3">Languages</h2>
                    <div class="d-flex justify-content-center gap-2">
                        <span class="badge bg-body-secondary text-body-emphasis border">English</span>
                        <span class="badge bg-body-secondary text-body-emphasis border">Kiswahili</span>
                    </div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="card bg-body-tertiary border shadow-sm p-4 text-center h-100">
                    <i class="bi bi-star fs-2 text-primary mb-2" aria-hidden="true"></i>
                    <h2 class="h5 fw-bold mb-3">Interests</h2>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <span class="badge bg-body-secondary text-body-emphasis border">E-Sports</span>
                        <span class="badge bg-body-secondary text-body-emphasis border">Basketball</span>
                        <span class="badge bg-body-secondary text-body-emphasis border">Travelling</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- References -->
    <section id="references" class="py-5">
        <div class="text-center mb-5">
            <h2 class="h2 fw-bold">References</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <article class="card bg-body-tertiary border shadow-sm h-100 p-4 text-center">
                    <h3 class="h5 fw-bold mb-1">Kenneth Kadenge</h3>
                    <p class="text-body-secondary small mb-3">Project Manager, Kingsway Business Service Ltd.</p>
                    <div>
                        <a href="tel:0722310030" class="btn btn-sm btn-outline-secondary"><i class="bi bi-telephone-fill me-1" aria-hidden="true"></i> 0722 310 030</a>
                    </div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="card bg-body-tertiary border shadow-sm h-100 p-4 text-center">
                    <h3 class="h5 fw-bold mb-1">Dan Njiru</h3>
                    <p class="text-body-secondary small mb-3">Head of Department, Zetech University</p>
                    <div>
                        <a href="tel:0719321351" class="btn btn-sm btn-outline-secondary"><i class="bi bi-telephone-fill me-1" aria-hidden="true"></i> 0719 321 351</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="h2 fw-bold mb-3">Get In Touch</h2>
                <p class="text-body-secondary mb-4">Feel free to reach out via email or phone, or send a message using the form. Always open to discussing new projects or opportunities.</p>

                <div class="vstack gap-3">
                    <div class="hstack gap-3 p-3 rounded-3 bg-body-tertiary border">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2">
                            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h6 fw-semibold mb-0">Location</h3>
                            <span class="text-body-secondary small">00100, Nairobi Kenya</span>
                        </div>
                    </div>
                    <div class="hstack gap-3 p-3 rounded-3 bg-body-tertiary border">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2">
                            <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h6 fw-semibold mb-0">Email</h3>
                            <a href="mailto:nehemiaobati@gmail.com" class="text-decoration-none small text-body-secondary">nehemiaobati@gmail.com</a>
                        </div>
                    </div>
                    <div class="hstack gap-3 p-3 rounded-3 bg-body-tertiary border">
                        <div class="rounded-3 bg-primary-subtle text-primary-emphasis p-2">
                            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h6 fw-semibold mb-0">Phone</h3>
                            <a href="tel:+254794587533" class="text-decoration-none small text-body-secondary">+254794587533</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card bg-body-tertiary border shadow-sm p-4 p-md-5">
                    <h3 class="h4 mb-4 fw-bold">Send a Message</h3>
                    <?= form_open(url_to('portfolio.sendEmail'), ['id' => 'contactForm', 'class' => 'vstack gap-3', 'novalidate' => '']) ?>
                    <div class="form-floating">
                        <input type="text" class="form-control focus-ring <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" placeholder="Name" value="<?= esc(old('name') ?? '', 'attr') ?>" autocomplete="name" required>
                        <label for="name">Name</label>
                        <div class="invalid-feedback"><?= esc($errors['name'] ?? 'Please enter your name.') ?></div>
                    </div>
                    <div class="form-floating">
                        <input type="email" class="form-control focus-ring <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" placeholder="Email" value="<?= esc(old('email') ?? '', 'attr') ?>" autocomplete="email" required>
                        <label for="email">Email</label>
                        <div class="invalid-feedback"><?= esc($errors['email'] ?? 'Please enter a valid email.') ?></div>
                    </div>
                    <div class="form-floating">
                        <input type="text" class="form-control focus-ring <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" id="subject" name="subject" placeholder="Subject" value="<?= esc(old('subject') ?? '', 'attr') ?>" required>
                        <label for="subject">Subject</label>
                        <div class="invalid-feedback"><?= esc($errors['subject'] ?? 'Please enter a subject.') ?></div>
                    </div>
                    <div>
                        <label for="message" class="form-label fw-medium">Your Message</label>
                        <textarea class="form-control focus-ring <?= isset($errors['message']) ? 'is-invalid' : '' ?>" placeholder="Your Message" id="message" name="message" rows="5" required><?= esc(old('message') ?? '') ?></textarea>
                        <div class="invalid-feedback"><?= esc($errors['message'] ?? 'Please enter your message.') ?></div>
                    </div>
                    <div>
                        <div class="g-recaptcha" data-sitekey="<?= esc(service('recaptchaService')->getSiteKey(), 'attr') ?>"></div>
                    </div>
                    <div class="hstack gap-2 justify-content-end mt-2">
                        <button type="submit" class="btn btn-primary" id="sendMessageButton" data-loading-btn>Send Message</button>
                    </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        const contactForm = document.getElementById('contactForm');
        if (contactForm instanceof HTMLFormElement) {
            contactForm.addEventListener('submit', (e) => {
                if (!contactForm.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                contactForm.classList.add('was-validated');
            });
        }
    });
</script>
<?= $this->endSection() ?>
