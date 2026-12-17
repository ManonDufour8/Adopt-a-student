<br>
<h2><?= htmlspecialchars($project['title']) ?></h2>
<div class="img__project">
    <img src="assets/image/<?= htmlspecialchars($project['project_picture']) ?>" alt="Projet : <?= htmlspecialchars($project['title']) ?>">
</div>

<a href="/detail?id=<?= $project['student_id'] ?>">Voir plus</a>