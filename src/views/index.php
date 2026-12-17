<?php ob_start() ?>

<h1>Page d'accueil</h1>

<button onclick="window.open('/wizard', '_self')">Wizard</button>
<button onclick="window.open('/profiles-feed', '_self')">Profile</button>
<button onclick="window.open('/projects-feed', '_self')">Projects</button>

<!-- <form method="post">
	<?php if (isset($error['oui'])) : ?>
		<p class="style-error"><?= ($error['oui']) ?></p>
	<?php endif ?>
	<label for="oui">Oui :</label>
	<input type="text" id="oui" name="oui">

	<button type="submit">+</button>
</form>

<?php foreach ($nomTable as $oui): ?>
	<p><?= htmlspecialchars((string) $oui['oui']) ?></p>
	<p><?= htmlspecialchars((string) $oui['oui']) ?></p>
	<p><?= htmlspecialchars((string) ($oui['oui'] ? 'O' : 'N')) ?></p>
<?php endforeach; ?> -->

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'home',
	'content' => ob_get_clean(),
]);
?>
 <main class="main__landing">
        <section class="hero manrope">
            <h1 class="hero__title">Une nouvelle génération d'étudiants professionnels et prêts à s'épanouir dans vos
                projets</h1>

            <article class="card">
                <div class="card__body">
                    <img  class="card__avatar" src="" alt="">
                    <div class="card__header">
                        <h2 class="card__name">Nom Étudiant</h2>
                        <div class="card__tags">
                            <span class="card__tag">Bachelor 1</span>
                            <span class="card__tag">Développeur</span>
                        </div>
                    </div>
                    <p class="card__text">Description rapide & simple</p>
                    <a href="" class="btn btn--blue card__btn">En savoir plus</a>
                </div>
            </article>

            <div class="hero__actions">
                <a href="" class="btn btn--blue">Trouver le profil parfait</a>
                <a href="" class="btn btn--pink">Découvrez les projets</a>
            </div>
        </section>
        <section class="Projects__section manrope">
            <p class="title__section__projects">Des projets crées de toute pièces</p>
            <p class="description__section__projects">Découvrez les projets crées par tous nos étudiants dans leur
                domaine d'apprentissage !</p>
            <div class="section__speciality">
                <div class="Design__tag">Designer</div>
                <div class="Dev__tag">Developpeur</div>
                <div class="Market__tag">Marketing</div>
            </div>
            <div class="project__list">
                <article class="project__glimpse project__glimpse--side project__glimpse--market">
                    <img class="project__image" src="assets/img/brand/axel.jpg" alt="Aperçu du projet">
                    <div class="project__bar">
                        <h3 class="project__name">Nom du projet</h3>
                        <div class="project__tags">
                            <span class="project__tag">Marketing Digital</span>
                            <span class="project__tag project__tag--dark">Bachelor 1</span>
                        </div>
                    </div>
                </article>

                <article class="project__glimpse project__glimpse--main">
                    <img class="project__image" src="assets/img/brand/chienquifaiswoufwouf.jpg" alt="Aperçu du projet">
                    <div class="project__bar">
                        <h3 class="project__name">Nom du projet</h3>
                        <div class="project__tags">
                            <span class="project__tag">Developpement Web</span>
                            <span class="project__tag project__tag--dark">Bachelor 1</span>
                        </div>
                    </div>
                </article>

                <article class="project__glimpse project__glimpse--side project__glimpse--design">
                    <img class="project__image" src="assets/img/brand/Mathys.jpg" alt="Aperçu du projet">
                    <div class="project__bar">
                        <h3 class="project__name">Nom du projet</h3>
                        <div class="project__tags">
                            <span class="project__tag">Design Graphique</span>
                            <span class="project__tag project__tag--dark">Bachelor 1</span>
                        </div>
                    </div>
                </article>
            </div>
            <a href="" class="project__more">Voir plus de projets</a>
        </section>
    </main>