<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="assets/css/style.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="assets/css/<?= $css ?>.css">
	<?php } ?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,200..900;1,7..72,200..900&family=Manrope:wght@200..800&display=swap" rel="stylesheet">
	<title>Document<?= isset($title) ? ' - ' . $title : '' ?></title>
</head>

<body class="<?= htmlspecialchars($theme ?? 'theme-dev') ?>">
	<?php renderTemplate('header')?>
	<main>
		<?= $content ?>
	</main>
	<?php renderTemplate('footer')?>
</body>

</html>
