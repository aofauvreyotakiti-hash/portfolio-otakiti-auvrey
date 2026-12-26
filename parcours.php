<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Parcours';
$currentPage = 'journey';
$metaDescription = 'Formation, certifications et expériences d’Otakiti Auvrey — informations à compléter.';
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
    <h1>Parcours</h1>
    <p>Les grandes étapes de la formation et de l’expérience professionnelle, réunies dans une même chronologie.</p>
</header>

<section class="content-section reveal" aria-label="Formation, certifications et expériences">
    <ol class="timeline">
        <li class="timeline-item">
            <div>
                <h2>Formation</h2>
                <span class="timeline-item__period">À compléter</span>
            </div>
            <p>Établissement, filière et année à compléter avec les informations exactes.</p>
        </li>
        <li class="timeline-item">
            <div>
                <h2>Certifications</h2>
                <span class="timeline-item__period">À compléter</span>
            </div>
            <p>Les certifications seront ajoutées lorsqu’elles auront été communiquées.</p>
        </li>
        <li class="timeline-item">
            <div>
                <h2>Expériences</h2>
                <span class="timeline-item__period">À compléter</span>
            </div>
            <p>Les expériences professionnelles ou associatives sont à compléter.</p>
        </li>
    </ol>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
