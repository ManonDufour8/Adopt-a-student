<?php ob_start() ?>

<h1>Prolifes</h1>

<div class="card">
	<p>titre</p>
	<button onclick="window.open('/detail', '_self')">Détail</button>
</div>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'Wizard',
	'css' => 'profiles-feed',
	'content' => ob_get_clean(),
]);
?>