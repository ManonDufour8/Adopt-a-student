<?php ob_start() ?>

<h1>feed de projet</h1>

<div class="projects__feed">
	<?php foreach ($projects as $project) { ?>
		<div class="project-card">
			<?php include 'templates/cardProject.php'; ?>
		</div>
	<?php } ?>
</div>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'projects-feed',
	'css' => 'projects-feed',
	'content' => ob_get_clean(),
]);
?>