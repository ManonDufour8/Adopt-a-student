					<?php foreach ($projects as $project): ?>
						<article class="project <?= getSpecialtyTheme($project['specialty_name'] ?? '') ?>" id="project-<?= (int) $project['project_id'] ?>">
							<div class="project__img">
								<?php if (!empty($project['project_picture'])): ?>
									<img src="/assets/image/projects/<?= htmlspecialchars($project['project_picture']) ?>" alt="Projet : <?= htmlspecialchars($project['title']) ?>">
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
