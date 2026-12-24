<?php
$pageClass = 'page-letter';
$documentTitle = 'A Letter for You | A Little Christmas, Just for You';

require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';
?>

<main class="letter-section" aria-labelledby="letter-title">
    <div class="letter-inner">
        <div class="section-heading">
            <p class="eyebrow">A few words from my heart</p>
            <h1 id="letter-title">A Letter <em>for You</em></h1>
            <p class="section-intro">Something to open when the Christmas lights are glowing.</p>
        </div>
        <?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'letter.php'; ?>
        <?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'page-navigation.php'; ?>
    </div>
</main>

<?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php'; ?>
