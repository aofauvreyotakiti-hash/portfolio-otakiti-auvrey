<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Accueil';
$currentPage = 'home';
$metaDescription = 'Découvrez le profil, les domaines d’étude et le parcours d’Otakiti Auvrey, étudiant en informatique à Abomey-Calavi.';
require __DIR__ . '/includes/header.php';
?>
<section class="cover" aria-labelledby="home-title">
    <div class="cover-layout">
        <div class="cover-copy">
            <h1 id="home-title">Otakiti <span>Auvrey</span></h1>
            <p class="cover-role">Étudiant en informatique — systèmes embarqués, IoT, réseaux et sécurité.</p>
            <p class="cover-location">Abomey-Calavi, Bénin</p>
            <div class="cover-actions">
                <a class="button button--primary" href="projets.php">Voir mes projets</a>
                <a class="button button--secondary" href="contact.php">Me contacter</a>
            </div>
        </div>
        <figure class="cover-art">
            <div class="cover-art__frame">
                <img src="assets/images/portrait-otakiti.jpg" width="768" height="1024" alt="Otakiti Auvrey en costume dans un atelier informatique" decoding="async" fetchpriority="high">
            </div>
            <figcaption class="cover-art__caption">
                <span>Otakiti Auvrey</span>
                <span>Systèmes · IoT · réseaux</span>
            </figcaption>
        </figure>
    </div>
</section>

<section class="section-block reveal" id="index-des-pistes" aria-labelledby="tracks-title">
    <div class="section-heading">
        <h2 id="tracks-title">Choisir une piste</h2>
        <p>Un aperçu des rubriques du portfolio. Chaque ligne ouvre une page dédiée, à parcourir à votre rythme.</p>
    </div>
    <ol class="track-list">
        <li>
            <a class="track-link" href="a-propos.php" data-track-target="#aperçu-profil">
                <span class="track-number">01</span>
                <span class="track-title">À propos</span>
                <span class="track-summary">Le profil, la ville, les langues et les centres d’intérêt.</span>
                <span class="track-mark" aria-hidden="true"></span>
            </a>
        </li>
        <li>
            <a class="track-link" href="competences.php" data-track-target="#aperçu-competences">
                <span class="track-number">02</span>
                <span class="track-title">Compétences</span>
                <span class="track-summary">Les domaines d’étude : embarqué, IoT, réseaux et sécurité.</span>
                <span class="track-mark" aria-hidden="true"></span>
            </a>
        </li>
        <li>
            <a class="track-link" href="projets.php" data-track-target="#aperçu-projets">
                <span class="track-number">03</span>
                <span class="track-title">Projets</span>
                <span class="track-summary">Réalisations et détails, à compléter avec les informations fournies.</span>
                <span class="track-mark" aria-hidden="true"></span>
            </a>
        </li>
        <li>
            <a class="track-link" href="parcours.php" data-track-target="#aperçu-parcours">
                <span class="track-number">04</span>
                <span class="track-title">Parcours</span>
                <span class="track-summary">Formation, certifications et expériences.</span>
                <span class="track-mark" aria-hidden="true"></span>
            </a>
        </li>
        <li>
            <a class="track-link" href="contact.php" data-track-target="#aperçu-contact">
                <span class="track-number">05</span>
                <span class="track-title">Contact</span>
                <span class="track-summary">Formulaire et coordonnées, dès qu’elles seront renseignées.</span>
                <span class="track-mark" aria-hidden="true"></span>
            </a>
        </li>
    </ol>
</section>

<section class="section-block overview reveal" aria-labelledby="overview-title">
    <div class="overview__label">
        <h2 id="overview-title">Les notes de pochette</h2>
        <p>Les informations manquantes restent signalées, afin que chaque piste reflète le parcours réel.</p>
    </div>
    <ol class="overview-entries">
        <li class="overview-entry" id="aperçu-profil">
            <span class="overview-entry__number">01</span>
            <div>
                <h3>Un profil ouvert sur le monde</h3>
                <p>Étudiant en informatique à Abomey-Calavi. Le français, l’anglais, le yoruba, l’idasha, l’ifè et le chinois (en apprentissage) font partie de son univers linguistique.</p>
                <a class="text-link" href="a-propos.php">Découvrir le profil<span class="link-rule" aria-hidden="true"></span></a>
            </div>
        </li>
        <li class="overview-entry" id="aperçu-competences">
            <span class="overview-entry__number">02</span>
            <div>
                <h3>Des systèmes aux réseaux</h3>
                <p>Systèmes embarqués, objets connectés, réseaux et sécurité : quatre axes d’étude présentés sans prétendre à des réalisations non renseignées.</p>
                <a class="text-link" href="competences.php">Explorer les domaines<span class="link-rule" aria-hidden="true"></span></a>
            </div>
        </li>
        <li class="overview-entry" id="aperçu-projets">
            <span class="overview-entry__number">03</span>
            <div>
                <h3>Projets</h3>
                <p>À compléter — les noms, descriptions, matériels et langages des projets n’ont pas encore été communiqués.</p>
                <a class="text-link" href="projets.php">Voir la page projets<span class="link-rule" aria-hidden="true"></span></a>
            </div>
        </li>
        <li class="overview-entry" id="aperçu-parcours">
            <span class="overview-entry__number">04</span>
            <div>
                <h3>Parcours</h3>
                <p>Formation, certifications et expériences : chaque étape attend les renseignements exacts.</p>
                <a class="text-link" href="parcours.php">Consulter le parcours<span class="link-rule" aria-hidden="true"></span></a>
            </div>
        </li>
        <li class="overview-entry" id="aperçu-contact">
            <span class="overview-entry__number">05</span>
            <div>
                <h3>Stage et collaborations</h3>
                <p>Les coordonnées sont à compléter. Le formulaire indiquera clairement si l’envoi n’est pas encore configuré.</p>
                <a class="text-link" href="contact.php">Accéder au contact<span class="link-rule" aria-hidden="true"></span></a>
            </div>
        </li>
    </ol>
</section>

<section class="section-block reveal" aria-labelledby="network-title">
    <div class="section-heading">
        <h2 id="network-title">Des objets, des liens, des idées</h2>
        <p>Une illustration abstraite des systèmes connectés — un repère visuel, pas la représentation d’un projet réalisé.</p>
    </div>
    <img src="assets/images/network-notes.svg" width="900" height="620" alt="Illustration abstraite de tracés de réseau reliant des objets" loading="lazy">
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
