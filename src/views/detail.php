<?php
ob_start();
$theme = getSpecialtyTheme($students['specialty_name'] ?? '');
?>

<div class="student <?= $theme ?>">
	<?php if (empty($students)): ?>
		<div class="detail__empty">
			<h1>Étudiant introuvable</h1>
			<p>Ce profil n'existe pas.</p>
			<a href="/profiles-feed" class="btn-back">Retour aux profils</a>
		</div>
	<?php else: ?>
		<div class="banner__student"></div>

		<div class="student__detail__back">
		  <?php include "templates/cardProfileDetail.php"; ?>
		</div>

		<section class="hero">
			<h2 class="section__title">Projets</h2>
			<?php if (empty($projects)): ?>
				<p class="empty__msg">Aucun projet pour le moment.</p>
			<?php else: ?>

			<div class="projects__grid">
			  <?php include "templates/cardProjectDetail.php"; ?>
			</div>

			<?php endif; ?>
		</section>

		<?php if (!empty($otherStudents)): ?>
			<section class="section">
				<h2 class="section__title">Découvrez d'autres profils</h2>
				<div class="collabs__grid">
					<?php foreach ($otherStudents as $other): ?>
						<a href="/detail?id=<?= (int) $other["student_id"] ?>" class="collab <?= getSpecialtyTheme($other["specialty_name"] ?? '') ?>">
							<img class="collab__pfp" src="/assets/image/students/<?= htmlspecialchars(
         $other["student_picture"],
       ) ?>" alt="Photo de <?= htmlspecialchars($other["full_name"]) ?>">
							<div class="collab__info">
								<p class="name__collab"><?= htmlspecialchars($other["full_name"]) ?></p>
								<?php if (!empty($other["specialty_name"])): ?>
									<p class="collab__spe"><?= htmlspecialchars($other["specialty_name"]) ?></p>
								<?php endif; ?>
							</div>
							<?php if (!empty($other["level_name"])): ?>
								<span class="tag tag--dark"><?= htmlspecialchars($other["level_name"]) ?></span>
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
						<article class="project <?= getSpecialtyTheme($otherProject["specialty_name"] ?? '') ?>">
							<div class="project__img">
								<?php if (!empty($otherProject["project_picture"])): ?>
									<img src="/assets/image/projects/<?= htmlspecialchars($otherProject["project_picture"]) ?>" alt="Projet : <?= htmlspecialchars($otherProject["title"]) ?>">
								<?php endif; ?>
							</div>
							<div class="project__body">
								<div class="project__top">
									<h3 class="project__name"><?= htmlspecialchars($otherProject["title"]) ?></h3>
								</div>
								<div class="project__actions">
									<a href="/detail?id=<?= (int) $otherProject["student_id"] ?>#project-<?= (int) $otherProject["project_id"] ?>" class="btn">En savoir plus</a>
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

<?php renderTemplate("default", [
  "title" => $fullName,
  "css" => "detail",
  "theme" => $theme,
  "content" => ob_get_clean(),
]);
?>
