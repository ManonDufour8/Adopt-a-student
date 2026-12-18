<?php ob_start(); ?>

<?php
$actionLabels = [
    'Création / Design' => 'Créer un logo, une affiche ou des visuels',
    'Développement Web' => 'Créer ou modifier un site ou une application',
    'Marketing Digital' => 'Attirer des clients / gérer mes réseaux',
];

$skillLabels = [
    'Figma' => 'Maquettes de site ou d\'app (Figma)',
    'Blender' => 'Visuels ou objets en 3D (Blender)',
    'Adobe' => 'Logos, affiches et retouches (Adobe)',
    'HTML' => 'Structure de pages web (HTML)',
    'CSS' => 'Design et mise en page web (CSS)',
    'JS' => 'Animations et interactions (JS)',
    'PHP' => 'Formulaires et base de données (PHP)',
    'React' => 'Interface web moderne (React)',
    'Java' => 'Logiciel ou outil métier (Java)',
    'Symfony' => 'Application web complète (Symfony)',
    'SEO' => 'Être mieux trouvé sur Google (SEO)',
    'Réseaux sociaux' => 'Animation et posts (Réseaux sociaux)',
    'Analytics' => 'Suivi des visites et ventes (Analytics)',
];

$levelLabels = [
    'B1' => 'À accompagner et former (B1)',
    'B2' => 'Déjà plus autonome sur les projets (B2)',
];

$contractLabels = [
    'Stage' => 'Mission courte (Stage)',
    'Alternance' => 'Sur la durée / 1 an ou plus (Alternance)',
];
?>

<h1>Recherche personnalisée</h1>

<form method="post">
    <div class="select-container">
        <label for="research">Que cherchez-vous à faire ?</label>
        <select id="research" name="research">
            <option value="">Sélectionnez une réponse</option>
            <?php foreach ($specialties as $item) : ?>
                <?php
                $id = (int) $item['specialty_id'];
                $name = $item['specialty_name'];
                $label = $actionLabels[$name] ?? $name;
                ?>
                <option value="<?= $id ?>" <?php if (($_POST['research'] ?? '') == $id) { echo 'selected'; } ?>>
                    <?= htmlspecialchars($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($error['research'])) : ?>
            <p class="style-error"><?= htmlspecialchars($error['research']) ?></p>
        <?php endif; ?>
    </div>

    <div class="select-container">
        <label for="skill">De quoi avez-vous besoin en priorité ?</label>
        <select id="skill" name="skill">
            <option value="">Je ne sais pas / Peu importe</option>
            <?php foreach ($skills as $item) : ?>
                <?php
                $id = (int) $item['skill_id'];
                $name = $item['skill_name'];
                $label = $skillLabels[$name] ?? $name;
                ?>
                <option value="<?= $id ?>" <?php if (($_POST['skill'] ?? '') == $id) { echo 'selected'; } ?>>
                    <?= htmlspecialchars($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($error['skill'])) : ?>
            <p class="style-error"><?= htmlspecialchars($error['skill']) ?></p>
        <?php endif; ?>
    </div>

    <div class="select-container">
        <label for="level">Quel niveau d'autonomie préférez-vous ?</label>
        <select id="level" name="level">
            <option value="">Je ne sais pas / Peu importe</option>
            <?php foreach ($levels as $item) : ?>
                <?php
                $id = (int) $item['level_id'];
                $name = $item['level_name'];
                $label = $levelLabels[$name] ?? $name;
                ?>
                <option value="<?= $id ?>" <?php if (($_POST['level'] ?? '') == $id) { echo 'selected'; } ?>>
                    <?= htmlspecialchars($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($error['level'])) : ?>
            <p class="style-error"><?= htmlspecialchars($error['level']) ?></p>
        <?php endif; ?>
    </div>

    <div class="select-container">
        <label for="contract">Pour quelle durée cherchez-vous ?</label>
        <select id="contract" name="contract">
            <option value="">Je ne sais pas / Peu importe</option>
            <?php foreach ($contracts as $item) : ?>
                <?php
                $id = (int) $item['contract_id'];
                $name = $item['contract_name'];
                $label = $contractLabels[$name] ?? $name;
                ?>
                <option value="<?= $id ?>" <?php if (($_POST['contract'] ?? '') == $id) { echo 'selected'; } ?>>
                    <?= htmlspecialchars($label) ?>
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
    <?php if (isset($error['global'])) : ?>
        <p class="style-error style-error--global"><?= htmlspecialchars($error['global']) ?></p>
    <?php endif; ?>

    <?php if ($students !== null) : ?>
        <h2>Résultats (<?= count($students) ?>)</h2>

        <?php if (empty($students)) : ?>
            <p>Aucun étudiant ne correspond à ces critères.</p>
        <?php else : ?>
            <div class="students-list">
                <?php foreach ($students as $student) : ?>
                    <article class="student-card <?= getSpecialtyTheme($student['specialty_name'] ?? '') ?>">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="card-avatar-wrap">
                                    <?php if (!empty($student['student_picture'])) : ?>
                                        <img
                                            src="/assets/image/students/<?= htmlspecialchars($student['student_picture']) ?>"
                                            alt="<?= htmlspecialchars($student['full_name'] ?? 'Étudiant') ?>"
                                        >
                                    <?php else : ?>
                                        <img
                                            src="data:image/gif;base64,R0lGODlhAQABAIAAAAUEBAAAACwAAAAAAQABAAACAkQBADs="
                                            alt="<?= htmlspecialchars($student['full_name'] ?? 'Étudiant') ?>"
                                        >
                                    <?php endif; ?>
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
                                    <?php if (!empty($student['contract_name'])) : ?>
                                        <span class="card-tag"><?= htmlspecialchars($student['contract_name']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($student['skills'])) : ?>
                                        <?php foreach ($student['skills'] as $skill) : ?>
                                            <span class="card-tag"><?= htmlspecialchars($skill['skill_name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <a class="card-link" href="/detail?id=<?= (int) $student['student_id'] ?>">
                                    Voir le Profil
                                </a>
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
