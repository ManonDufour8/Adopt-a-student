<?php ob_start(); ?>

<h1>Liste des profils</h1>

<section>
	<form method="GET" action="/profiles-feed">
		<div name="specialty">
				<input type="hidden" id="specialty" name="specialty" value="<?= htmlspecialchars(
      $specialty,
    ) ?>">
			  <button type="button" <?php if ($specialty == "Création / Design") {
       echo "active";
     } ?> onclick="document.getElementById('specialty').value ='Création / Design'; this.form.submit()">Création / Design</button>
			  <button type="button" <?php if ($specialty == "Développement Web") {
       echo "active";
     } ?> onclick="document.getElementById('specialty').value ='Développement Web'; this.form.submit()">Développement Web</button>
			  <button type="button" <?php if ($specialty == "Marketing Digital") {
       echo "active";
     } ?> onclick="document.getElementById('specialty').value ='Marketing Digital'; this.form.submit()">Marketing Digital</button>
		</div>
		<div>
			<label for="contract">Type de contrat</label>
			<select id="contract" name="contract">
				<option value="">Tous</option>
				<option value="Stage" <?php if ($contract == "Stage") {
      echo "selected";
    } ?>>Stage</option>
				<option value="Alternance" <?php if ($contract == "Alternance") {
      echo "selected";
    } ?>>Alternance</option>
			</select>
		</div>
		<div>
			<label for="level">Niveau</label>
			<select id="level" name="level">
				<option value="">Tous</option>
				<option value="B1" <?php if ($level == "B1") {
      echo "selected";
    } ?>>B1</option>
				<option value="B2" <?php if ($level == "B2") {
      echo "selected";
    } ?>>B2</option>
			</select>
		</div>
		<div>
			<button type="submit">Filtrer</button>
			<?php if (!empty($level) || !empty($specialty)) { ?>
				<a href="/profiles-feed">Réinitialiser</a>
			<?php } ?>
		</div>
	</form>
</section>

<?php if (empty($all_stud)): ?>
    <p>Aucun profil disponible pour le moment.</p>
<?php else: ?>
<div class="profiles__feed">
	<?php foreach ($all_stud as $student) { ?>
		<div class="profile-card">
			<?php include "templates/cardProfile.php"; ?>
		</div>
	<?php } ?>
</div>
<?php endif; ?>

<button onclick="window.open('/index', '_self')">Retour vers l'accueil</button>

<?php renderTemplate("default", [
  "title" => "profiles-feed",
  "css" => "profiles-feed",
  "content" => ob_get_clean(),
]);
?>
