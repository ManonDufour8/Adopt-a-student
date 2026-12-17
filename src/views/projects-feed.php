<?php ob_start() ?>

<h1>feed de projet</h1>

<section>
	<form method="GET" action="/projects-feed">
		<div name="specialty">
				<input type="hidden" id="specialty" name="specialty" value="<?= htmlspecialchars(
      $specialty,
    ) ?>">
			  <button type="button" <?php if ($specialty == "Création / Design") {
       echo "active";
     } ?> onclick="document.getElementById('specialty').value ='Création / Design'; this.form.submit()">Création / Design</button>
			  <button type="button" <?php if ($specialty == "Développement Web") {
       echo "active";
     } ?> onclick="document.getElementById('specialty').value ='Développement Web'; this.form.submit()">Développement Web</button>
			  <button type="button" <?php if ($specialty == "Marketing Digital") {
       echo "active";
     } ?> onclick="document.getElementById('specialty').value ='Marketing Digital'; this.form.submit()">Marketing Digital</button>
		</div>
		
		<div>
			<?php if (!empty($specialty)) { ?>
				<a href="/projects-feed">Réinitialiser</a>
			<?php } ?>
		</div>
	</form>
</section>

<?php if (empty($projects)): ?>
    <p>Aucun projet disponible pour le moment.</p>
<?php else: ?>
<div class="projects__feed">
	<?php foreach ($projects as $project) { ?>
		<div class="project-card">
			<?php include 'templates/cardProject.php'; ?>
		</div>
	<?php } ?>
</div>
<?php endif; ?>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
	'title' => 'projects-feed',
	'css' => 'projects-feed',
	'content' => ob_get_clean(),
]);
?>