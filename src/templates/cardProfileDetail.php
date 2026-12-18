			<div class="student__card">
				<img class="student__pfp" src="/assets/image/students/<?= htmlspecialchars($students['student_picture']) ?>" alt="Photo de <?= htmlspecialchars($fullName) ?>">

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
				<?php if (empty($students['portfolio_url']) && empty($students['cv_url'])): ?>
					<p class="skills__txt">Aucune information complémentaire.</p>
				<?php else: ?>
					<div class="info__links">
						<?php if (!empty($students['portfolio_url'])): ?>
							<a class="skills__link" href="<?= htmlspecialchars($students['portfolio_url']) ?>" target="_blank">Portfolio ↗</a>
						<?php endif; ?>
						<?php if (!empty($students['cv_url'])): ?>
							<a class="skills__link" href="/assets/image/<?= htmlspecialchars($students['cv_url']) ?>" target="_blank">Voir le CV ↗</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
