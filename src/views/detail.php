<?php ob_start()?>

<h1>Détail de : <?= $fullName ?></h1>

<div class="img__profile">
	<img src="" alt="Photo de : <?= $students['full_name'] ?>">
</div>
<p><?= $students['hook_sentence'] ?></p>
<p><?= $students['resume'] ?></p>
<p><?= $students['portfolio_url'] ?></p>
<div class="img__cv">
	<img src="" alt="CV de : <?= $students['full_name'] ?>">
</div>

<br>
<h2>Projets :</h2>
<br>
<?php foreach ($projects as $project) { ?>
	<h3><?= $project['title'] ?></h3>
	<p>Date de création : <?= $project['creation_date'] ?></p>
	<p>Date de publication : <?= $project['publication_date'] ?></p>
	<p>Description : <?= $project['description'] ?></p>
	<div class="img__project">
		<img src="" alt="Projet : <?= $project['title'] ?>">
	</div>
	<h3>Informations supplémentaires :</h3>
	<p>URL du projet : <?= $project['project_url'] ?></p>
	<p>URL de Github : <?= $project['github_url'] ?></p>
	<br>
<?php } ?>

<button onclick="window.open('/profiles-feed', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'detail',
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>