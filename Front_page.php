<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fresh farm produce delivered safely from farms to homes.">
    <title>Farm to Home — Fresh from the Farm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="modern-ui.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Main navigation">
            <a class="brand" href="Front_page.php" aria-label="Farm to Home home">
                <span class="brand-mark"><i class="fa-solid fa-leaf"></i></span>
                <span><strong>Farm</strong> to Home</span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Open navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="nav-links" id="nav-links">
                <a class="active" href="Front_page.php">Home</a>
                <a href="stocks.php">Products</a>
                <a href="#categories">Categories</a>
                <a href="#about">About</a>
            </div>

            <div class="nav-actions">
                <a class="btn btn-ghost" href="Account_create_log.php">Log in</a>
                <a class="btn btn-primary" href="Acoount_create.php">Create account</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow"><i class="fa-solid fa-seedling"></i> Fresh • Local • Trusted</span>
                    <h1>Healthy produce,<br><span>delivered to your door.</span></h1>
                    <p>Shop farm-fresh fruits, vegetables, grains and livestock—carefully sourced and delivered safely across Nigeria.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary btn-large" href="stocks.php">Shop products <i class="fa-solid fa-arrow-right"></i></a>
                        <a class="text-link" href="#categories">Explore categories <i class="fa-solid fa-chevron-down"></i></a>
                    </div>
                    <div class="trust-row">
                        <span><i class="fa-solid fa-circle-check"></i> Verified farmers</span>
                        <span><i class="fa-solid fa-truck-fast"></i> Fast delivery</span>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="hero-image-wrap">
                        <img src="images/organic.jpeg" alt="Fresh organic farm produce">
                    </div>
                    <div class="floating-card floating-card-top">
                        <span class="floating-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <div><strong>100% secure</strong><small>Safe payments</small></div>
                    </div>
                    <div class="floating-card floating-card-bottom">
                        <span class="floating-icon orange"><i class="fa-solid fa-truck"></i></span>
                        <div><strong>Doorstep delivery</strong><small>Fast and reliable</small></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="benefits container" aria-label="Our benefits">
            <article class="benefit-card">
                <span class="benefit-icon"><i class="fa-solid fa-leaf"></i></span>
                <div><h3>Organic quality</h3><p>Naturally grown produce</p></div>
            </article>
            <article class="benefit-card">
                <span class="benefit-icon"><i class="fa-solid fa-box-open"></i></span>
                <div><h3>Fresh batches</h3><p>From farm to home</p></div>
            </article>
            <article class="benefit-card">
                <span class="benefit-icon"><i class="fa-solid fa-lock"></i></span>
                <div><h3>Secure payment</h3><p>Protected transactions</p></div>
            </article>
            <article class="benefit-card">
                <span class="benefit-icon"><i class="fa-solid fa-headset"></i></span>
                <div><h3>Dedicated support</h3><p>Help when you need it</p></div>
            </article>
        </section>

        <section class="categories-section" id="categories">
            <div class="container">
                <div class="section-heading">
                    <div><span class="section-kicker">Shop by category</span><h2>Everything fresh, in one place</h2></div>
                    <a class="text-link" href="stocks.php">View all products <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="category-grid">
                    <a class="category-card" href="stocks.php"><span><i class="fa-solid fa-carrot"></i></span><strong>Vegetables</strong></a>
                    <a class="category-card" href="stocks.php"><span><i class="fa-solid fa-apple-whole"></i></span><strong>Fresh fruits</strong></a>
                    <a class="category-card" href="stocks.php"><span><i class="fa-solid fa-bowl-rice"></i></span><strong>Grains</strong></a>
                    <a class="category-card" href="stocks.php"><span><i class="fa-solid fa-cow"></i></span><strong>Livestock</strong></a>
                    <a class="category-card" href="stocks.php"><span><i class="fa-solid fa-drumstick-bite"></i></span><strong>Poultry</strong></a>
                    <a class="category-card" href="stocks.php"><span><i class="fa-solid fa-pepper-hot"></i></span><strong>Peppers</strong></a>
                </div>
            </div>
        </section>

        <section class="products-section">
            <div class="container">
                <div class="section-heading">
                    <div><span class="section-kicker">Featured products</span><h2>Popular fresh picks</h2></div>
                </div>

                <?php
                $products = [
                    ['Potatoes','images/potatto 2.jpg'], ['Fresh onions','images/onion in basket.jpg'],
                    ['Yam','images/ysm.jpg'], ['Red peppers','images/rgb colored pepper.jpg'],
                    ['Beans','images/beans.jpg'], ['Rice','images/rice.jpg'],
                    ['Mango','images/mango 1.jpeg'], ['Orange','images/orange 2.webp'],
                    ['Coconut','images/COCONUT.jpg'], ['Banana','images/banana 2.jpg'],
                    ['Cassava','images/cassava (2).jpg'], ['Apple','images/apple 2.jpg'],
                    ['Chicken','images/chicken 1.jpg'], ['Ram','images/ram 2.jpg'],
                    ['Cucumber','images/cucumber.jpeg'], ['Eggs','images/pack of egg.webp'],
                    ['Pineapple','images/pineapple.webp'], ['Watermelon','images/watermelon 2.webp']
                ];
                ?>

                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <article class="product-card">
                            <a class="product-image" href="<?= htmlspecialchars($product[1]) ?>">
                                <img src="<?= htmlspecialchars($product[1]) ?>" alt="<?= htmlspecialchars($product[0]) ?>" loading="lazy">
                            </a>
                            <div class="product-info">
                                <div><h3><?= htmlspecialchars($product[0]) ?></h3><span>Fresh & organic</span></div>
                                <a class="product-action" href="stocks.php" aria-label="View <?= htmlspecialchars($product[0]) ?>"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer" id="about">
        <div class="container footer-grid">
            <div>
                <a class="brand footer-brand" href="Front_page.php"><span class="brand-mark"><i class="fa-solid fa-leaf"></i></span><span><strong>Farm</strong> to Home</span></a>
                <p>Fresh farm produce, sourced responsibly and delivered with care.</p>
            </div>
            <div><h3>Contact</h3><p>No 50, Kparumogi, Patigi,<br>Kwara State, Nigeria</p><p>+234 901 562 1510</p></div>
            <div><h3>Quick links</h3><a href="Acoount_create.php">Create account</a><a href="Account_create_log.php">Log in</a><a href="stocks.php">Products</a></div>
            <div><h3>Follow us</h3><div class="social-links"><a href="https://www.facebook.com/oniye.akanbi" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a><a href="https://www.instagram.com/abdul_graphix" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="https://www.youtube.com/@oniyeabdullahi4040" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a></div></div>
        </div>
        <div class="container footer-bottom"><p>&copy; <?= date('Y') ?> Farm to Home. Powered by Fruitful_code.</p></div>
    </footer>

    <script>
        const toggle = document.querySelector('.nav-toggle');
        const navLinks = document.querySelector('.nav-links');
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            navLinks.classList.toggle('open');
        });
    </script>
</body>
</html>
