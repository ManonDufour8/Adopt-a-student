<?php ob_start(); ?>

<div class="home">
	<section class="hero">
		<div class="hero__inner">
			<div class="hero__content">
				<h1 class="hero__title">Une nouvelle génération d'étudiants professionnels et prêts à s'épanouir dans vos projets</h1>
				<p class="hero__subtitle">Trouvez rapidement un profil en création, développement web ou marketing digital pour vos stages et alternances.</p>

				<div class="hero__actions">
					<a href="/wizard" class="btn btn--dark">Trouver le profil parfait</a>
					<a href="/profiles-feed" class="btn btn--outline">Voir les profils</a>
					<a href="/projects-feed" class="btn btn--pink">Découvrir les projets</a>
				</div>
			</div>

			<?php if (!empty($student)): ?>
				<article class="card <?= getSpecialtyTheme($student['specialty_name'] ?? '') ?>">
					<div class="card__top">
						<span class="card__badge">Profil à découvrir</span>
						<?php if (!empty($student['level_name'])): ?>
							<span class="card__pill"><?= htmlspecialchars($student['level_name']) ?></span>
						<?php endif; ?>
					</div>

					<div class="card__body">
						<div class="card__header">
							<img class="card__avatar" src="/assets/image/students/<?= htmlspecialchars($student['student_picture'] ?? '') ?>" alt="Photo de <?= htmlspecialchars($student['full_name'] ?? 'Étudiant') ?>">
							<div class="card__identity">
								<h2 class="card__name"><?= htmlspecialchars($student['full_name'] ?? '') ?></h2>
								<p class="card__specialty"><?= htmlspecialchars($student['specialty_name'] ?? 'Non renseignée') ?></p>
							</div>
						</div>

						<p class="card__text"><?= htmlspecialchars($student['hook_sentence'] ?? '') ?></p>

						<div class="card__footer">
							<a href="/detail?id=<?= (int) $student['student_id'] ?>" class="btn btn--blue card__btn">En savoir plus</a>
						</div>
					</div>
				</article>
			<?php else: ?>
				<article class="card">
					<div class="card__top">
						<span class="card__badge">Profil à découvrir</span>
					</div>
					<div class="card__body">
						<p class="card__text">Aucun étudiant disponible pour le moment.</p>
					</div>
				</article>
			<?php endif; ?>
		</div>
	</section>
</div>

<?php
renderTemplate('default', [
	'title' => 'Accueil',
	'css' => 'home',
	'content' => ob_get_clean(),
]);
?>
