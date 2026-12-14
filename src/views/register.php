<?php ob_start() ?>

<h1>Register</h1>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'register',
	'css' => 'register',
	'content' => ob_get_clean(),
]);
?>