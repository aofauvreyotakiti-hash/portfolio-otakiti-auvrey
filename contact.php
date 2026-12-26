<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Contact';
$currentPage = 'contact';
$metaDescription = 'Contacter Otakiti Auvrey pour un stage ou une collaboration.';

$feedback = $_SESSION['contact_feedback'] ?? null;
$errors = $_SESSION['contact_errors'] ?? [];
$oldValues = $_SESSION['contact_old_values'] ?? [];
unset($_SESSION['contact_feedback'], $_SESSION['contact_errors'], $_SESSION['contact_old_values']);

if (!isset($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}
if (!isset($_SESSION['contact_form_started'])) {
    $_SESSION['contact_form_started'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $subject = trim(is_string($_POST['subject'] ?? null) ? $_POST['subject'] : '');
    $message = trim(is_string($_POST['message'] ?? null) ? $_POST['message'] : '');
    $honeypot = trim(is_string($_POST['company'] ?? null) ? $_POST['company'] : '');
    $submittedToken = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $startedAt = (int) $_SESSION['contact_form_started'];
    $csrfToken = (string) $_SESSION['contact_csrf'];
    $errors = [];

    $oldValues = [
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
    ];

    if (!hash_equals($csrfToken, $submittedToken)) {
        $errors[] = 'Le formulaire a expiré. Rechargez la page puis réessayez.';
    } elseif ($honeypot !== '') {
        $errors[] = 'La demande n’a pas pu être vérifiée. Rechargez la page puis réessayez.';
    } elseif (time() - $startedAt < 3) {
        $errors[] = 'Le formulaire a été envoyé trop rapidement. Vérifiez les champs puis réessayez.';
    }

    if ($name === '' || strlen($name) > 240) {
        $errors[] = 'Indiquez votre nom (240 caractères maximum).';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254) {
        $errors[] = 'Indiquez une adresse e-mail valide (254 caractères maximum).';
    }
    if ($subject === '' || strlen($subject) > 300) {
        $errors[] = 'Indiquez un objet (300 caractères maximum).';
    }
    if ($message === '' || strlen($message) > 8000) {
        $errors[] = 'Le message est obligatoire et ne doit pas dépasser 8 000 caractères.';
    }

    $recipient = getenv('PORTFOLIO_CONTACT_EMAIL');
    $sender = getenv('PORTFOLIO_CONTACT_FROM');
    if ($errors === [] && isset($_SESSION['contact_last_sent']) && time() - (int) $_SESSION['contact_last_sent'] < 60) {
        $errors[] = 'Un message vient d’être envoyé depuis cette session. Patientez une minute avant de réessayer.';
    }
    if ($errors === [] && ($recipient === false || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false)) {
        $errors[] = 'Le formulaire n’est pas activé : l’adresse de destination doit être configurée par l’administrateur.';
    }
    if ($errors === [] && ($sender === false || filter_var($sender, FILTER_VALIDATE_EMAIL) === false)) {
        $errors[] = 'Le formulaire n’est pas activé : l’adresse d’envoi doit être configurée par l’administrateur.';
    }

    $feedback = null;
    if ($errors === []) {
        $mailBody = implode("\r\n", [
            'Nouveau message depuis le portfolio de ' . SITE_NAME,
            '',
            'Nom : ' . $name,
            'Adresse de réponse : ' . $email,
            'Objet : ' . $subject,
            '',
            'Message :',
            $message,
        ]);
        $mailHeaders = implode("\r\n", [
            'From: ' . $sender,
            'Reply-To: ' . $email,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
        ]);

        if (mail($recipient, 'Message depuis le portfolio Otakiti Auvrey', $mailBody, $mailHeaders)) {
            $feedback = ['type' => 'success', 'message' => 'Votre message a été transmis au serveur de courrier.'];
            $_SESSION['contact_last_sent'] = time();
            $oldValues = [];
        } else {
            $feedback = ['type' => 'error', 'message' => 'Le serveur de courrier n’a pas accepté le message. Réessayez plus tard ou contactez l’administrateur du site.'];
        }
    } else {
        $feedback = ['type' => 'error', 'message' => 'Le formulaire n’a pas été envoyé. Corrigez les points indiqués ci-dessous.'];
    }

    $_SESSION['contact_feedback'] = $feedback;
    $_SESSION['contact_errors'] = $errors;
    $_SESSION['contact_old_values'] = $oldValues;
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
    $_SESSION['contact_form_started'] = time();

    header('Location: contact.php#contact-form', true, 303);
    exit;
}

$csrfToken = (string) $_SESSION['contact_csrf'];
require __DIR__ . '/includes/header.php';
?>
<header class="page-intro">
    <h1>Me contacter</h1>
    <p>Je recherche un stage et reste ouverte aux collaborations. Les coordonnées directes seront ajoutées dès qu’elles auront été fournies.</p>
</header>

<section class="content-section contact-layout" aria-label="Coordonnées et formulaire">
    <div>
        <h2 class="content-heading">Coordonnées</h2>
        <dl class="contact-details">
            <div><dt>E-mail</dt><dd>À compléter</dd></div>
            <div><dt>WhatsApp</dt><dd>À compléter</dd></div>
            <div><dt>GitHub</dt><dd>À compléter</dd></div>
            <div><dt>LinkedIn</dt><dd>À compléter</dd></div>
        </dl>
        <p class="field-hint">Aucun lien de contact n’est affiché tant que les adresses et profils correspondants ne sont pas renseignés.</p>
    </div>

    <div>
        <h2 class="content-heading">Écrire un message</h2>
        <?php if (is_array($feedback)): ?>
            <div class="form-feedback form-feedback--<?= e((string) $feedback['type']) ?>" role="<?= $feedback['type'] === 'error' ? 'alert' : 'status' ?>" tabindex="-1">
                <p><?= e((string) $feedback['message']) ?></p>
                <?php if ($errors !== []): ?>
                    <ul class="form-errors">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e((string) $error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form class="contact-form" id="contact-form" action="contact.php#contact-form" method="post">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <div class="hp-field" aria-hidden="true">
                <label for="company">Ne pas remplir ce champ</label>
                <input id="company" name="company" type="text" tabindex="-1" autocomplete="off">
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="name">Nom</label>
                    <input id="name" name="name" type="text" value="<?= e((string) ($oldValues['name'] ?? '')) ?>" maxlength="240" autocomplete="name" required>
                </div>
                <div class="field">
                    <label for="email">Adresse e-mail</label>
                    <input id="email" name="email" type="email" value="<?= e((string) ($oldValues['email'] ?? '')) ?>" maxlength="254" autocomplete="email" required>
                </div>
            </div>
            <div class="field">
                <label for="subject">Objet</label>
                <input id="subject" name="subject" type="text" value="<?= e((string) ($oldValues['subject'] ?? '')) ?>" maxlength="300" required>
            </div>
            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="7" maxlength="8000" required><?= e((string) ($oldValues['message'] ?? '')) ?></textarea>
                <p class="field-hint">8 000 caractères maximum.</p>
            </div>
            <button class="button button--primary" type="submit">Envoyer le message</button>
            <p class="field-hint">L’envoi ne sera confirmé que si le serveur de courrier accepte le message. Le formulaire doit être configuré par l’hébergeur.</p>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
