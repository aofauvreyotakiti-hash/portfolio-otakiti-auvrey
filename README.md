# Portfolio d’Otakiti Auvrey

Portfolio professionnel en français, réalisé avec PHP 8, HTML, CSS et JavaScript natif. Aucun framework n’est utilisé. Les informations absentes restent indiquées « À compléter ».

## Arborescence

```text
.
├── .gitignore
├── .htaccess
├── README.md
├── PRODUCT.md
├── DESIGN.md
├── .impeccable/
│   ├── design.json
│   └── surfaces/index-php.md
├── index.php
├── a-propos.php
├── competences.php
├── projets.php
├── projet.php
├── parcours.php
├── contact.php
├── assets/
│   ├── css/styles.css
│   ├── fonts/
│   │   ├── OFL.txt
│   │   ├── bodoni-moda-latin-ext.woff2
│   │   └── bodoni-moda-latin.woff2
│   ├── js/main.js
│   └── images/
│       ├── network-notes.svg
│       ├── portrait-otakiti.jpg
│       └── portrait-otakiti-alt.jpg
├── data/
│   ├── .htaccess
│   └── projects.php
└── includes/
    ├── .htaccess
    ├── bootstrap.php
    ├── footer.php
    └── header.php
```

## Tester en local avec XAMPP

1. Installer et démarrer Apache depuis le panneau XAMPP.
2. Placer le dépôt dans `C:\xampp\htdocs\otakiti-portfolio`.
3. Ouvrir `http://localhost/otakiti-portfolio/`.
4. Vérifier que PHP 8 est actif. Pour contrôler la syntaxe depuis PowerShell :

   ```powershell
   Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
   ```

Le formulaire est protégé contre les soumissions intersites (CSRF), utilise un champ honeypot et limite les soumissions trop rapides. Il n’affiche jamais un succès simulé. Pour activer l’envoi, configurez `PORTFOLIO_CONTACT_EMAIL` et `PORTFOLIO_CONTACT_FROM` dans l’environnement PHP/Apache et vérifiez que `mail()` est relié à un transport de courrier fonctionnel. Sans cette configuration, le formulaire affiche une erreur explicite.

Sous XAMPP, configurez le transport de courrier dans le `php.ini` utilisé par Apache, puis redémarrez Apache. Les directives `SetEnv PORTFOLIO_CONTACT_EMAIL` et `SetEnv PORTFOLIO_CONTACT_FROM` peuvent être définies dans la configuration du VirtualHost Apache. Ne mettez pas de mot de passe SMTP dans ce dépôt ou dans un fichier public. En production, si l’hébergeur exige une authentification SMTP, utilisez sa méthode de configuration sécurisée ou un service mail adapté avec des secrets fournis par l’environnement.

## Ajouter un projet

Ajoutez une entrée au tableau retourné par `data/projects.php` :

```php
[
    'slug' => 'slug-du-projet',
    'title' => 'Nom fourni du projet',
    'summary' => 'Description vérifiée du projet.',
    'details' => ['Détail vérifié.'],
    'materials' => ['Matériel ou langage communiqué'],
],
```

Le lien de détail sera généré par `projet.php?slug=slug-du-projet`. N’ajoutez que des informations confirmées.

## Mettre le site en ligne

1. Choisir un hébergeur compatible avec PHP 8 et Apache ou un serveur web configuré pour PHP.
2. Téléverser le contenu du dépôt dans le répertoire public du site. Garder `includes/` et `data/` protégés contre l’accès direct (le `.htaccess` fourni s’applique sous Apache).
3. Configurer les variables d’environnement `PORTFOLIO_CONTACT_EMAIL` et `PORTFOLIO_CONTACT_FROM` depuis le panneau de l’hébergeur, puis vérifier l’envoi avec son transport mail.
4. Activer HTTPS, vérifier que les sessions utilisent des cookies sécurisés et tester chaque page, le formulaire, les erreurs, le clavier et l’affichage mobile.
5. Ajouter ensuite les coordonnées, photos, projets, éléments de formation et expériences réels. Ne pas placer de mot de passe ni de clé dans les fichiers publics ou dans Git.

Le dépôt ne contient volontairement aucune adresse e-mail, aucun profil social ni aucun projet inventé.
