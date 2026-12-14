<?php ob_start() ?>

<h1>Page d'accueil</h1>

<button onclick="window.open('/wizard', '_self')">Wizard</button>
<button onclick="window.open('/profiles-feed', '_self')">Profile</button>
<button onclick="window.open('/projects-feed', '_self')">Projects</button>

<!-- <form method="post">
	<?php if (isset($error['oui'])) : ?>
		<p class="style-error"><?= ($error['oui']) ?></p>
	<?php endif ?>
	<label for="oui">Oui :</label>
	<input type="text" id="oui" name="oui">

	<button type="submit">+</button>
</form>

<?php foreach ($nomTable as $oui): ?>
	<p><?= htmlspecialchars((string) $oui['oui']) ?></p>
	<p><?= htmlspecialchars((string) $oui['oui']) ?></p>
	<p><?= htmlspecialchars((string) ($oui['oui'] ? 'O' : 'N')) ?></p>
<?php endforeach; ?> -->

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'home',
	'content' => ob_get_clean(),
]);
?>