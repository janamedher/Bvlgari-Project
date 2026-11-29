<?php
require __DIR__ . '/includes/bootstrap.php';

$errors = [];

if (is_post()) {
    require_csrf();
    $data = [
        'name'    => input('name'),
        'email'   => input('email'),
        'subject' => input('subject'),
        'message' => input('message'),
    ];

    // Honeypot: real users never fill this hidden field.
    if (input('website') !== '') {
        redirect('contact.php');
    }

    $errors = validate($data, [
        'name'    => ['required', 'min:2', 'max:120'],
        'email'   => ['required', 'email', 'max:190'],
        'subject' => ['max:150'],
        'message' => ['required', 'min:10', 'max:3000'],
    ]);

    if (!$errors) {
        message_create($data);
        flash('success', 'Thank you! Your message has been sent, our team will reply within 24 hours.');
        redirect('contact.php');
    }
}

$user = current_user();
$submitted = $data ?? [];
$val = fn(string $k, string $fallback = '') => e($submitted[$k] ?? $fallback);

$pageTitle = 'Contact Us';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/navbar.php';
?>

<main id="main" class="page-top">
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">We are here for you</span>
            <h1 class="section-title">Contact Us</h1>
            <p class="text-muted mb-0">Questions about a fragrance, an order or a gift? Our advisors are happy to help.</p>
        </div>
    </section>

    <section class="contact-section container section pt-4">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7">
                <form method="POST" action="<?= url('contact.php') ?>" class="card-luxury luxe-form" novalidate>
                    <?= csrf_field() ?>
                    <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <h2 class="form-section-title">Send Us a Message</h2>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Your name</label>
                            <input id="name" name="name" class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>" required
                                value="<?= $val('name', $user['full_name'] ?? '') ?>">
                            <div class="invalid-feedback"><?= e($errors['name'] ?? '') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Your email</label>
                            <input id="email" type="email" name="email" class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>" required
                                value="<?= $val('email', $user['email'] ?? '') ?>">
                            <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label">Subject <span class="text-muted">(optional)</span></label>
                            <input id="subject" name="subject" class="form-control" maxlength="150" value="<?= $val('subject') ?>">
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">Message</label>
                            <textarea id="message" name="message" rows="6" class="form-control<?= isset($errors['message']) ? ' is-invalid' : '' ?>"
                                required minlength="10" maxlength="3000"><?= $val('message') ?></textarea>
                            <div class="invalid-feedback"><?= e($errors['message'] ?? '') ?></div>
                        </div>
                    </div>

                    <button type="submit" class="btn-gold w-100 mt-4"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="card-luxury h-100">
                    <h2 class="form-section-title">Our Information</h2>
                    <ul class="list-unstyled contact-list">
                        <li><i class="fas fa-envelope"></i><div><span>Email</span><a href="mailto:info@bvlgari.com">info@bvlgari.com</a></div></li>
                        <li><i class="fas fa-phone"></i><div><span>Phone</span><a href="tel:+966123456789">+966 123 456 789</a></div></li>
                        <li><i class="fas fa-location-dot"></i><div><span>Location</span>Riyadh, Saudi Arabia</div></li>
                        <li><i class="fas fa-clock"></i><div><span>Hours</span>Sat – Thu, 10:00 – 22:00</div></li>
                    </ul>

                    <div class="map-frame">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11599.99967202302!2d46.6710636737568!3d24.697677465365857!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03f393845c43%3A0x62a8742b6a0378b2!2z2KfZhNix2YrYp9mG2Iwg2YXYrdin2K3Ysw!5e0!3m2!1sar!2ssa!4v1700000000000!5m2!1sar!2ssa"
                            title="Map of Riyadh" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
