<?php ob_start()?>

	<p>Date de création : <?= $project['creation_date'] ?></p>
	<p>Date de publication : <?= $project['publication_date'] ?></p>

	<h3>Informations supplémentaires :</h3>
	<p>URL du projet : <?= $project['project_url'] ?></p>


    <main class="student">

        <div class="banner__student">
            <img class="banner__student__img" src="assets/img/brand/uiiiiiiiiiia.png" alt="">
        </div>

        <div class="student__detail__back">
            <div class="student__detail__backgrond">
                <img class="student__pfp" src="assets/img/brand/uiiiiiiiiiia.png" alt="Photo de : <?= $students['full_name'] ?>">
                <div class="student__detail__background__top">
                    <div class="student__name">
                        <p class="student__name__txt"><?= $fullName ?></p>
                        <p class="student__speciality">Profil Developpeur</p>
                    </div>
                    <div class="filter__category">
                        <div class="year">Bachelor 1</div>
                    </div>
                </div>
                <p class="hook"><?= $students['hook_sentence'] ?></p>
                <div class="description">
                    <p class="description__title">Description :</p>
                    <p class="description__txt"><?= $students['resume'] ?></p>
                </div>
            </div>

            <div class="description description__full">
                <p class="skills__title">Compétences :</p>
                <div class="tags">
                    <span class="tag">Développeur Web</span>
                    <span class="tag">Front Developpement</span>
                    <span class="tag">Back-end</span>
                </div>
            </div>

            <div class="description description__full">
                <p class="skills__title">Logiciels Utilisés</p>
                <div class="tags">
                    <span class="tag">Visual Studio Code</span>
                    <span class="tag">Docker</span>
                    <span class="tag">Github</span>
                    <span class="tag tag__pink">Blender</span>
                </div>
            </div>

            <div class="description description__full">
                <p class="skills__title">Recherches :</p>
                <p class="skills__txt">Recherches de stage 2 Mois</p>
                <p class="skills__txt">Recherche de stage 4 Mois</p>
            </div>

            <div class="description description__full">
                <p class="skills__title">Informations Complémentaires :</p>
                <p class="skills__txt"><?= $students['portfolio_url'] ?></p>
				<div class="skills__txt">
					<img src="" alt="CV de : <?= $students['full_name'] ?>">
				</div>
            </div>
        </div>
	<?php foreach ($projects as $project) { ?>
        <section class="hero">
            <h2 class="section__title">Projets</h2>
            <article class="project">
                <div class="project__img">
					<img src="" alt="Projet : <?= $project['title'] ?>">
				</div>
                <div class="project__body">
                    <div class="project__top">
                        <p class="project__name"><?= $project['title'] ?></p>
                        <div class="project__tags">
                            <span class="year year__wide">Développement Web</span>
                            <span class="year">Bachelor 1</span>
                        </div>
                    </div>
                    <p class="project__title">Compétences</p>
                    <ul class="project__list">
                        <li class="project__txt">Codage HTML/CSS</li>
                        <li class="project__txt">JavaScript</li>
                        <li class="project__txt">PHP</li>
                    </ul>
                    <p class="project__title">Description :</p>
                    <p class="project__txt"><?= $project['description'] ?></p>
                    <a href="<?= $project['github_url'] ?>" class="btn">Voir Le GitHub</a>
                </div>
            </article>
        </section>
		<?php } ?>
        <section class="section">
            <h2 class="section__title">Nos Collaborateurs</h2>
            <div class="collab manrope">
                <img class="collab__pfp" src="assets/img/brand/uiiiiiiiiiia.png" alt="">
                <p class="name__collab">Nom Etudiant</p>
                <div class="tag ">Bachelor 1</div>
            </div>
            <div class="collab manrope">
                <img class="collab__pfp" src="assets/img/brand/uiiiiiiiiiia.png" alt="">
                <p class="name__collab">Nom Etudiant</p>
                <div class="tag ">Bachelor 1</div>
            </div>
        </section>
        <section class="othersproject">
            <h2 class="section__title">Découvrez D’autres Projets</h2>
            <article class="project">
                <div class="project__img"></div>
                <div class="project__body">
                    <div class="project__top">
                        <p class="project__name">Nom du projet</p>
                        <div class="project__tags">
                            <span class="year year__wide">Développement Web</span>
                            <span class="year">Bachelor 1</span>
                        </div>
                    </div>
                    <p class="project__title">Compétences</p>
                    <ul class="project__list">
                        <li class="project__txt">Codage HTML/CSS</li>
                        <li class="project__txt">JavaScript</li>
                        <li class="project__txt">PHP</li>
                    </ul>
                    <p class="project__title">Description :</p>
                    <p class="project__txt">Lorem ipsumLorem ipsumLorem ipsumLorem ipsumLorem ipsumLorem ipsumLorem
                        ipsumLorem ipsum</p>
                    <a href="" class="btn">Voir Le GitHub</a>
                </div>
            </article>
        </section>
    </main>

	<button onclick="window.open('/profiles-feed', '_self')">Retour vers l'accueil</button>
    
<?php
renderTemplate('default', [
	'title' => 'detail',
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>