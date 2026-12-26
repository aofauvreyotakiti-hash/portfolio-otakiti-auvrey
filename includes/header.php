<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? SITE_NAME;
$currentPage = $currentPage ?? '';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080b12">
    <meta name="description" content="<?= e($metaDescription ?? 'Portfolio professionnel d’Otakiti Auvrey, étudiante en informatique à Abomey-Calavi, Bénin.') ?>">
    <title><?= e($pageTitle) ?> — <?= e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="assets/js/main.js" defer></script>
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>
<div class="scroll-progress" aria-hidden="true"><span id="scroll-progress-fill"></span></div>

<svg class="network-backdrop" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <g class="backdrop-routes">
        <path d="M-90 185H170L250 265H410L490 185H655L725 255H925L1010 170H1245L1335 260H1530"/>
        <path d="M-65 630H155L245 540H390L485 635H665L745 555H905L1010 650H1190L1285 555H1515"/>
        <path d="M180 -45V115L265 200V380L175 470V690L260 775V940"/>
        <path d="M1110 -55V105L1020 195V365L1110 455V700L1015 795V955"/>
        <path d="M430 900V765L515 680V430L430 345V205L510 125V-40"/>
        <path d="M900 -50V110L820 190V355L905 440V610L820 695V900"/>
    </g>
    <g class="backdrop-nodes">
        <circle cx="170" cy="185" r="4"/><circle cx="410" cy="265" r="4"/>
        <circle cx="655" cy="185" r="4"/><circle cx="925" cy="255" r="4"/>
        <circle cx="1245" cy="170" r="4"/><circle cx="155" cy="630" r="4"/>
        <circle cx="390" cy="540" r="4"/><circle cx="665" cy="635" r="4"/>
        <circle cx="905" cy="555" r="4"/><circle cx="1190" cy="650" r="4"/>
        <circle cx="265" cy="380" r="4"/><circle cx="1020" cy="365" r="4"/>
        <circle cx="515" cy="430" r="4"/><circle cx="820" cy="355" r="4"/>
    </g>
</svg>

<header class="site-header">
    <div class="site-header__inner">
        <a class="wordmark" href="index.php" aria-label="Otakiti Auvrey — accueil">
            <span>Otakiti</span><span class="wordmark__surname">Auvrey</span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
            <span class="menu-toggle__label">Menu</span>
            <span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span></span>
        </button>
        <nav class="site-navigation" id="site-navigation" aria-label="Navigation principale">
            <ul>
                <?php foreach (SITE_NAVIGATION as $item): ?>
                    <li>
                        <a href="<?= e($item['href']) ?>"<?= $currentPage === $item['id'] ? ' aria-current="page"' : '' ?>>
                            <span><?= e($item['label']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="main-content" id="contenu">
