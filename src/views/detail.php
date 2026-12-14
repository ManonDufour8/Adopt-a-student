<?php ob_start() ?>

<h1>Détail</h1>

<button onclick="window.open('/profiles-feed', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'detail',
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>