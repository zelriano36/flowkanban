<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
require __DIR__ . '/../includes/bootstrap.php';
$site    = site_name();
$contact = SiteSetting::get('legal_email');
$pageTitle = 'Confidentialité et cookies';
include __DIR__ . '/../includes/header.php';
?>
<div class="card legal">
    <h2>Politique de confidentialité et cookies</h2>
    <p class="hint">Dernière mise à jour : <?= date('d/m/Y') ?></p>

    <h3>Données collectées</h3>
    <ul>
        <li>Compte : nom, adresse e-mail, mot de passe (stocké sous forme hachée, jamais en clair), couleur ou photo d'avatar, date d'acceptation des CGU.</li>
        <li>Contenus : projets, tâches, sous-tâches, liens, images, bannières et messages du chat que vous créez.</li>
    </ul>
    <p>Les messages et contenus ne sont pas chiffrés dans la base de données. Les administrateurs du site gèrent les comptes ; ils n'ont pas accès aux projets dont ils ne sont pas membres.</p>

    <h3>Finalités et base légale</h3>
    <p>Ces données servent uniquement à faire fonctionner le service (connexion, collaboration, notifications d'état). Base légale : exécution du service que vous demandez. Elles ne sont ni vendues ni utilisées à des fins publicitaires.</p>

    <h3>Conservation</h3>
    <p>Vos données sont conservées tant que votre compte existe. À la suppression du compte, vos données personnelles sont effacées ; les projets que vous avez créés sont transférés à un autre membre ou supprimés s'il n'y en a pas.</p>

    <h3>Vos droits</h3>
    <p>Vous pouvez accéder à vos données, les corriger depuis votre profil, ou supprimer votre compte. Pour toute autre demande (accès, portabilité, opposition) :
       <?= $contact !== '' ? '<a href="mailto:' . e($contact) . '">' . e($contact) . '</a>' : '[adresse de contact à renseigner]' ?>.
       Vous pouvez aussi saisir la CNIL (<a href="https://www.cnil.fr" target="_blank" rel="noopener noreferrer">cnil.fr</a>).</p>

    <h3>Cookies et stockage local</h3>
    <ul>
        <li><strong>Cookie de session</strong> (PHPSESSID) : nécessaire pour rester connecté et protéger les formulaires. Il est supprimé à la fermeture du navigateur ou à la déconnexion.</li>
        <li><strong>Préférences locales</strong> (stockage du navigateur) : votre choix de thème clair/sombre et la fermeture de l'avis cookies. Ces données restent sur votre appareil.</li>
    </ul>
    <p><?= e($site) ?> n'utilise ni cookie publicitaire, ni outil de mesure d'audience, ni service tiers de suivi. Ces cookies étant strictement nécessaires, ils ne demandent pas de consentement préalable.</p>

    <p><a href="cgu">Conditions générales d'utilisation</a></p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>