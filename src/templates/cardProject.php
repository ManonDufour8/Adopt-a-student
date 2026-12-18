<div class="project-card__img">
	<?php if (!empty($project['project_picture'])): ?>
		<img src="/assets/image/projects/<?= htmlspecialchars($project['project_picture']) ?>" alt="Projet : <?= htmlspecialchars($project['title']) ?>">
	<?php endif; ?>
</div>

<div class="project-card__body">
	<div class="project-card__top">
		<h2 class="project-card__title"><?= htmlspecialchars($project['title']) ?></h2>
		<?php if (!empty($project['specialty_name'])): ?>
			<span class="year"><?= htmlspecialchars($project['specialty_name']) ?></span>
		<?php endif; ?>
	</div>

	<?php if (!empty($project['description'])): ?>
		<p class="project-card__desc"><?= htmlspecialchars($project['description']) ?></p>
	<?php endif; ?>

	<div class="project-card__footer">
		<a href="/detail?id=<?= (int) $project['student_id'] ?>#project-<?= (int) $project['project_id'] ?>" class="btn">Voir plus</a>
	</div>
</div>
