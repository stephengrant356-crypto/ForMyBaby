<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173a30">
    <meta name="description" content="A little Christmas, just for you, made from our favorite moments.">
    <title><?= htmlspecialchars($documentTitle ?? 'A Little Christmas, Just for You', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>
<body class="<?= htmlspecialchars($pageClass ?? '', ENT_QUOTES, 'UTF-8') ?>">
<canvas class="snowfall" id="snowfall" aria-hidden="true"></canvas>
<svg class="page-transition" id="page-transition" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false" hidden>
    <rect class="page-transition-curtain" id="page-transition-curtain" x="-100" y="0" width="100" height="100" fill="#173a30">
        <animate id="page-transition-wipe" attributeName="x" from="-100" to="0" dur=".68s" fill="freeze" begin="indefinite"></animate>
    </rect>
    <path class="page-transition-star" d="M50 34 54 46 66 50 54 54 50 66 46 54 34 50 46 46Z" fill="#e0c993" opacity="0">
        <animate id="page-transition-star-fade" attributeName="opacity" from="0" to="1" dur=".5s" fill="freeze" begin="indefinite"></animate>
        <animateTransform id="page-transition-star-spin" attributeName="transform" type="rotate" from="0 50 50" to="180 50 50" dur=".68s" fill="freeze" begin="indefinite" additive="sum"></animateTransform>
    </path>
</svg>
<header class="site-header">
    <a class="wordmark" href="index.php" aria-label="A Little Christmas, Just for You, home" data-page-transition data-transition-direction="previous">A Little Christmas, <span>Just for You</span></a>
</header>
