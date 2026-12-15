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

<h2>Projets :</h2>

<p><?= $title ?></p>
<p>Date de création : <?= $creation_date ?></p>
<p>Date de publication : <?= $publication_date ?></p>
<p>Description : <?= $description ?></p>
<div class="img__project">
	<img src="" alt="Projet : <?= $title ?>">
</div>
<h3>Informations supplémentaires :</h3>
<p>URL du projet : <?= $project_url ?></p>
<p>URL de Github : <?= $github_url ?></p>

<button onclick="window.open('/profiles-feed', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'detail',
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>