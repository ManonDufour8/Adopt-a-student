<?php ob_start() ?>

<h1>Page d'accueil</h1>

<div class="card__random__student">
    <?php if ($student): ?>
        <div class="student-card">
            <?php include 'templates/cardProfile.php'; ?>
        </div>
    <?php else: ?>
        <p>Aucun étudiant disponible pour le moment.</p>
    <?php endif; ?>
</div>

<button onclick="window.open('/wizard', '_self')">Wizard</button>
<button onclick="window.open('/profiles-feed', '_self')">Profile</button>
<button onclick="window.open('/projects-feed', '_self')">Projects</button>

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'home',
	'content' => ob_get_clean(),
]);
?>