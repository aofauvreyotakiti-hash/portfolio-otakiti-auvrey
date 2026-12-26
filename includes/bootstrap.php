<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';

    session_name('otakiti_portfolio');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

const SITE_NAME = 'Otakiti Auvrey';

const SITE_NAVIGATION = [
    ['id' => 'home', 'label' => 'Accueil', 'href' => 'index.php'],
    ['id' => 'about', 'label' => 'À propos', 'href' => 'a-propos.php'],
    ['id' => 'skills', 'label' => 'Compétences', 'href' => 'competences.php'],
    ['id' => 'projects', 'label' => 'Projets', 'href' => 'projets.php'],
    ['id' => 'journey', 'label' => 'Parcours', 'href' => 'parcours.php'],
    ['id' => 'contact', 'label' => 'Contact', 'href' => 'contact.php'],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
