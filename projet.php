<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$projects = require __DIR__ . '/data/projects.php';
$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
$project = null;

if ($slug !== '' && preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug) === 1) {
    foreach ($projects as $candidate) {
        if (isset($candidate['slug']) && $candidate['slug'] === $slug) {
            $project = $candidate;
            break;
        }
    }
}

if ($project === null) {
    http_response_code(404);
}

$pageTitle = $project !== null ? (string) $project['title'] : 'Projet introuvable';
$currentPage = 'projects';
require __DIR__ . '/includes/header.php';
?>
<?php if ($project === null): ?>
    <section class="not-found" aria-labelledby="project-not-found-title">
        <h1 id="project-not-found-title">Projet introuvable</h1>
        <p>Cette page de détail n’est pas encore renseignée ou le lien n’est pas valide.</p>
        <a class="button button--secondary" href="projets.php">Retour aux projets</a>
    </section>
<?php else: ?>
    <header class="page-intro">
        <h1><?= e((string) $project['title']) ?></h1>
        <p><?= e((string) $project['summary']) ?></p>
    </header>
    <section class="content-section prose" aria-label="Détails du projet">
        <?php foreach (($project['details'] ?? []) as $paragraph): ?>
            <p><?= e((string) $paragraph) ?></p>
        <?php endforeach; ?>
        <?php if (!empty($project['materials'])): ?>
            <p><strong>Matériel et langages :</strong> <?= e(implode(', ', $project['materials'])) ?></p>
        <?php endif; ?>
        <a class="text-link" href="projets.php">Retour à la liste des projets<span class="link-rule" aria-hidden="true"></span></a>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
