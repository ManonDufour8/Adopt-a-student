<?php ob_start()?>

<h1>Recherche personalisée</h1>

<form method="post">
    <div class="select-container">
        <label for="research">Que recherchez-vous ?</label>
        <select id="research" name="research">
            <option value="">Selectionnez une réponse</option>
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
    </div>

    <div class="select-container">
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
    </div>

    <div class="select-container">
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
    </div>

    <div class="select-container">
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
    </div>
    <div class="button-container">
        <button type="submit" id="submit">Rechercher</button>
    </div>
</form>

<div class="research-results">
    <?php if ($students !== null) : ?>
        <h2>Résultats (<?= count($students) ?>)</h2>

        <?php if (empty($students)) : ?>
            <p>Aucun étudiant ne correspond à ces critères.</p>
        <?php else : ?>
            <div class="students-list">
                <?php foreach ($students as $student) : ?>
                    <article class="student-card">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="card-avatar-wrap">
                                    <img
                                        src="<?= htmlspecialchars(!empty($student['student_picture']) ? $student['student_picture'] : 'data:image/gif;base64,R0lGODlhAQABAIAAAAUEBAAAACwAAAAAAQABAAACAkQBADs=') ?>"
                                        alt="<?= htmlspecialchars($student['full_name'] ?? 'Étudiant') ?>"
                                    >
                                </div>

                                <div class="card-identity">
                                    <h3><?= htmlspecialchars($student['full_name'] ?? 'Sans nom') ?></h3>
                                </div>

                                <?php if (!empty($student['level_name'])) : ?>
                                    <span class="card-level"><?= htmlspecialchars($student['level_name']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="card-description">
                                <?php if (!empty($student['hook_sentence'])) : ?>
                                    <p><strong><?= htmlspecialchars($student['hook_sentence']) ?></strong></p>
                                <?php endif; ?>
                                <?php if (!empty($student['resume'])) : ?>
                                    <p><?= nl2br(htmlspecialchars($student['resume'])) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="card-footer">
                                <div class="card-tags">
                                    <?php if (!empty($student['specialty_name'])) : ?>
                                        <span class="card-tag"><?= htmlspecialchars($student['specialty_name']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($student['skill_name'])) : ?>
                                        <span class="card-tag"><?= htmlspecialchars($student['skill_name']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($student['portfolio_url'])) : ?>
                                    <a class="card-link" href="/detail?id=<?= (int) $student['student_id'] ?> ?>" rel="noopener noreferrer">
                                        Voir le Profil
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<div class="button">
    <button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>
</div>

<?php
renderTemplate('default', [
    'title' => 'Wizard',
    'css' => 'wizard',
    'content' => ob_get_clean(),
]);
?>