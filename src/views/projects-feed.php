<?php ob_start(); ?>

<div class="feed">
	<div class="feed__banner">
		<div class="feed__banner-inner">
			<h1 class="feed__title">Liste des projets</h1>
			<p class="feed__subtitle">Explorez les réalisations des étudiants de La Manu par spécialité.</p>
		</div>
	</div>

	<section class="filters">
		<form class="filters__form" method="GET" action="/projects-feed">
			<input type="hidden" id="specialty" name="specialty" value="<?= htmlspecialchars($specialty) ?>">

			<div class="filters__block">
				<span class="filters__label">Spécialité</span>
				<div class="filters__tabs">
					<button
						type="button"
						class="filter__tab filter__tab--all <?php if ($specialty == '') { echo 'active'; } ?>"
						onclick="document.getElementById('specialty').value = ''; this.form.submit()">
						Toutes
					</button>
					<button
						type="button"
						class="filter__tab filter__tab--design <?php if ($specialty == 'Création / Design') { echo 'active'; } ?>"
						onclick="document.getElementById('specialty').value = 'Création / Design'; this.form.submit()">
						Création / Design
					</button>
					<button
						type="button"
						class="filter__tab filter__tab--dev <?php if ($specialty == 'Développement Web') { echo 'active'; } ?>"
						onclick="document.getElementById('specialty').value = 'Développement Web'; this.form.submit()">
						Développement Web
					</button>
					<button
						type="button"
						class="filter__tab filter__tab--market <?php if ($specialty == 'Marketing Digital') { echo 'active'; } ?>"
						onclick="document.getElementById('specialty').value = 'Marketing Digital'; this.form.submit()">
						Marketing Digital
					</button>
				</div>
			</div>

			<?php if (!empty($specialty)) { ?>
				<div class="filters__actions">
					<a href="/projects-feed" class="btn btn--outline">Réinitialiser</a>
				</div>
			<?php } ?>
		</form>
	</section>

	<section class="feed__content">
		<?php if (empty($projects)): ?>
			<div class="feed__empty">
				<p>Aucun projet disponible pour le moment.</p>
			</div>
		<?php else: ?>
			<div class="projects__feed">
				<?php foreach ($projects as $project) { ?>
					<article class="project-card <?= getSpecialtyTheme($project['specialty_name'] ?? '') ?>">
						<?php include 'templates/cardProject.php'; ?>
					</article>
				<?php } ?>
			</div>
		<?php endif; ?>
	</section>

	<a href="/index" class="btn-back">← Retour à l'accueil</a>
</div>

<?php
renderTemplate('default', [
	'title' => 'Liste des projets',
	'css' => 'projects-feed',
	'theme' => !empty($specialty) ? getSpecialtyTheme($specialty) : 'theme-dev',
	'content' => ob_get_clean(),
]);
?>
