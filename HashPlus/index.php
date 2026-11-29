<?php
require __DIR__ . '/includes/bootstrap.php';

// Old links used index.php?q=… for search - keep them working.
if (input('q') !== '') {
    redirect('shop.php?q=' . urlencode(input('q')));
}

$featured = product_list(['featured' => true, 'limit' => 4]);
if (count($featured) < 4) {
    $featured = product_list(['limit' => 4]);
}

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/navbar.php';
?>

<main id="main">
    <section class="hero-section">
        <video autoplay muted loop playsinline class="hero-bg" poster="<?= asset('assets/video/perfume-bg-poster.jpg') ?>">
            <source src="<?= asset('assets/video/perfume-bg.mp4') ?>" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <span class="eyebrow">Roma · Since 1884</span>
            <h1 class="hero-title">Bvlgari Collection</h1>
            <p class="hero-subtitle">Discover the essence of refined elegance in every drop</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="#perfumes" class="hero-btn">Explore Collection</a>
                <a href="#our-heritage" class="hero-btn hero-btn-ghost">Our Heritage</a>
            </div>
            <a href="#perfumes" class="scroll-indicator" aria-label="Scroll to collection"><i class="fas fa-chevron-down"></i></a>
        </div>
    </section>

    <section class="perks container">
        <div class="perk"><i class="fas fa-truck-fast"></i>
            <div><strong>Free shipping</strong><span>On orders over <?= money(config('app.free_shipping_threshold')) ?></span></div>
        </div>
        <div class="perk"><i class="fas fa-certificate"></i>
            <div><strong>100% authentic</strong><span>Sourced directly from the Maison</span></div>
        </div>
        <div class="perk"><i class="fas fa-gift"></i>
            <div><strong>Signature gifting</strong><span>Complimentary luxury wrapping</span></div>
        </div>
        <div class="perk"><i class="fas fa-rotate-left"></i>
            <div><strong>Easy returns</strong><span>14 days on unopened items</span></div>
        </div>
    </section>

    <section id="perfumes" class="container section">
        <header class="section-header reveal">
            <span class="eyebrow">The Collection</span>
            <h2 class="section-title">Signature Fragrances</h2>
            <p class="text-muted">Precious compositions inspired by the colours and light of Rome.</p>
        </header>

        <?php if ($featured): ?>
            <div class="product-grid">
                <?php foreach ($featured as $product): ?>
                    <?php require __DIR__ . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5">
                <a href="<?= url('shop.php') ?>" class="btn-outline-gold btn-lg-pill">View all perfumes <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-spray-can-sparkles"></i>
                <p>No perfumes yet. Run <code>php database/install.php</code> to add the demo collection.</p>
            </div>
        <?php endif; ?>
    </section>

    <section id="our-heritage" class="section">
        <div class="container">
            <header class="section-header reveal">
                <span class="eyebrow">Since 1884</span>
                <h2 class="section-title heritage-main-title">Our Roman Heritage</h2>
                <p class="text-muted">A legacy of excellence woven with the eternal beauty of Rome.</p>
            </header>

            <div class="heritage-timeline">
                <div class="timeline-item right-side reveal">
                    <div class="timeline-content card-luxury">
                        <span class="timeline-year">1884</span>
                        <h3>The Eternal Roots</h3>
                        <p>Bvlgari’s journey began in the heart of Rome, established by Sotirios Voulgaris. We drew
                            inspiration from the monumental beauty of ancient Roman architecture, marking the birth of a
                            House defined by unwavering Italian craftsmanship.</p>
                    </div>
                    <div class="timeline-media">
                        <img src="<?= asset('assets/images/heritage/sotirios-voulgaris.jpg') ?>" alt="Bvlgari founder Sotirios Voulgaris" loading="lazy">
                    </div>
                </div>

                <div class="timeline-item left-side reveal">
                    <div class="timeline-media">
                        <img src="<?= asset('assets/images/heritage/via-condotti-store.jpg') ?>" alt="The historic S. Bulgari boutique on Via Condotti, Rome" loading="lazy">
                    </div>
                    <div class="timeline-content card-luxury">
                        <span class="timeline-year">1905</span>
                        <h3>Via Condotti</h3>
                        <p>The flagship boutique opened on Rome’s Via Condotti, still the beating heart of the Maison
                            today, and a destination for lovers of Italian jewellery from around the world.</p>
                    </div>
                </div>

                <div class="timeline-item right-side reveal">
                    <div class="timeline-content card-luxury">
                        <span class="timeline-year">1950s – 1960s</span>
                        <h3>The Dolce Vita Era</h3>
                        <p>In the famed "Dolce Vita," Bvlgari became synonymous with stardom and bold style. We broke
                            traditional jewellery rules by daringly combining vibrant colored gemstones in unprecedented
                            ways.</p>
                    </div>
                    <div class="timeline-media">
                        <img src="<?= asset('assets/images/heritage/elizabeth-taylor-bvlgari.jpg') ?>" alt="Elizabeth Taylor wearing Bvlgari during the Dolce Vita" loading="lazy">
                    </div>
                </div>

                <div class="timeline-item left-side reveal">
                    <div class="timeline-media">
                        <img src="<?= asset('assets/images/heritage/serpenti-close-up-dark.jpg') ?>" alt="Bvlgari Serpenti iconic necklace" loading="lazy">
                    </div>
                    <div class="timeline-content card-luxury">
                        <span class="timeline-year">The Icon</span>
                        <h3>The Serpenti Emblem</h3>
                        <p>Serpenti, the immortal serpent from ancient Roman myths, is an embodiment of power and
                            transformation. This ever-evolving emblem represents our iconic signature across jewellery
                            and perfumery, a symbol of endless innovation.</p>
                    </div>
                </div>

                <div class="timeline-item right-side reveal">
                    <div class="timeline-content card-luxury">
                        <span class="timeline-year">The Future</span>
                        <h3>The Art of High Perfumery</h3>
                        <p>Bvlgari expanded its luxurious legacy into the world of scent, where every fragrance is a
                            celebration of light, colour, and Italian expertise. We continue to write new chapters of
                            boundless luxury.</p>
                    </div>
                    <div class="timeline-media">
                        <video autoplay loop muted playsinline preload="none" poster="<?= asset('assets/video/perfume-slow-motion-poster.jpg') ?>">
                            <source src="<?= asset('assets/video/perfume-slow-motion.mp4') ?>" type="video/mp4">
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container section pt-0">
        <div class="cta-banner reveal">
            <div>
                <span class="eyebrow">Need guidance?</span>
                <h2>Find your signature scent</h2>
                <p class="text-muted mb-0">Our fragrance advisors are happy to help you choose the perfect perfume or gift.</p>
            </div>
            <a href="<?= url('contact.php') ?>" class="hero-btn">Contact an advisor</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
