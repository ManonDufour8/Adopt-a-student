<br>
  <div class="img__project">
      <img src="assets/image/<?= htmlspecialchars($student['student_picture']) ?>" alt="Image du projet de: <?= htmlspecialchars($student['full_name']) ?>">
  </div>
  <h2><?= htmlspecialchars($student['full_name']) ?></h2>
  <p><?= htmlspecialchars($student['level_name']) ?></p>
  <p><?= htmlspecialchars($student['hook_sentence']) ?></p>
  <p><?= htmlspecialchars($student['specialty_name']) ?></p>
  <p><?= htmlspecialchars($student['contract_name']) ?></p>

  <a href="/detail?id=<?= $student['student_id'] ?>">Voir plus</a>