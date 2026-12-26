<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Compétences';
$currentPage = 'skills';
$metaDescription = 'Les axes d’étude d’Otakiti Auvrey : systèmes embarqués, IoT, réseaux et sécurité.';
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
    <h1>Compétences &amp; domaines d’étude</h1>
    <p>Quatre domaines au cœur de mon parcours en informatique. Les éléments présentés ici indiquent des axes d’étude, pas des expériences ou des niveaux non communiqués.</p>
</header>

<section class="content-section reveal" aria-label="Domaines d’étude">
    <ol class="discipline-list">
        <li class="discipline">
            <h2>Systèmes embarqués</h2>
            <div>
                <span class="discipline-label">Axe d’étude</span>
                <p>Des systèmes informatiques intégrés à des équipements, où le logiciel interagit avec des contraintes matérielles et d’exécution.</p>
            </div>
        </li>
        <li class="discipline">
            <h2>Internet des objets</h2>
            <div>
                <span class="discipline-label">Axe d’étude</span>
                <p>Les objets connectés et les échanges de données entre équipements, services et réseaux.</p>
            </div>
        </li>
        <li class="discipline">
            <h2>Réseaux</h2>
            <div>
                <span class="discipline-label">Axe d’étude</span>
                <p>Les infrastructures et protocoles qui permettent aux systèmes de communiquer.</p>
            </div>
        </li>
        <li class="discipline">
            <h2>Sécurité</h2>
            <div>
                <span class="discipline-label">Axe d’étude</span>
                <p>Les principes qui contribuent à protéger les systèmes, les échanges et les informations.</p>
            </div>
        </li>
    </ol>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
