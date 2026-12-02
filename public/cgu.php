<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
require __DIR__ . '/../includes/bootstrap.php';
$site    = site_name();
$editor  = SiteSetting::get('legal_name');
$contact = SiteSetting::get('legal_email');
$pageTitle = "Conditions générales d'utilisation";
include __DIR__ . '/../includes/header.php';
?>
<div class="card legal">
    <h2>Conditions générales d'utilisation</h2>
    <p class="hint">Dernière mise à jour : <?= date('d/m/Y') ?></p>

    <h3>1. Objet</h3>
    <p><?= e($site) ?> est un service de gestion de projets collaboratif (projets, tâches, discussions, liens et images). Créer un compte ou utiliser le service implique l'acceptation des présentes conditions.</p>

    <h3>2. Compte</h3>
    <p>Vous fournissez des informations exactes et gardez votre mot de passe confidentiel. Vous êtes responsable de l'activité de votre compte. Vous pouvez supprimer votre compte depuis votre profil.</p>

    <h3>3. Contenus et comportement</h3>
    <p>Vous restez responsable des contenus que vous publiez (textes, messages, images, liens). Il est interdit de publier des contenus illicites, haineux, diffamatoires, portant atteinte aux droits d'autrui, ou contenant des virus ou liens malveillants. Un administrateur peut supprimer un contenu ou suspendre un compte en cas de manquement.</p>

    <h3>4. Projets privés et publics</h3>
    <p>Un projet privé n'est accessible qu'à ses membres. Un projet public est visible en lecture seule par les utilisateurs connectés : son nom, sa description, ses tâches, ses liens et ses images sont alors consultables. Le chat n'est jamais visible par les non-membres. Le gestionnaire d'un projet choisit sa visibilité.</p>

    <h3>5. Disponibilité</h3>
    <p>Le service est fourni sans garantie de disponibilité continue. Des maintenances ou interruptions peuvent survenir. Pensez à conserver une copie des informations importantes.</p>

    <h3>6. Propriété intellectuelle</h3>
    <p>Vous conservez vos droits sur vos contenus et nous accordez le droit de les stocker et de les afficher aux personnes autorisées, uniquement pour faire fonctionner le service.</p>

    <h3>7. Responsabilité</h3>
    <p>Le service est fourni « en l'état ». Dans la limite permise par la loi, l'éditeur ne peut être tenu responsable de la perte de données ou des dommages indirects liés à l'utilisation du service.</p>

    <h3>8. Modification des conditions</h3>
    <p>Ces conditions peuvent évoluer. La date de mise à jour figure en haut de la page. L'utilisation du service après modification vaut acceptation.</p>

    <h3>9. Éditeur et hébergeur</h3>
    <p>Éditeur : <?= $editor !== '' ? e($editor) : '[à renseigner dans Administration → Réglages]' ?>.<br>
       Contact : <?= $contact !== '' ? '<a href="mailto:' . e($contact) . '">' . e($contact) . '</a>' : '[à renseigner]' ?>.<br>
       Hébergeur : alwaysdata (<a href="https://www.alwaysdata.com" target="_blank" rel="noopener noreferrer">alwaysdata.com</a>).</p>

    <h3>10. Droit applicable</h3>
    <p>Les présentes conditions sont soumises au droit français.</p>

    <p><a href="confidentialite">Politique de confidentialité et cookies</a></p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>