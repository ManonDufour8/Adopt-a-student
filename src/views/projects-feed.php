<?php ob_start() ?>

<h1>feed de projet</h1>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'projects-feed',
	'css' => 'projects-feed',
	'content' => ob_get_clean(),
]);
?>