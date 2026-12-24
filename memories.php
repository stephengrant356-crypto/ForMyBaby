<?php
$photoFiles = glob(__DIR__ . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,webp}', GLOB_BRACE);
sort($photoFiles, SORT_NATURAL | SORT_FLAG_CASE);
$memoryCaptions = [
    'Our kind of magic',
    'A little more us',
    'My favorite place',
    'The days I keep',
    'Love, caught in a moment',
];
$photos = [];

foreach ($photoFiles as $index => $photoPath) {
    $photos[] = [
        'src' => basename($photoPath),
        'caption' => $memoryCaptions[$index % count($memoryCaptions)],
    ];
}
$photoCount = count($photos);
$pageClass = 'page-memories';
$documentTitle = 'Our Memories | A Little Christmas, Just for You';

require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';
?>

<main class="memories-page">
    <section class="memories section-wrap" aria-labelledby="memories-title">
        <div class="section-heading">
            <p class="eyebrow">Little moments, kept close</p>
            <h1 id="memories-title">Our <em>Memories</em></h1>
            <p class="section-intro">A little world of us, made from all the moments I never want to forget.</p>
            <span class="heading-flourish" aria-hidden="true">✳</span>
        </div>

        <div class="scrapbook-note">
            <span class="scrapbook-note-flourish" aria-hidden="true">❧</span>
            <p>Every picture is a little way of saying <em>I'm glad it's you.</em></p>
            <span class="scrapbook-note-count"><?= $photoCount ?> <?= $photoCount === 1 ? 'kept moment' : 'kept moments' ?> <span aria-hidden="true">✳</span></span>
        </div>

        <div class="photo-gallery" aria-label="Our scrapbook">
            <?php foreach ($photos as $index => $photo): ?>
                <button
                    class="photo-card"
                    type="button"
                    style="--photo-delay: <?= $index * 28 ?>ms"
                    data-photo-src="<?= htmlspecialchars(rawurlencode($photo['src']), ENT_QUOTES, 'UTF-8') ?>"
                    data-photo-caption="<?= htmlspecialchars($photo['caption'], ENT_QUOTES, 'UTF-8') ?>"
                    aria-label="Open photo: <?= htmlspecialchars($photo['caption'], ENT_QUOTES, 'UTF-8') ?>"
                >
                    <span class="photo-print">
                        <img
                            src="<?= htmlspecialchars(rawurlencode($photo['src']), ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($photo['caption'], ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy"
                        >
                        <span class="photo-peek" aria-hidden="true">A closer look <span>♡</span></span>
                    </span>
                    <span class="photo-number" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                </button>
            <?php endforeach; ?>
            <?php if (!$photos): ?>
                <p class="empty-album">Your photographs will find a home here.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'page-navigation.php'; ?>
</main>

<?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php'; ?>
