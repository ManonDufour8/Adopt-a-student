<?php ob_start() ?>

<h1>Wizard</h1>

<form method="post">

    <label for="research">Que recherchez-vous ?</label>
    <select id="research" name="research">
        <?php foreach ($specialties as $item) : ?>
            <?php $id = (int) $item['specialty_id']; ?>
            <option value="<?= $id ?>" <?= (($_POST['research'] ?? '') == $id) ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['specialty_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['research'])) : ?>
        <p class="style-error"><?= htmlspecialchars($error['research']) ?></p>
    <?php endif; ?>
    <br>

    <label for="level">Quel niveau recherchez-vous ?</label>
    <select id="level" name="level">
        <?php foreach ($levels as $item) : ?>
            <?php $id = (int) $item['level_id']; ?>
            <option value="<?= $id ?>" <?= (($_POST['level'] ?? '') == $id) ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['level_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['level'])) : ?>
        <p class="style-error"><?= htmlspecialchars($error['level']) ?></p>
    <?php endif; ?>
    <br>

    <label for="skill">Quel logiciel recherchez-vous ?</label>
    <select id="skill" name="skill">
        <?php foreach ($skills as $item) : ?>
            <?php $id = (int) $item['skill_id']; ?>
            <option value="<?= $id ?>" <?= (($_POST['skill'] ?? '') == $id) ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['skill_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['skill'])) : ?>
        <p class="style-error"><?= htmlspecialchars($error['skill']) ?></p>
    <?php endif; ?>
    <br>

    <label for="contract">Quel contrat recherchez-vous ?</label>
    <select id="contract" name="contract">
        <?php foreach ($contracts as $item) : ?>
            <?php $id = (int) $item['contract_id']; ?>
            <option value="<?= $id ?>" <?= (($_POST['contract'] ?? '') == $id) ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['contract_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['contract'])) : ?>
        <p class="style-error"><?= htmlspecialchars($error['contract']) ?></p>
    <?php endif; ?>
    <br>

    <button type="submit" id="submit">Rechercher</button>
</form>

<?php if ($students !== null) : ?>
    <hr>
    <h2>Résultats (<?= count($students) ?>)</h2>

    <?php if (empty($students)) : ?>
        <p>Aucun étudiant ne correspond à ces critères.</p>
    <?php else : ?>
        <div class="students-list">
            <?php foreach ($students as $student) : ?>
				<br>
                <article class="student-card">
                    <?php if (!empty($student['student_picture'])) : ?>
                        <img src="<?= htmlspecialchars($student['student_picture']) ?>" alt="<?= htmlspecialchars($student['full_name'] ?? 'Étudiant') ?>">
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($student['full_name'] ?? 'Sans nom') ?></h3>

                    <?php if (!empty($student['hook_sentence'])) : ?>
                        <p><strong><?= htmlspecialchars($student['hook_sentence']) ?></strong></p>
                    <?php endif; ?>

                    <?php if (!empty($student['resume'])) : ?>
                        <p><?= nl2br(htmlspecialchars($student['resume'])) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($student['portfolio_url'])) : ?>
                        <a href="<?= htmlspecialchars($student['portfolio_url']) ?>" target="_blank" rel="noopener noreferrer">Voir le portfolio</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php
renderTemplate('default', [
    'title' => 'Wizard',
    'css' => 'wizard',
    'content' => ob_get_clean(),
]);
?>