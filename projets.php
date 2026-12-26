<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Projets';
$currentPage = 'projects';
$metaDescription = 'Projets d’Otakiti Auvrey — les détails seront ajoutés lorsqu’ils auront été communiqués.';
$projects = require __DIR__ . '/data/projects.php';
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
    <h1>Projets</h1>
    <p>Des réalisations présentées avec leur contexte, les outils employés et les informations nécessaires pour les comprendre.</p>
</header>

<section class="content-section" aria-label="Liste des projets">
    <?php if ($projects === []): ?>
        <div class="empty-state reveal">
            <h2>À compléter</h2>
            <p>Aucun projet n’a encore été renseigné. Les cartes et pages de détail apparaîtront ici lorsque les noms, descriptions, matériels ou langages auront été fournis.</p>
        </div>
    <?php else: ?>
        <ol class="projects-list">
            <?php foreach ($projects as $index => $project): ?>
                <li class="project-entry reveal">
                    <span class="project-entry__index"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                    <div>
                        <h2><?= e((string) $project['title']) ?></h2>
                        <p><?= e((string) $project['summary']) ?></p>
                    </div>
                    <a class="text-link" href="projet.php?slug=<?= rawurlencode((string) $project['slug']) ?>">Découvrir<span class="link-rule" aria-hidden="true"></span></a>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
