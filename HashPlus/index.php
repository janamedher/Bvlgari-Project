<?php

session_start();
include 'db.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql_base = "SELECT * FROM products";
$result = null;

if ($keyword) {
    $stmt = $conn->prepare("{$sql_base} WHERE name LIKE ? OR description LIKE ? ORDER BY created_at DESC");

    $search_param = "%" . $keyword . "%";

    $stmt->bind_param("ss", $search_param, $search_param);

    $stmt->execute();

    $result = $stmt->get_result();

    $stmt->close();
} else {
    $sql = "{$sql_base} ORDER BY created_at DESC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bvlgari Perfumes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top blur-navbar shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="index.php">
                <img src="images/bvlgari-logo.png" alt="BVLGARI Logo" width="120" />
            </a>

            <button class="navbar-toggler text-light border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-3">
                    <li class="nav-item">
                        <a class="nav-link text-light fw-semibold" href="index.php"><i
                                class="fas fa-home me-1"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light fw-semibold" href="#our-heritage">Our Heritage</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light fw-semibold" href="contact.php">Contact</a>
                    </li>
                </ul>

                <form class="d-flex me-3" method="GET" action="index.php">
                    <input class="form-control form-control-sm rounded-pill bg-dark text-light border-0 px-3"
                        type="search" name="q" placeholder="Search..." value="<?= htmlspecialchars($keyword) ?>" />
                    <button class="btn btn-sm btn-outline-light ms-2 rounded-pill px-3" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <div class="d-flex align-items-center gap-3">
                    <a href="#" id="cart-btn" class="text-light position-relative">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span id="cart-count"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning">0</span>
                    </a>

                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <a href="logout.php" class="btn btn-sm btn-outline-light rounded-pill px-3">Logout
                            (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-sm btn-outline-light rounded-pill px-3">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>


    <section
        class="hero-section position-relative text-center text-light d-flex align-items-center justify-content-center">
        <video autoplay muted loop playsinline class="hero-bg">
            <source src="images/perfume-bg.mp4" type="video/mp4" />
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <h1 class="hero-title">Bvlgari Collection</h1>
            <p class="hero-subtitle">Discover the essence of refined elegance in every drop</p>
            <a href="#perfumes" class="hero-btn">Explore Collection</a>
            <div class="scroll-indicator mt-4">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>


    <section id="perfumes" class="container my-5">
        <?php if ($keyword): ?>
            <h2 class="text-center mb-4">Search results for: <strong><?= htmlspecialchars($keyword) ?></strong></h2>
        <?php endif; ?>
        <div class="row g-4 justify-content-center align-items-stretch">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($product = $result->fetch_assoc()): ?>
                    <div class="col-md-3 h-100">
                        <div class="product-card">
                            <img src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid mb-3" />
                            <h2><?= htmlspecialchars($product['name']) ?></h2>
                            <p class="product-desc"><?= htmlspecialchars($product['description']) ?></p>
                            <div class="price"><?= number_format($product['price'], 2) ?> SAR</div>
                            <button class="add-to-cart" data-name="<?= htmlspecialchars($product['name']) ?>"
                                data-price="<?= htmlspecialchars($product['price']) ?>"
                                data-image="<?= htmlspecialchars($product['image']) ?>">Add to Cart</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-muted">No perfumes found.</p>
            <?php endif; ?>
        </div>
    </section>

    <aside id="cart-sidebar" class="cart-sidebar">
        <div class="cart-header d-flex justify-content-between align-items-center">
            <h4 class="m-0">Your Cart</h4>
            <button id="close-cart" class="btn btn-close"></button>
        </div>

        <ul id="cart-list" class="list-unstyled mt-3"></ul>

        <div class="cart-footer mt-3">
            <div class="d-flex justify-content-between mb-2">
                <strong>Total:</strong> <span id="cart-total">0.00 SAR</span>
            </div>

            <form id="checkoutForm" class="checkout-form">
                <input type="text" name="customer_name" placeholder="Name" class="form-control mb-2" required>
                <input type="text" name="customer_address" placeholder="Address" class="form-control mb-2" required>
                <input type="tel" name="customer_phone" placeholder="Phone" class="form-control mb-2" required>
                <button type="submit" class="btn btn-dark w-100">Checkout</button>
            </form>
        </div>
    </aside>

    <div id="payment-message" class="payment-message">
        <i class="fas fa-check-circle fa-2x"></i>
        <span>Payment Successful</span>
    </div>

    <section id="our-heritage" class="py-5 bg-light-gray">
        <div class="container py-5">

            <header class="text-center mb-5">
                <h2 class="display-4 fw-bolder heritage-main-title">Our Roman Heritage</h2>
                <p class="lead text-muted">A legacy of excellence woven with the eternal beauty of Rome.</p>
            </header>

            <div class="heritage-timeline">

                <div class="timeline-item right-side">
                    <div class="timeline-content card-luxury shadow-sm">
                        <span class="timeline-year text-gold">1884</span>
                        <h3>The Eternal Roots</h3>
                        <p>Bvlgari’s journey began in the heart of Rome, established by Sotirios Voulgaris. We drew
                            inspiration from the monumental beauty of ancient Roman architecture, marking the birth of a
                            House defined by unwavering Italian craftsmanship.</p>
                    </div>
                    <div class="timeline-media">
                        <img src="images\Sotirios Voulgaris.jpg" alt="Bvlgari Founder Sotirios Voulgaris"
                            class="img-fluid rounded-3">
                    </div>
                </div>

                <div class="timeline-item left-side">
                    <div class="timeline-media">
                        <img src="images/elizabeth-taylor-bvlgari.jpg"
                            alt="Elizabeth Taylor wearing Bvlgari during Dolce Vita" class="img-fluid rounded-3">
                    </div>
                    <div class="timeline-content card-luxury shadow-sm">
                        <span class="timeline-year text-gold">1950s - 1960s</span>
                        <h3>The Dolce Vita Era</h3>
                        <p>In the famed "Dolce Vita," Bvlgari became synonymous with stardom and bold style. We broke
                            traditional jewellery rules by daringly combining vibrant colored gemstones in unprecedented
                            ways.</p>
                    </div>
                </div>

                <div class="timeline-item right-side">
                    <div class="timeline-content card-luxury shadow-sm">
                        <span class="timeline-year text-gold">The Icon</span>
                        <h3>The Serpenti Emblem</h3>
                        <p>Serpenti, the immortal serpent from ancient Roman myths, is an embodiment of power and
                            transformation. This ever-evolving emblem represents our iconic signature across jewellery
                            and perfumery, a symbol of endless innovation.</p>
                    </div>
                    <div class="timeline-media">
                        <img src="images/serpenti-close-up-dark.jpg" alt="Bvlgari Serpenti iconic necklace"
                            class="img-fluid rounded-3">
                    </div>
                </div>

                <div class="timeline-item left-side">
                    <div class="timeline-media">
                        <video autoplay loop muted playsinline class="w-100 rounded-3">
                            <source src="images\perfume-slow-motion.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="timeline-content card-luxury shadow-sm">
                        <span class="timeline-year text-gold">The Future</span>
                        <h3>The Art of High Perfumery</h3>
                        <p>Bvlgari expanded its luxurious legacy into the world of scent, where every fragrance is a
                            celebration of light, colour, and Italian expertise. We continue to write new chapters of
                            boundless luxury.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <footer class="footer bg-dark text-light pt-5 pb-3">
        <div class="container">
            <hr class="my-5 border-secondary-subtle">

            <div class="row">
                <div class="col-md-4 mb-4">
                    <img src="images/bvlgari-logo.png" alt="BVLGARI Logo" width="150" class="mb-3" />
                    <p class="text-secondary-subtle">Luxury begins here. Contact us for any inquiries.</p>

                    <p class="mt-3"><i class="fas fa-map-marker-alt me-2 contact-icon-gold"></i> Riyadh, Saudi
                        Arabia</p>
                    <p><i class="fas fa-envelope me-2 contact-icon-gold"></i> support@bvlgari.sa</p>
                </div>

                <div class="col-md-2 mb-4">
                    <h4 class="fw-bold mb-3">Customer Care</h4>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#" class="footer-link-item">Help Center</a></li>
                        <li><a href="#" class="footer-link-item">Shipping & Returns</a></li>
                        <li><a href="#" class="footer-link-item">Privacy Policy</a></li>
                        <li><a href="#" class="footer-link-item">Terms of Service</a></li>
                    </ul>
                </div>

                <div class="col-md-2 mb-4">
                    <h4 class="fw-bold mb-3">Discover Bvlgari</h4>
                    <ul class="list-unstyled footer-links">
                        <li><a href="index.php" class="footer-link-item">Home</a></li>
                        <li><a href="index.php#perfumes" class="footer-link-item">Shop</a></li>
                        <li><a href="index.php#our-heritage" class="footer-link-item">Our Heritage</a></li>
                        <li><a href="contact.php" class="footer-link-item">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-4 text-center text-md-start">
                    <h4 class="fw-bold mb-3">Follow Us</h4>
                    <div class="social-icons fs-4">
                        <a href="https://www.instagram.com/bvlgari/" target="_blank" class="me-3 text-light"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://www.youtube.com/Bulgari" target="_blank" class="me-3 text-light"><i
                                class="fab fa-youtube"></i></a>
                        <a href="https://www.pinterest.it/bulgari/" target="_blank" class="me-3 text-light"><i
                                class="fab fa-pinterest"></i></a>
                    </div>

                    <h4 class="fw-bold mt-4 mb-3">Payment Methods</h4>
                    <div class="payment-icons fs-3 text-light">
                        <i class="fab fa-cc-visa me-2"></i>
                        <i class="fab fa-cc-mastercard me-2"></i>
                        <i class="fab fa-cc-apple-pay me-2"></i>
                    </div>
                </div>
            </div>

            <hr class="mt-4 border-secondary-subtle">

            <div class="text-center py-2">
                <small class="text-secondary-subtle">© 2025 Bvlgari Perfumes. All Rights Reserved.</small>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="app.js"></script>

    <div id="toast-message" class="toast-message">
        <i class="fas fa-check-circle me-2"></i>
        <span id="toast-text">Product added to cart</span>
    </div>

</body>

</html>