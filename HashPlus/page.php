<?php
/** Simple static information pages (shipping, privacy, terms). */
require __DIR__ . '/includes/bootstrap.php';

$fee  = money(config('app.shipping_fee'));
$free = money(config('app.free_shipping_threshold'));

$pages = [
    'shipping' => [
        'title' => 'Shipping & Returns',
        'sections' => [
            'Delivery' => "Orders are prepared within 1–2 business days and delivered across Saudi Arabia within 2–5 business days. Standard delivery costs $fee and is free for orders over $free.",
            'Payment'  => 'You can pay by cash or card upon delivery.',
            'Returns'  => 'Unopened products in their original packaging can be returned within 14 days of delivery. Contact us with your order number to arrange a return.',
        ],
    ],
    'privacy' => [
        'title' => 'Privacy Policy',
        'sections' => [
            'What we collect' => 'We store the information you give us when you create an account, place an order or contact us: your name, email, phone number and delivery address.',
            'How we use it'   => 'Your information is used only to process and deliver your orders, answer your messages and manage your account. We never sell your data.',
            'Security'        => 'Passwords are stored as secure one-way hashes and all forms are protected against cross-site request forgery.',
        ],
    ],
    'terms' => [
        'title' => 'Terms of Service',
        'sections' => [
            'About this site' => 'This website is an academic demo project inspired by the Bvlgari brand. It is not affiliated with or endorsed by Bulgari S.p.A.',
            'Orders'          => 'Placing an order constitutes an offer to purchase. Orders are confirmed once our team has verified product availability.',
            'Pricing'         => 'All prices are listed in Saudi Riyals and include VAT.',
        ],
    ],
];

$info = $pages[input('p')] ?? null;
if (!$info) {
    http_response_code(404);
    require __DIR__ . '/partials/error.php';
    exit;
}

$pageTitle = $info['title'];
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/navbar.php';
?>
<main id="main" class="page-top">
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">Customer Care</span>
            <h1 class="section-title"><?= e($info['title']) ?></h1>
        </div>
    </section>
    <section class="container section pt-4" style="max-width: 820px;">
        <div class="card-luxury prose">
            <?php foreach ($info['sections'] as $heading => $text): ?>
                <h2><?= e($heading) ?></h2>
                <p><?= e($text) ?></p>
            <?php endforeach; ?>
            <p class="mt-4 mb-0"><a href="<?= url('contact.php') ?>" class="text-gold">Still have a question? Contact us →</a></p>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
