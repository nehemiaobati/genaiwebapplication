<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card bg-body-tertiary border shadow-sm text-center p-4 p-md-5">
                    <div class="card-body vstack gap-3 align-items-center">
                        <i class="bi bi-envelope-x text-body-secondary display-4" aria-hidden="true"></i>
                        <h1 class="h3 fw-bold mb-0">You've Been Unsubscribed</h1>
                        <p class="text-body-secondary mb-0">
                            We're sorry to see you go. You have been successfully removed from our marketing and promotional email lists.
                        </p>
                        <p class="small text-body-secondary mb-0">
                            Note: You will still receive essential account-related emails, such as password resets and security notices.
                        </p>
                        <div class="mt-2">
                            <a href="<?= url_to('home') ?>" class="btn btn-primary px-4">Return to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
