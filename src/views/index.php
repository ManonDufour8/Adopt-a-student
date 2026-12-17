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

			<article class="card">
				<div class="card__top">
					<span class="card__badge">Profil à découvrir</span>
					<span class="card__pill">B2</span>
				</div>

				<div class="card__body">
					<div class="card__header">
						<img class="card__avatar" src="/assets/image/pngegg.png" alt="Photo de Manon Dufour">
						<div class="card__identity">
							<h2 class="card__name">Manon Dufour</h2>
							<p class="card__specialty">Développement Web</p>
						</div>
					</div>

					<p class="card__text">Fiabilité technique et réactivité pour faire avancer vos chantiers web.</p>

					<div class="card__footer">
						<a href="/detail?id=4" class="btn btn--blue card__btn">En savoir plus</a>
					</div>
				</div>
			</article>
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
