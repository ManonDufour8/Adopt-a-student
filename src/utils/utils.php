<?php
function redirectTo($path) {
	header('Location: ' . $path);
}

function renderTemplate($path, $data = []) { // charge un template (composant)
	extract($data);
	require "templates/$path.php";
}

function renderView($path, $data = []) { // charge un view (page)
	extract($data);
	require "views/$path.php";
}

function getSpecialtyTheme($specialtyName) {
	if ($specialtyName == 'Création / Design') {
		return 'theme-design';
	}
	if ($specialtyName == 'Marketing Digital') {
		return 'theme-market';
	}
	return 'theme-dev';
}
