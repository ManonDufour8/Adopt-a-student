<div class="profile-card__banner"></div>

<div class="profile-card__inner">
	<img
		class="profile-card__pfp"
		src="/assets/image/students/<?= htmlspecialchars($student['student_picture']) ?>"
		alt="Photo de <?= htmlspecialchars($student['full_name']) ?>">

	<div class="profile-card__top">
		<div>
			<h2 class="profile-card__name"><?= htmlspecialchars($student['full_name']) ?></h2>
			<p class="profile-card__specialty"><?= htmlspecialchars($student['specialty_name']) ?></p>
		</div>
		<div class="profile-card__badges">
			<span class="year"><?= htmlspecialchars($student['level_name']) ?></span>
			<span class="category"><?= htmlspecialchars($student['contract_name']) ?></span>
		</div>
	</div>

	<p class="profile-card__hook"><?= htmlspecialchars($student['hook_sentence']) ?></p>

	<div class="profile-card__footer">
		<a href="/detail?id=<?= (int) $student['student_id'] ?>" class="btn">Voir le profil</a>
	</div>
</div>
