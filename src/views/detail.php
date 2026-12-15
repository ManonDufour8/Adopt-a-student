<?php ob_start(); ?>

<h1>Détail de : <?= $fullName ?></h1>

<div class="img__profile">
	<img src="" alt="Photo de : <?= $fullName ?>">
</div>
<p><?= $hook_sentence ?></p>
<p><?= $resume ?></p>
<p><?= $portfolio_url ?></p>
<div class="img__cv">
	<img src="" alt="CV de : <?= $fullName ?>">
</div>


<button onclick="window.open('/profiles-feed', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'detail',
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>