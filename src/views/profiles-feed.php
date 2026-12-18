<?php ob_start(); ?>

<div class="feed">
	<div class="feed__banner">
		<div class="feed__banner-inner">
			<h1 class="feed__title">Liste des profils</h1>
			<p class="feed__subtitle">Découvrez les talents de La Manu disponibles en stage ou en alternance.</p>
		</div>
	</div>

	<section class="filters">
		<form class="filters__form" method="GET" action="/profiles-feed">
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

			<div class="filters__row">
				<div class="filters__field">
					<label class="filters__label" for="contract">Type de contrat</label>
					<select class="filters__select" id="contract" name="contract">
						<option value="">Tous</option>
						<option value="Stage" <?php if ($contract == 'Stage') { echo 'selected'; } ?>>Stage</option>
						<option value="Alternance" <?php if ($contract == 'Alternance') { echo 'selected'; } ?>>Alternance</option>
					</select>
				</div>

				<div class="filters__field">
					<label class="filters__label" for="level">Niveau</label>
					<select class="filters__select" id="level" name="level">
						<option value="">Tous</option>
						<option value="B1" <?php if ($level == 'B1') { echo 'selected'; } ?>>B1</option>
						<option value="B2" <?php if ($level == 'B2') { echo 'selected'; } ?>>B2</option>
					</select>
				</div>

				<div class="filters__actions">
					<button type="submit" class="btn">Filtrer</button>
					<?php if (!empty($level) || !empty($contract) || !empty($specialty)) { ?>
						<a href="/profiles-feed" class="btn btn--outline">Réinitialiser</a>
					<?php } ?>
				</div>
			</div>
		</form>
	</section>

	<section class="feed__content">
		<?php if (empty($all_stud)): ?>
			<div class="feed__empty">
				<p>Aucun profil disponible pour le moment.</p>
			</div>
		<?php else: ?>
			<div class="profiles__feed">
				<?php foreach ($all_stud as $student) { ?>
					<article class="profile-card <?= getSpecialtyTheme($student['specialty_name'] ?? '') ?>">
						<?php include 'templates/cardProfile.php'; ?>
					</article>
				<?php } ?>
			</div>
		<?php endif; ?>
	</section>

	<a href="/index" class="btn-back">← Retour à l'accueil</a>
</div>

<?php
renderTemplate('default', [
	'title' => 'Liste des profils',
	'css' => 'profiles-feed',
	'theme' => !empty($specialty) ? getSpecialtyTheme($specialty) : 'theme-dev',
	'content' => ob_get_clean(),
]);
?>
