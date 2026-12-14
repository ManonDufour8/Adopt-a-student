<?php ob_start() ?>

<h1>Wizard</h1>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'Wizard',
	'css' => 'wizard',
	'content' => ob_get_clean(),
]);
?>