<?php

use Models\Project;

$specialty = '';
if (!empty($_GET['specialty'])) {
	$specialty = trim($_GET['specialty']);
}

$projectModel = new Project();
$projects = $projectModel->getAllProjects($specialty) ?: [];


renderView('projects-feed', [
    'projects' => $projects,
    'specialty' => $specialty
]);