<?php
session_start();
$keyword = '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact Us - Bvlgari Perfumes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            padding-top: 80px;
        }

        .contact-section h2 {
            font-weight: 600;
            margin-bottom: 20px;
        }

        .contact-section form input,
        .contact-section form textarea {
            background-color: #1f1f1f;
            color: #fff;
            border: 1px solid #444;
        }

        .contact-section form input::placeholder,
        .contact-section form textarea::placeholder {
            color: #aaa;
        }

        .contact-section form input:focus,
        .contact-section form textarea:focus {
            border-color: #d4af37;
            box-shadow: 0 0 5px rgba(212, 175, 55, 0.3);
        }

        .social-icons a {
            color: #d4af37;
            margin-right: 15px;
            transition: color 0.3s ease;
        }

        .social-icons a:hover {
            color: #ffda77;
        }

        .auth-btn {
            background-color: #d4af37;
            color: #121212;
            padding: 10px 15px;
            border: none;
            border-radius: 50rem;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .auth-btn:hover {
            background-color: #ffda77;
        }
    </style>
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
                        <a class="nav-link text-light fw-semibold" href="index.php#our-heritage">Our Heritage</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light fw-semibold" href="contact.php">Contact</a>
                    </li>
                </ul>

                <form class="d-flex me-3" method="GET" action="index.php">
                    <input class="form-control form-control-sm rounded-pill bg-dark text-light border-0 px-3"
                        type="search" name="q" placeholder="Search..." value="" />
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

    <section class="contact-section container my-5">
        <div class="row g-4">
            <div class="col-md-6">
                <h2>Send Us a Message</h2>
                <form method="POST" action="process_contact.php">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>
                    <textarea name="message" class="form-control mb-3" rows="5" placeholder="Your Message"
                        required></textarea>

                    <button type="submit" class="auth-btn w-100">Send Message</button>
                </form>
            </div>
            <div class="col-md-6">
                <h2>Our Information</h2>
                <p><i class="fas fa-envelope fa-fw me-2" style="color:#d4af37;"></i> <strong>Email:</strong>
                    info@bvlgari.com</p>
                <p><i class="fas fa-phone fa-fw me-2" style="color:#d4af37;"></i> <strong>Phone:</strong> +966 123 456
                    789</p>
                <p><i class="fas fa-map-marker-alt fa-fw me-2" style="color:#d4af37;"></i> <strong>Location:</strong>
                    Riyadh, Saudi Arabia</p>

                <hr class="text-secondary my-4">

                <h4 class="mb-3">Find Us Here:</h4>
                <div
                    style="height: 250px; background-color: #1f1f1f; border-radius: 8px; border: 1px solid #444; overflow: hidden;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11599.99967202302!2d46.6710636737568!3d24.697677465365857!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03f393845c43%3A0x62a8742b6a0378b2!2z2KfZhNix2YrYp9mG2Iwg2YXYrdin2K3Ysw!5e0!3m2!1sar!2ssa!4v1700000000000!5m2!1sar!2ssa"
                        width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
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
</body>

</html>