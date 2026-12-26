<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'À propos';
$currentPage = 'about';
$metaDescription = 'Présentation d’Otakiti Auvrey, étudiant en informatique à Abomey-Calavi, au Bénin.';
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
    <h1>À propos</h1>
    <p>Un profil en informatique, curieux des systèmes qui relient les objets, les réseaux et les personnes.</p>
</header>

<section class="content-section about-layout reveal" aria-labelledby="about-story-title">
    <div>
        <h2 class="content-heading" id="about-story-title">Mon parcours, en quelques mots</h2>
        <div class="prose">
            <p>Je m’appelle <strong>Otakiti Auvrey</strong>. Je suis étudiant en informatique, avec un intérêt particulier pour les systèmes embarqués, l’Internet des objets (IoT), les réseaux et la sécurité.</p>
            <p>Je vis à Abomey-Calavi, au Bénin, et je souhaite trouver un stage ainsi que des occasions de collaboration.</p>
            <p>La musique fait aussi partie de mes centres d’intérêt.</p>
        </div>
        <dl class="fact-line">
            <dt>Ville</dt>
            <dd>Abomey-Calavi, Bénin</dd>
        </dl>
        <dl class="fact-line">
            <dt>Langues</dt>
            <dd>
                <ul class="language-list" aria-label="Langues">
                    <li>Français</li>
                    <li>Anglais</li>
                    <li>Yoruba</li>
                    <li>Idasha</li>
                    <li>Ifè</li>
                    <li>Chinois <span>(en apprentissage)</span></li>
                </ul>
            </dd>
        </dl>
        <dl class="fact-line">
            <dt>Intérêt</dt>
            <dd>La musique</dd>
        </dl>
    </div>
    <figure class="about-portrait">
        <img src="assets/images/portrait-otakiti-alt.jpg" width="768" height="1024" alt="Otakiti Auvrey assis dans un espace de travail informatique" loading="lazy" decoding="async">
        <figcaption>Systèmes embarqués · IoT · réseaux · sécurité</figcaption>
    </figure>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
