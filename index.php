<?php
$photoFiles = glob(__DIR__ . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,webp}', GLOB_BRACE);
sort($photoFiles, SORT_NATURAL | SORT_FLAG_CASE);
$heroPhoto = $photoFiles ? basename($photoFiles[0]) : null;
$pageClass = 'page-home';
$documentTitle = 'A Little Christmas, Just for You';

require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';
?>

<main>
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero-wreath" aria-hidden="true">
            <svg class="hero-heart-orbits" viewBox="0 0 100 100" focusable="false">
                <path class="heart-orbit heart-orbit-outer" d="M50 91C42 84 10 60 10 36C10 17 33 8 46 23C48 25 50 28 50 31C50 28 52 25 54 23C67 8 90 17 90 36C90 60 58 84 50 91Z"></path>
                <path class="heart-orbit heart-orbit-middle" d="M50 83C42 76 17 57 17 38C17 23 35 17 46 31C48 33 50 36 50 39C50 36 52 33 54 31C65 17 83 23 83 38C83 57 58 76 50 83Z"></path>
                <path class="heart-orbit heart-orbit-inner" d="M50 75C42 68 24 54 24 40C24 29 37 25 46 37C48 39 50 42 50 45C50 42 52 39 54 37C63 25 76 29 76 40C76 54 58 68 50 75Z"></path>
            </svg>
            <span class="wreath-berry berry-one"></span>
            <span class="wreath-berry berry-two"></span>
            <span class="wreath-berry berry-three"></span>
        </div>
        <div class="hero-inner<?= $heroPhoto === null ? ' hero-inner-no-photo' : '' ?>">
            <div class="hero-content">
                <p class="eyebrow"><span aria-hidden="true">✳</span> A little Christmas keepsake</p>
                <h1 id="hero-title">A Little Christmas,<br><em>Just for You</em></h1>
                <span class="title-flourish" aria-hidden="true">✳</span>
                <p class="hero-greeting">For my favorite person, Kyla. Thank you for all the little moments that make our story ours.</p>
                <div class="hero-actions">
                    <a class="button button-gold" href="memories.php" data-page-transition data-transition-direction="next">
                        Our Memories <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a class="button button-glass" href="letter.php" data-page-transition data-transition-direction="next">
                        Letter for You <span aria-hidden="true">♡</span>
                    </a>
                </div>
                <p class="hero-signoff">With all my love, this Christmas and every one after.</p>
            </div>
            <?php if ($heroPhoto !== null): ?>
                <figure class="hero-photo-card">
                    <span class="hero-photo-badge">A favorite moment</span>
                    <img src="<?= htmlspecialchars(rawurlencode($heroPhoto), ENT_QUOTES, 'UTF-8') ?>" alt="One of our favorite memories" fetchpriority="high">
                    <figcaption><span>Every little moment, a favorite.</span><span aria-hidden="true">✳</span></figcaption>
                </figure>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php'; ?>
