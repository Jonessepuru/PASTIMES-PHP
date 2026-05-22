</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <a href="<?= url('index.php') ?>" class="brand brand-light">
                <span class="brand-mark">P</span>
                <span class="brand-text">Pastimes</span>
            </a>
            <p class="footer-tagline">Where yesterday finds tomorrow.</p>
            <p class="footer-copy">Curated vintage clothing for a new generation. Every piece tells a story.</p>
        </div>

        <div class="footer-col">
            <h4>Explore</h4>
            <ul>
                <li><a href="<?= url('shop.php') ?>">Shop all</a></li>
                <li><a href="<?= url('shop.php?category=Dresses') ?>">Dresses</a></li>
                <li><a href="<?= url('shop.php?category=Jackets') ?>">Jackets</a></li>
                <li><a href="<?= url('shop.php?category=Accessories') ?>">Accessories</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Company</h4>
            <ul>
                <li><a href="<?= url('about.php') ?>">Our story</a></li>
                <li><a href="<?= url('contact.php') ?>">Contact us</a></li>
                <li><a href="<?= url('sell.php') ?>">Become a seller</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Stay in the loop</h4>
            <p class="footer-copy">New drops every Thursday. Be the first to know.</p>
            <form class="newsletter" onsubmit="event.preventDefault(); alert('Thanks for subscribing!');">
                <input type="email" placeholder="Your email" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </div>

    <div class="footer-bottom container">
        <p>&copy; <?= date('Y') ?> Pastimes. All rights reserved.</p>
        <p>Cape Town, South Africa</p>
    </div>
</footer>

<script src="<?= url('assets/js/script.js') ?>"></script>
</body>
</html>
