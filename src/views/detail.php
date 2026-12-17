<?php ob_start(); ?>

<div class="student">
	<?php if (empty($students)): ?>
		<div class="detail__empty">
			<h1>Étudiant introuvable</h1>
			<p>Ce profil n'existe pas.</p>
			<a href="/profiles-feed" class="btn-back">Retour aux profils</a>
		</div>
	<?php else: ?>
		<div class="banner__student"></div>

		<div class="student__detail__back">
			<div class="student__card">
				<img class="student__pfp" src="/assets/image/<?= htmlspecialchars($students['student_picture']) ?>" alt="Photo de <?= htmlspecialchars($fullName) ?>">

				<div class="student__card__top">
					<div class="student__name">
						<h1 class="student__name__txt"><?= htmlspecialchars($fullName) ?></h1>
						<p class="student__speciality"><?= htmlspecialchars($students['specialty_name'] ?? 'Non renseignée') ?></p>
					</div>
					<div class="filter__category">
						<?php if (!empty($students['level_name'])): ?>
							<span class="year"><?= htmlspecialchars($students['level_name']) ?></span>
						<?php endif; ?>
						<?php if (!empty($students['contract_name'])): ?>
							<span class="category"><?= htmlspecialchars($students['contract_name']) ?></span>
						<?php endif; ?>
					</div>
				</div>

				<div class="description">
					<p class="description__title">Description :</p>
					<p class="description__txt"><?= htmlspecialchars($students['resume'] ?? '') ?></p>
				</div>
			</div>

			<div class="description description__full">
				<p class="skills__title">Compétences :</p>
				<?php if (empty($studentSkills)): ?>
					<p class="skills__txt">Aucune compétence renseignée.</p>
				<?php else: ?>
					<div class="tags">
						<?php foreach ($studentSkills as $skill): ?>
							<span class="tag"><?= htmlspecialchars($skill['skill_name']) ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="description description__full">
				<p class="skills__title">Informations Complémentaires :</p>
				<?php if (empty($students['portfolio_url']) && empty($students['cv_picture'])): ?>
					<p class="skills__txt">Aucune information complémentaire.</p>
				<?php else: ?>
					<div class="info__links">
						<?php if (!empty($students['portfolio_url'])): ?>
							<a class="skills__link" href="<?= htmlspecialchars($students['portfolio_url']) ?>" target="_blank">Portfolio</a>
						<?php endif; ?>
						<?php if (!empty($students['cv_picture'])): ?>
							<a class="skills__link" href="/assets/image/<?= htmlspecialchars($students['cv_picture']) ?>" target="_blank">Voir le CV</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<section class="hero">
			<h2 class="section__title">Projets</h2>
			<?php if (empty($projects)): ?>
				<p class="empty__msg">Aucun projet pour le moment.</p>
			<?php else: ?>
				<div class="projects__grid">
					<?php foreach ($projects as $project): ?>
						<article class="project" id="project-<?= (int) $project['project_id'] ?>">
							<div class="project__img">
								<?php if (!empty($project['project_picture'])): ?>
									<img src="/assets/image/<?= htmlspecialchars($project['project_picture']) ?>" alt="Projet : <?= htmlspecialchars($project['title']) ?>">
								<?php endif; ?>
							</div>
							<div class="project__body">
								<div class="project__top">
									<h3 class="project__name"><?= htmlspecialchars($project['title']) ?></h3>
									<div class="project__tags">
										<?php if (!empty($project['specialty_name'])): ?>
											<span class="year year__wide"><?= htmlspecialchars($project['specialty_name']) ?></span>
										<?php endif; ?>
										<?php if (!empty($students['level_name'])): ?>
											<span class="year"><?= htmlspecialchars($students['level_name']) ?></span>
										<?php endif; ?>
									</div>
								</div>

								<p class="project__title">Compétences :</p>
								<?php if (empty($project['skills'])): ?>
									<p class="project__txt">Aucune compétence renseignée.</p>
								<?php else: ?>
									<ul class="project__list">
										<?php foreach ($project['skills'] as $skill): ?>
											<li class="project__txt"><?= htmlspecialchars($skill['skill_name']) ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<p class="project__title">Description :</p>
								<p class="project__txt"><?= htmlspecialchars($project['description']) ?></p>

								<div class="project__footer">
									<div class="project__dates">
										<span>Créé le <?= date('d/m/Y', strtotime($project['creation_date'])) ?></span>
										<span>Publié le <?= date('d/m/Y', strtotime($project['publication_date'])) ?></span>
									</div>
									<div class="project__actions">
										<?php if (!empty($project['project_url'])): ?>
											<a href="<?= htmlspecialchars($project['project_url']) ?>" target="_blank" class="btn btn--outline">Voir le projet</a>
										<?php endif; ?>
										<?php if (!empty($project['github_url'])): ?>
											<a href="<?= htmlspecialchars($project['github_url']) ?>" target="_blank" class="btn">Voir le GitHub</a>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>

		<?php if (!empty($otherStudents)): ?>
			<section class="section">
				<h2 class="section__title">Découvrez d'autres profils</h2>
				<div class="collabs__grid">
					<?php foreach ($otherStudents as $other): ?>
						<a href="/detail?id=<?= (int) $other['student_id'] ?>" class="collab">
							<img class="collab__pfp" src="/assets/image/<?= htmlspecialchars($other['student_picture']) ?>" alt="Photo de <?= htmlspecialchars($other['full_name']) ?>">
							<div class="collab__info">
								<p class="name__collab"><?= htmlspecialchars($other['full_name']) ?></p>
								<?php if (!empty($other['specialty_name'])): ?>
									<p class="collab__spe"><?= htmlspecialchars($other['specialty_name']) ?></p>
								<?php endif; ?>
							</div>
							<?php if (!empty($other['level_name'])): ?>
								<span class="tag tag--dark"><?= htmlspecialchars($other['level_name']) ?></span>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if (!empty($otherProjects)): ?>
			<section class="othersproject">
				<h2 class="section__title">Découvrez d'autres projets</h2>
				<div class="projects__grid">
					<?php foreach ($otherProjects as $otherProject): ?>
						<article class="project">
							<div class="project__img">
								<?php if (!empty($otherProject['project_picture'])): ?>
									<img src="/assets/image/<?= htmlspecialchars($otherProject['project_picture']) ?>" alt="Projet : <?= htmlspecialchars($otherProject['title']) ?>">
								<?php endif; ?>
							</div>
							<div class="project__body">
								<div class="project__top">
									<h3 class="project__name"><?= htmlspecialchars($otherProject['title']) ?></h3>
									<div class="project__tags">
										<?php if (!empty($otherProject['specialty_name'])): ?>
											<span class="year year__wide"><?= htmlspecialchars($otherProject['specialty_name']) ?></span>
										<?php endif; ?>
									</div>
								</div>

								<p class="project__title">Compétences :</p>
								<?php if (empty($otherProject['skills'])): ?>
									<p class="project__txt">Aucune compétence renseignée.</p>
								<?php else: ?>
									<ul class="project__list">
										<?php foreach ($otherProject['skills'] as $skill): ?>
											<li class="project__txt"><?= htmlspecialchars($skill['skill_name']) ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<p class="project__title">Description :</p>
								<p class="project__txt"><?= htmlspecialchars($otherProject['description']) ?></p>

								<div class="project__footer">
									<div class="project__dates">
										<span>Publié le <?= date('d/m/Y', strtotime($otherProject['publication_date'])) ?></span>
									</div>
									<div class="project__actions">
										<a href="/detail?id=<?= (int) $otherProject['student_id'] ?>#project-<?= (int) $otherProject['project_id'] ?>" class="btn">En savoir plus</a>
									</div>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<a href="/profiles-feed" class="btn-back">← Retour aux profils</a>
	<?php endif; ?>
</div>

<?php
renderTemplate('default', [
	'title' => $fullName,
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>
